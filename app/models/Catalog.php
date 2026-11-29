<?php
declare(strict_types=1);

final class Catalog
{
    public function __construct(private PDO $db) {}

    public function services(): array
    {
        return $this->db->query(
            'SELECT s.*, c.id_categoria, c.nombre AS categoria
             FROM servicios s
             LEFT JOIN servicios_categorias sc ON sc.id_servicio=s.id_servicio
             LEFT JOIN categorias_servicios c ON c.id_categoria=sc.id_categoria
             ORDER BY s.nombre'
        )->fetchAll();
    }

    public function specialties(): array
    {
        return $this->db->query('SELECT * FROM especialidades ORDER BY nombre_especialidad')->fetchAll();
    }

    public function serviceCategories(): array
    {
        return $this->db->query(
            'SELECT id_categoria,nombre FROM categorias_servicios WHERE activa=1 ORDER BY nombre'
        )->fetchAll();
    }

    public function saveService(array $data, ?int $id = null): void
    {
        $this->db->beginTransaction();
        try {
            $categoryId = (int) ($data['categoria'] ?? 0);
            unset($data['categoria']);
            if ($id) {
                $query = $this->db->prepare(
                    'UPDATE servicios SET nombre=:nombre, descripcion=:descripcion,
                     precio=:precio, duracion_minutos=:duracion WHERE id_servicio=:id'
                );
                $data['id'] = $id;
                $query->execute($data);
                $serviceId = $id;
                $removeCategory = $this->db->prepare(
                    'DELETE FROM servicios_categorias WHERE id_servicio=:service'
                );
                $removeCategory->execute(['service' => $serviceId]);
            } else {
                $query = $this->db->prepare(
                    'INSERT INTO servicios (nombre, descripcion, precio, duracion_minutos)
                     VALUES (:nombre, :descripcion, :precio, :duracion)'
                );
                $query->execute($data);
                $serviceId = (int) $this->db->lastInsertId();

                $branch = $this->db->query(
                    "SELECT id_sucursal FROM sucursales WHERE nombre='Sucursal principal' AND activa=1 LIMIT 1"
                )->fetchColumn();
                if ($branch) {
                    $assignment = $this->db->prepare(
                        'INSERT INTO sucursales_servicios (id_sucursal,id_servicio)
                         VALUES (:branch,:service)'
                    );
                    $assignment->execute(['branch' => $branch, 'service' => $serviceId]);
                }
                $staff = $this->db->prepare(
                    'INSERT INTO empleados_servicios (id_empleado,id_servicio)
                     SELECT id_empleado,:service FROM empleados'
                );
                $staff->execute(['service' => $serviceId]);
            }

            if ($categoryId < 1) {
                $categoryId = (int) $this->db->query(
                    "SELECT id_categoria FROM categorias_servicios WHERE nombre='General' AND activa=1 LIMIT 1"
                )->fetchColumn();
            }
            if ($categoryId > 0) {
                $category = $this->db->prepare(
                    'INSERT INTO servicios_categorias (id_servicio,id_categoria)
                     VALUES (:service,:category)'
                );
                $category->execute(['service' => $serviceId, 'category' => $categoryId]);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function saveSpecialty(array $data, ?int $id = null): void
    {
        if ($id) {
            $query = $this->db->prepare(
                'UPDATE especialidades SET nombre_especialidad=:nombre, descripcion=:descripcion
                 WHERE id_especialidad=:id'
            );
            $data['id'] = $id;
        } else {
            $query = $this->db->prepare(
                'INSERT INTO especialidades (nombre_especialidad, descripcion)
                 VALUES (:nombre, :descripcion)'
            );
        }
        $query->execute($data);
    }

    public function delete(string $table, string $column, int $id): void
    {
        $allowed = [
            'servicios' => 'id_servicio',
            'especialidades' => 'id_especialidad',
        ];
        if (($allowed[$table] ?? null) !== $column) {
            throw new InvalidArgumentException('Entidad no válida.');
        }
        $query = $this->db->prepare("DELETE FROM {$table} WHERE {$column} = :id");
        $query->execute(['id' => $id]);
    }
}
