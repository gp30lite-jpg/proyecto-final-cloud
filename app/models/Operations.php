<?php
declare(strict_types=1);

final class Operations
{
    public function __construct(private PDO $db) {}

    public function branches(): array
    {
        return $this->db->query(
            'SELECT id_sucursal,nombre,direccion,telefono,zona_horaria
             FROM sucursales WHERE activa=1 ORDER BY nombre'
        )->fetchAll();
    }

    public function branchesForEmployee(int $employeeId): array
    {
        $query = $this->db->prepare(
            'SELECT b.id_sucursal,b.nombre,b.direccion,b.telefono,b.zona_horaria
             FROM sucursales_empleados be
             JOIN sucursales b ON b.id_sucursal=be.id_sucursal
             WHERE be.id_empleado=:employee AND be.activo=1 AND b.activa=1
             ORDER BY b.nombre'
        );
        $query->execute(['employee' => $employeeId]);
        return $query->fetchAll();
    }

    public function categories(): array
    {
        return $this->db->query(
            'SELECT id_categoria,nombre,descripcion FROM categorias_servicios
             WHERE activa=1 ORDER BY nombre'
        )->fetchAll();
    }

    public function activeDiscounts(): array
    {
        return $this->db->query(
            'SELECT codigo,tipo,valor,fecha_inicio,fecha_fin FROM descuentos
             WHERE activo=1 ORDER BY codigo'
        )->fetchAll();
    }

    public function servicesForBranch(int $branchId): array
    {
        $query = $this->db->prepare(
            'SELECT s.id_servicio,s.nombre,s.precio,s.duracion_minutos,
                    c.nombre AS categoria,bs.precio_especial
             FROM sucursales_servicios bs
             JOIN servicios s ON s.id_servicio=bs.id_servicio
             LEFT JOIN servicios_categorias sc ON sc.id_servicio=s.id_servicio
             LEFT JOIN categorias_servicios c ON c.id_categoria=sc.id_categoria
             WHERE bs.id_sucursal=:branch AND bs.activo=1
             ORDER BY c.nombre,s.nombre'
        );
        $query->execute(['branch' => $branchId]);
        return $query->fetchAll();
    }

    public function servicesForEmployeeAtBranch(int $employeeId, int $branchId): array
    {
        $query = $this->db->prepare(
            'SELECT s.id_servicio,s.nombre,s.precio,s.duracion_minutos,
                    c.nombre AS categoria,bs.precio_especial
             FROM sucursales_servicios bs
             JOIN sucursales_empleados be ON be.id_sucursal=bs.id_sucursal
             JOIN empleados_servicios es ON es.id_empleado=be.id_empleado
                                          AND es.id_servicio=bs.id_servicio
             JOIN servicios s ON s.id_servicio=bs.id_servicio
             LEFT JOIN servicios_categorias sc ON sc.id_servicio=s.id_servicio
             LEFT JOIN categorias_servicios c ON c.id_categoria=sc.id_categoria
             WHERE be.id_empleado=:employee AND bs.id_sucursal=:branch
               AND be.activo=1 AND bs.activo=1
             ORDER BY c.nombre,s.nombre'
        );
        $query->execute(['employee' => $employeeId, 'branch' => $branchId]);
        return $query->fetchAll();
    }

    public function employeesForBooking(int $branchId, int $serviceId): array
    {
        $query = $this->db->prepare(
            'SELECT e.id_empleado,u.nombre,s.nombre_especialidad
             FROM sucursales_empleados be
             JOIN empleados e ON e.id_empleado=be.id_empleado
             JOIN usuarios u ON u.id_usuario=e.id_usuario
             JOIN especialidades s ON s.id_especialidad=e.id_especialidad
             JOIN empleados_servicios es ON es.id_empleado=e.id_empleado
             JOIN sucursales_servicios bs ON bs.id_sucursal=be.id_sucursal
                                           AND bs.id_servicio=es.id_servicio
             WHERE be.id_sucursal=:branch AND be.activo=1 AND bs.activo=1
               AND es.id_servicio=:service
             ORDER BY u.nombre'
        );
        $query->execute(['branch' => $branchId, 'service' => $serviceId]);
        return $query->fetchAll();
    }

    public function employeesAtBranch(int $branchId): array
    {
        $query = $this->db->prepare(
            'SELECT e.id_empleado,u.nombre,s.nombre_especialidad
             FROM sucursales_empleados be
             JOIN empleados e ON e.id_empleado=be.id_empleado
             JOIN usuarios u ON u.id_usuario=e.id_usuario
             JOIN especialidades s ON s.id_especialidad=e.id_especialidad
             WHERE be.id_sucursal=:branch AND be.activo=1 ORDER BY u.nombre'
        );
        $query->execute(['branch' => $branchId]);
        return $query->fetchAll();
    }

    public function paymentMethods(): array
    {
        return $this->db->query(
            'SELECT nombre FROM metodos_pago WHERE activo=1 ORDER BY nombre'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function appointmentStates(): array
    {
        return $this->db->query(
            'SELECT nombre FROM estados_cita ORDER BY id_estado'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public function resources(?int $branchId = null): array
    {
        $sql = 'SELECT r.*, b.nombre AS sucursal FROM recursos r
                JOIN sucursales b ON b.id_sucursal=r.id_sucursal';
        if ($branchId !== null) {
            $query = $this->db->prepare($sql . ' WHERE r.id_sucursal=:branch AND r.activo=1 ORDER BY r.nombre');
            $query->execute(['branch' => $branchId]);
            return $query->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY b.nombre,r.nombre')->fetchAll();
    }

    public function overview(): array
    {
        return [
            'branches' => $this->branches(),
            'categories' => $this->categories(),
            'resources' => $this->resources(),
            'discounts' => $this->db->query(
                'SELECT * FROM descuentos ORDER BY activo DESC, fecha_fin DESC'
            )->fetchAll(),
            'absences' => $this->db->query(
                'SELECT a.*,u.nombre AS empleado FROM ausencias_empleados a
                 JOIN empleados e ON e.id_empleado=a.id_empleado
                 JOIN usuarios u ON u.id_usuario=e.id_usuario
                 ORDER BY a.fecha_inicio DESC LIMIT 20'
            )->fetchAll(),
            'exceptions' => $this->db->query(
                'SELECT x.*,u.nombre AS empleado FROM excepciones_horario x
                 JOIN empleados e ON e.id_empleado=x.id_empleado
                 JOIN usuarios u ON u.id_usuario=e.id_usuario
                 ORDER BY x.fecha DESC LIMIT 20'
            )->fetchAll(),
            'waitlist' => $this->db->query(
                'SELECT w.*,c.nombre AS cliente,s.nombre AS servicio,e.nombre AS empleado,b.nombre AS sucursal
                 FROM listas_espera w
                 JOIN usuarios c ON c.id_usuario=w.id_cliente
                 JOIN servicios s ON s.id_servicio=w.id_servicio
                 LEFT JOIN empleados em ON em.id_empleado=w.id_empleado
                 LEFT JOIN usuarios e ON e.id_usuario=em.id_usuario
                 LEFT JOIN sucursales b ON b.id_sucursal=w.id_sucursal
                 ORDER BY w.fecha_registro DESC LIMIT 30'
            )->fetchAll(),
            'invoiceCount' => (int) $this->db->query('SELECT COUNT(*) FROM facturas')->fetchColumn(),
            'notificationCount' => (int) $this->db->query('SELECT COUNT(*) FROM notificaciones')->fetchColumn(),
            'stateHistoryCount' => (int) $this->db->query('SELECT COUNT(*) FROM historial_estados_cita')->fetchColumn(),
            'methods' => $this->db->query('SELECT nombre,activo FROM metodos_pago ORDER BY nombre')->fetchAll(),
        ];
    }

    public function createBranch(string $name, string $address, string $phone, string $timezone): void
    {
        $this->db->beginTransaction();
        try {
            $query = $this->db->prepare(
                'INSERT INTO sucursales (nombre,direccion,telefono,zona_horaria)
                 VALUES (:name,:address,:phone,:timezone)'
            );
            $query->execute([
                'name' => $name, 'address' => $address,
                'phone' => $phone !== '' ? $phone : null, 'timezone' => $timezone,
            ]);
            $branch = (int) $this->db->lastInsertId();

            $services = $this->db->prepare(
                'INSERT INTO sucursales_servicios (id_sucursal,id_servicio)
                 SELECT :branch,id_servicio FROM servicios'
            );
            $services->execute(['branch' => $branch]);
            $employees = $this->db->prepare(
                'INSERT INTO sucursales_empleados (id_sucursal,id_empleado)
                 SELECT :branch,id_empleado FROM empleados'
            );
            $employees->execute(['branch' => $branch]);
            $resource = $this->db->prepare(
                "INSERT INTO recursos (id_sucursal,nombre,tipo,capacidad)
                 VALUES (:branch,'Consultorio 1','Consultorio',1)"
            );
            $resource->execute(['branch' => $branch]);
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function createCategory(string $name, string $description): int
    {
        $query = $this->db->prepare(
            'INSERT INTO categorias_servicios (nombre,descripcion) VALUES (:name,:description)'
        );
        $query->execute(['name' => $name, 'description' => $description !== '' ? $description : null]);
        return (int) $this->db->lastInsertId();
    }

    public function createResource(int $branchId, string $name, string $type, int $capacity): void
    {
        $query = $this->db->prepare(
            'INSERT INTO recursos (id_sucursal,nombre,tipo,capacidad) VALUES (:branch,:name,:type,:capacity)'
        );
        $query->execute([
            'branch' => $branchId, 'name' => $name,
            'type' => $type, 'capacity' => $capacity,
        ]);
    }

    public function createDiscount(array $data): void
    {
        $query = $this->db->prepare(
            'INSERT INTO descuentos (codigo,descripcion,tipo,valor,fecha_inicio,fecha_fin)
             VALUES (:code,:description,:type,:value,:start,:end)'
        );
        $query->execute($data);
    }

    public function createAbsence(array $data): void
    {
        $query = $this->db->prepare(
            'INSERT INTO ausencias_empleados
             (id_empleado,fecha_inicio,fecha_fin,motivo,estado)
             VALUES (:employee,:start,:end,:reason,:status)'
        );
        $query->execute($data);
    }

    public function createException(array $data): void
    {
        $query = $this->db->prepare(
            'INSERT INTO excepciones_horario
             (id_empleado,fecha,hora_inicio,hora_fin,tipo,motivo)
             VALUES (:employee,:date,:start,:end,:type,:reason)'
        );
        $query->execute($data);
    }

    public function createWaitlist(array $data): void
    {
        $query = $this->db->prepare(
            'INSERT INTO listas_espera
             (id_cliente,id_servicio,id_empleado,id_sucursal,fecha_preferida,turno_preferido)
             VALUES (:client,:service,:employee,:branch,:date,:period)'
        );
        $query->execute($data);
    }

    public function addPaymentMethod(string $name): void
    {
        $query = $this->db->prepare('INSERT INTO metodos_pago (nombre) VALUES (:name)');
        $query->execute(['name' => $name]);
    }

    public function setPaymentMethodActive(string $name, bool $active): void
    {
        $query = $this->db->prepare('UPDATE metodos_pago SET activo=:active WHERE nombre=:name');
        $query->execute(['active' => (int) $active, 'name' => $name]);
        if ($query->rowCount() === 0) {
            $exists = $this->db->prepare('SELECT 1 FROM metodos_pago WHERE nombre=:name');
            $exists->execute(['name' => $name]);
            if (!$exists->fetchColumn()) {
                throw new DomainException('No se encontró el método de pago.');
            }
        }
    }
}
