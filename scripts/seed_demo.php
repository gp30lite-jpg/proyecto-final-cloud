<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/Database.php';
$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['timezone']);
$db = Database::connection();
$db->beginTransaction();

try {
    $roleQuery = $db->prepare('SELECT id_rol FROM roles WHERE nombre_rol=:name ORDER BY id_rol LIMIT 1');
    $roleIds = [];
    foreach (['Empleado', 'Cliente'] as $roleName) {
        $roleQuery->execute(['name' => $roleName]);
        $roleId = $roleQuery->fetchColumn();
        if (!$roleId) {
            throw new RuntimeException("No existe el rol {$roleName}. Importa primero sql/schema.sql.");
        }
        $roleIds[$roleName] = (int) $roleId;
    }

    $getOrCreateUser = static function (string $name, string $email, int $roleId) use ($db): int {
        $query = $db->prepare('SELECT id_usuario, id_rol FROM usuarios WHERE email=:email');
        $query->execute(['email' => $email]);
        $existing = $query->fetch();
        if ($existing) {
            if ((int) $existing['id_rol'] !== $roleId) {
                throw new RuntimeException("El correo de demostración {$email} ya pertenece a otro rol.");
            }
            return (int) $existing['id_usuario'];
        }

        $insert = $db->prepare(
            'INSERT INTO usuarios (nombre,email,password,id_rol) VALUES (:name,:email,:password,:role)'
        );
        $insert->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT),
            'role' => $roleId,
        ]);
        return (int) $db->lastInsertId();
    };

    $getOrCreateNamedRow = static function (
        string $table,
        string $idColumn,
        string $nameColumn,
        string $name,
        array $extra
    ) use ($db): int {
        $query = $db->prepare("SELECT {$idColumn} FROM {$table} WHERE {$nameColumn}=:name ORDER BY {$idColumn} LIMIT 1");
        $query->execute(['name' => $name]);
        $id = $query->fetchColumn();
        if ($id) {
            return (int) $id;
        }

        $columns = array_merge([$nameColumn], array_keys($extra));
        $placeholders = array_merge([':name'], array_map(static fn (string $key): string => ':' . $key, array_keys($extra)));
        $insert = $db->prepare(
            "INSERT INTO {$table} (" . implode(',', $columns) . ') VALUES (' . implode(',', $placeholders) . ')'
        );
        $insert->execute(array_merge(['name' => $name], $extra));
        return (int) $db->lastInsertId();
    };

    $specialtyId = $getOrCreateNamedRow(
        'especialidades',
        'id_especialidad',
        'nombre_especialidad',
        'Atención integral (demo)',
        ['descripcion' => 'Especialidad de ejemplo para presentar el sistema.']
    );
    $firstServiceId = $getOrCreateNamedRow(
        'servicios',
        'id_servicio',
        'nombre',
        'Consulta inicial (demo)',
        ['descripcion' => 'Servicio de ejemplo para la demostración.', 'precio' => '650.00', 'duracion_minutos' => 45]
    );
    $secondServiceId = $getOrCreateNamedRow(
        'servicios',
        'id_servicio',
        'nombre',
        'Sesión de seguimiento (demo)',
        ['descripcion' => 'Servicio breve de seguimiento para la demostración.', 'precio' => '420.00', 'duracion_minutos' => 30]
    );
    $branchId = (int) $db->query(
        "SELECT id_sucursal FROM sucursales WHERE nombre='Sucursal principal' AND activa=1 LIMIT 1"
    )->fetchColumn();
    $categoryId = (int) $db->query(
        "SELECT id_categoria FROM categorias_servicios WHERE nombre='General' AND activa=1 LIMIT 1"
    )->fetchColumn();
    if (!$branchId || !$categoryId) {
        throw new RuntimeException('Falta la sucursal o categoría base. Ejecuta sql/schema.sql antes del seeder.');
    }

    $branchServices = $db->prepare(
        'INSERT IGNORE INTO sucursales_servicios (id_sucursal,id_servicio)
         VALUES (:branch,:service)'
    );
    $categoryServices = $db->prepare(
        'INSERT IGNORE INTO servicios_categorias (id_servicio,id_categoria)
         VALUES (:service,:category)'
    );
    foreach ([$firstServiceId, $secondServiceId] as $serviceId) {
        $branchServices->execute(['branch' => $branchId, 'service' => $serviceId]);
        $categoryServices->execute(['service' => $serviceId, 'category' => $categoryId]);
    }

    $employeeUserId = $getOrCreateUser(
        'Alex Rivera · Demo',
        'profesional.demo@citanova.test',
        $roleIds['Empleado']
    );
    $employeeQuery = $db->prepare('SELECT id_empleado FROM empleados WHERE id_usuario=:user ORDER BY id_empleado LIMIT 1');
    $employeeQuery->execute(['user' => $employeeUserId]);
    $employeeId = $employeeQuery->fetchColumn();
    if (!$employeeId) {
        $insert = $db->prepare(
            'INSERT INTO empleados (id_usuario,id_especialidad,telefono) VALUES (:user,:specialty,:phone)'
        );
        $insert->execute([
            'user' => $employeeUserId,
            'specialty' => $specialtyId,
            'phone' => '+52 55 5555 0101',
        ]);
        $employeeId = (int) $db->lastInsertId();
    }
    $branchEmployee = $db->prepare(
        'INSERT IGNORE INTO sucursales_empleados (id_sucursal,id_empleado)
         VALUES (:branch,:employee)'
    );
    $branchEmployee->execute(['branch' => $branchId, 'employee' => $employeeId]);
    $employeeService = $db->prepare(
        'INSERT IGNORE INTO empleados_servicios (id_empleado,id_servicio)
         VALUES (:employee,:service)'
    );
    foreach ([$firstServiceId, $secondServiceId] as $serviceId) {
        $employeeService->execute(['employee' => $employeeId, 'service' => $serviceId]);
    }

    $dayNames = [
        1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
        5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
    ];
    $scheduleCheck = $db->prepare(
        'SELECT 1 FROM horarios WHERE id_empleado=:employee AND dia_semana=:day
         AND hora_inicio=:start AND hora_fin=:end LIMIT 1'
    );
    $scheduleInsert = $db->prepare(
        'INSERT INTO horarios (id_empleado,dia_semana,hora_inicio,hora_fin)
         VALUES (:employee,:day,:start,:end)'
    );
    for ($weekday = 1; $weekday <= 5; $weekday++) {
        $scheduleCheck->execute([
            'employee' => $employeeId,
            'day' => $dayNames[$weekday],
            'start' => '09:00:00',
            'end' => '17:00:00',
        ]);
        if (!$scheduleCheck->fetchColumn()) {
            $scheduleInsert->execute([
                'employee' => $employeeId,
                'day' => $dayNames[$weekday],
                'start' => '09:00:00',
                'end' => '17:00:00',
            ]);
        }
    }

    $clientIds = [
        $getOrCreateUser('Sofía Martínez · Demo', 'sofia.demo@citanova.test', $roleIds['Cliente']),
        $getOrCreateUser('Diego Hernández · Demo', 'diego.demo@citanova.test', $roleIds['Cliente']),
    ];
    $serviceIds = [$firstServiceId, $secondServiceId];
    $statuses = ['Pendiente', 'Confirmada'];
    $now = new DateTimeImmutable('today');
    $nextDate = static function (DateTimeImmutable $after) use ($dayNames): DateTimeImmutable {
        $date = $after->modify('+1 day');
        while (!isset($dayNames[(int) $date->format('N')]) || (int) $date->format('N') > 5) {
            $date = $date->modify('+1 day');
        }
        return $date;
    };
    $appointmentCheck = $db->prepare(
        'SELECT id_cita,estado,fecha_cita,hora_cita FROM citas
         WHERE id_cliente=:client AND id_empleado=:employee AND id_servicio=:service
         ORDER BY id_cita LIMIT 1'
    );
    $appointmentInsert = $db->prepare(
        'INSERT INTO citas (id_cliente,id_empleado,id_servicio,id_sucursal,fecha_cita,hora_cita,estado)
         VALUES (:client,:employee,:service,:branch,:date,:time,:status)'
    );
    $auditInsert = $db->prepare(
        "INSERT INTO auditoria_citas (id_cita,accion,detalles)
         VALUES (:appointment,'Creación','Reserva de demostración registrada')"
    );
    $historyInsert = $db->prepare(
        "INSERT INTO historial_estados_cita
         (id_cita,id_usuario,estado_anterior,estado_nuevo)
         VALUES (:appointment,:user,NULL,:status)"
    );
    $lastDate = $now;

    foreach ($clientIds as $index => $clientId) {
        $date = $nextDate($lastDate);
        $lastDate = $date;
        $time = $index === 0 ? '10:00:00' : '11:30:00';
        $appointmentCheck->execute([
            'client' => $clientId,
            'employee' => $employeeId,
            'service' => $serviceIds[$index],
        ]);
        $appointment = $appointmentCheck->fetch();
        if (!$appointment) {
            $appointmentInsert->execute([
                'client' => $clientId,
                'employee' => $employeeId,
                'service' => $serviceIds[$index],
                'branch' => $branchId,
                'date' => $date->format('Y-m-d'),
                'time' => $time,
                'status' => $statuses[$index],
            ]);
            $appointment = [
                'id_cita' => (int) $db->lastInsertId(),
                'estado' => $statuses[$index],
                'fecha_cita' => $date->format('Y-m-d'),
                'hora_cita' => $time,
            ];
            $auditInsert->execute(['appointment' => $appointment['id_cita']]);
            $historyInsert->execute([
                'appointment' => $appointment['id_cita'],
                'user' => $clientId,
                'status' => $statuses[$index],
            ]);
        }
        fwrite(
            STDOUT,
            sprintf(
                "Cita demo #%d: %s · %s · %s %s\n",
                $appointment['id_cita'],
                $index === 0 ? 'Sofía Martínez' : 'Diego Hernández',
                $appointment['estado'],
                date('d/m/Y', strtotime($appointment['fecha_cita'])),
                substr($appointment['hora_cita'], 0, 5)
            )
        );
    }

    $db->commit();
    fwrite(STDOUT, "Datos de demostración listos. Puedes ejecutar este seeder otra vez sin duplicar los registros.\n");
} catch (Throwable $exception) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, $exception->getMessage() . PHP_EOL);
    exit(1);
}
