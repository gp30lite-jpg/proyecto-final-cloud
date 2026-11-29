<?php
declare(strict_types=1);

final class Employee
{
    public function __construct(private PDO $db) {}

    public function idForUser(int $userId): ?int
    {
        $query = $this->db->prepare(
            'SELECT id_empleado FROM empleados WHERE id_usuario=:user LIMIT 1'
        );
        $query->execute(['user' => $userId]);
        $employeeId = $query->fetchColumn();

        return $employeeId === false ? null : (int) $employeeId;
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT e.id_empleado, e.id_usuario, e.id_especialidad, e.telefono,
                    u.nombre, u.email, s.nombre_especialidad,
                    GROUP_CONCAT(DISTINCT servicio.nombre ORDER BY servicio.nombre SEPARATOR \', \') AS servicios
             FROM empleados e
             JOIN usuarios u ON u.id_usuario=e.id_usuario
             JOIN especialidades s ON s.id_especialidad=e.id_especialidad
             LEFT JOIN empleados_servicios es ON es.id_empleado=e.id_empleado
             LEFT JOIN servicios servicio ON servicio.id_servicio=es.id_servicio
             GROUP BY e.id_empleado,e.id_usuario,e.id_especialidad,e.telefono,
                      u.nombre,u.email,s.nombre_especialidad
             ORDER BY u.nombre'
        )->fetchAll();
    }

    public function options(): array
    {
        return $this->db->query(
            'SELECT e.id_empleado, u.nombre, s.nombre_especialidad
             FROM empleados e JOIN usuarios u ON u.id_usuario=e.id_usuario
             JOIN especialidades s ON s.id_especialidad=e.id_especialidad ORDER BY u.nombre'
        )->fetchAll();
    }

    public function availableAccounts(): array
    {
        return $this->db->query(
            "SELECT u.id_usuario,u.nombre,u.email FROM usuarios u
             JOIN roles r ON r.id_rol=u.id_rol
             LEFT JOIN empleados e ON e.id_usuario=u.id_usuario
             WHERE r.nombre_rol='Empleado' AND e.id_empleado IS NULL
             ORDER BY u.nombre"
        )->fetchAll();
    }

    public function save(array $data, ?int $id = null): void
    {
        $user = $this->db->prepare(
            "SELECT 1 FROM usuarios u
             JOIN roles r ON r.id_rol=u.id_rol
             WHERE u.id_usuario=:usuario AND r.nombre_rol='Empleado' LIMIT 1"
        );
        $user->execute(['usuario' => $data['usuario']]);
        if (!$user->fetchColumn()) {
            throw new DomainException('Selecciona una cuenta con rol Empleado.');
        }

        $sql = 'SELECT 1 FROM empleados WHERE id_usuario=:usuario';
        $parameters = ['usuario' => $data['usuario']];
        if ($id !== null) {
            $sql .= ' AND id_empleado<>:id';
            $parameters['id'] = $id;
        }
        $duplicate = $this->db->prepare($sql . ' LIMIT 1');
        $duplicate->execute($parameters);
        if ($duplicate->fetchColumn()) {
            throw new DomainException('Ese usuario ya tiene un perfil de empleado.');
        }
        $this->db->beginTransaction();
        try {
            if ($id) {
            $query = $this->db->prepare(
                'UPDATE empleados SET id_usuario=:usuario, id_especialidad=:especialidad,
                 telefono=:telefono WHERE id_empleado=:id'
            );
            $data['id'] = $id;
                $query->execute($data);
            } else {
                $query = $this->db->prepare(
                    'INSERT INTO empleados (id_usuario, id_especialidad, telefono)
                     VALUES (:usuario, :especialidad, :telefono)'
                );
                $query->execute($data);
                $id = (int) $this->db->lastInsertId();

                $branch = $this->db->query(
                    "SELECT id_sucursal FROM sucursales WHERE nombre='Sucursal principal' AND activa=1 LIMIT 1"
                )->fetchColumn();
                if ($branch) {
                    $assignment = $this->db->prepare(
                        'INSERT INTO sucursales_empleados (id_sucursal,id_empleado)
                         VALUES (:branch,:employee)'
                    );
                    $assignment->execute(['branch' => $branch, 'employee' => $id]);
                }
                $services = $this->db->prepare(
                    'INSERT INTO empleados_servicios (id_empleado,id_servicio)
                     SELECT :employee,id_servicio FROM servicios'
                );
                $services->execute(['employee' => $id]);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function delete(int $id): void
    {
        $query = $this->db->prepare('DELETE FROM empleados WHERE id_empleado=:id');
        $query->execute(['id' => $id]);
    }

    public function schedules(?int $employeeId = null): array
    {
        $sql = 'SELECT h.*, u.nombre FROM horarios h
                JOIN empleados e ON e.id_empleado=h.id_empleado
                JOIN usuarios u ON u.id_usuario=e.id_usuario';
        if ($employeeId !== null) {
            $sql .= ' WHERE h.id_empleado=:employee';
            $query = $this->db->prepare($sql . ' ORDER BY FIELD(h.dia_semana,
                "Lunes","Martes","Miércoles","Jueves","Viernes","Sábado","Domingo"), h.hora_inicio');
            $query->execute(['employee' => $employeeId]);
            return $query->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY u.nombre, h.dia_semana, h.hora_inicio')->fetchAll();
    }

    public function saveSchedule(array $data, ?int $id = null): void
    {
        if ($id) {
            $query = $this->db->prepare(
                'UPDATE horarios SET id_empleado=:empleado, dia_semana=:dia,
                 hora_inicio=:inicio, hora_fin=:fin WHERE id_horario=:id'
            );
            $data['id'] = $id;
        } else {
            $query = $this->db->prepare(
                'INSERT INTO horarios (id_empleado, dia_semana, hora_inicio, hora_fin)
                 VALUES (:empleado, :dia, :inicio, :fin)'
            );
        }
        $query->execute($data);
    }

    public function deleteSchedule(int $id): void
    {
        $query = $this->db->prepare('DELETE FROM horarios WHERE id_horario=:id');
        $query->execute(['id' => $id]);
    }
}
