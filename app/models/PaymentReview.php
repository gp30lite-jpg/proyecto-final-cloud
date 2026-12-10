<?php
declare(strict_types=1);

final class PaymentReview
{
    public function __construct(private PDO $db) {}

    public function payments(?int $clientId = null): array
    {
        $sql = "SELECT p.*, c.fecha_cita,
                       COALESCE(
                           NULLIF(TRIM(CONCAT_WS(' ',c.cliente_nombre,c.cliente_apellidos)),''),
                           u.nombre
                       ) AS cliente,
                       s.nombre AS servicio
             FROM pagos p JOIN citas c ON c.id_cita=p.id_cita
             LEFT JOIN usuarios u ON u.id_usuario=c.id_cliente
             JOIN servicios s ON s.id_servicio=c.id_servicio";
        if ($clientId !== null) {
            $query = $this->db->prepare($sql . ' WHERE c.id_cliente=:id ORDER BY p.fecha_pago DESC');
            $query->execute(['id' => $clientId]);
            return $query->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY p.fecha_pago DESC')->fetchAll();
    }

    public function reviews(?int $clientId = null): array
    {
        $sql = "SELECT r.*, c.fecha_cita,
                       COALESCE(
                           NULLIF(TRIM(CONCAT_WS(' ',c.cliente_nombre,c.cliente_apellidos)),''),
                           u.nombre
                       ) AS cliente,
                       s.nombre AS servicio
             FROM resenas r JOIN citas c ON c.id_cita=r.id_cita
             LEFT JOIN usuarios u ON u.id_usuario=c.id_cliente
             JOIN servicios s ON s.id_servicio=c.id_servicio";
        if ($clientId !== null) {
            $query = $this->db->prepare($sql . ' WHERE c.id_cliente=:id ORDER BY r.fecha_resena DESC');
            $query->execute(['id' => $clientId]);
            return $query->fetchAll();
        }
        return $this->db->query($sql . ' ORDER BY r.fecha_resena DESC')->fetchAll();
    }

    public function isReviewable(int $appointmentId, ?int $clientId = null): bool
    {
        $sql = "SELECT 1 FROM citas c
                WHERE c.id_cita=:appointment AND c.estado='Completada'
                  AND NOT EXISTS (SELECT 1 FROM resenas r WHERE r.id_cita=c.id_cita)";
        $parameters = ['appointment' => $appointmentId];
        if ($clientId !== null) {
            $sql .= ' AND c.id_cliente=:client';
            $parameters['client'] = $clientId;
        }

        $query = $this->db->prepare($sql);
        $query->execute($parameters);
        return (bool) $query->fetchColumn();
    }

    public function reviewableAppointments(?int $clientId = null): array
    {
        $sql = "SELECT c.id_cita,c.fecha_cita,s.nombre AS servicio FROM citas c
                JOIN servicios s ON s.id_servicio=c.id_servicio
                WHERE c.estado='Completada'
                  AND NOT EXISTS (SELECT 1 FROM resenas r WHERE r.id_cita=c.id_cita)";
        $parameters = [];
        if ($clientId !== null) {
            $sql .= ' AND c.id_cliente=:client';
            $parameters['client'] = $clientId;
        }

        $query = $this->db->prepare($sql . ' ORDER BY c.fecha_cita DESC');
        $query->execute($parameters);
        return $query->fetchAll();
    }

    public function payableAppointments(?int $clientId = null, ?int $appointmentId = null): array
    {
        $sql = 'SELECT c.id_cita,c.fecha_cita,s.nombre AS servicio,
                       GREATEST(
                           COALESCE(bs.precio_especial,s.precio)-COALESCE(descuentos.monto,0),
                           0
                       ) AS monto_pendiente
                FROM citas c
                JOIN servicios s ON s.id_servicio=c.id_servicio
                LEFT JOIN sucursales_servicios bs
                    ON bs.id_sucursal=c.id_sucursal AND bs.id_servicio=c.id_servicio
                LEFT JOIN (
                    SELECT id_cita,SUM(monto_aplicado) AS monto
                    FROM citas_descuentos
                    GROUP BY id_cita
                ) descuentos ON descuentos.id_cita=c.id_cita
                WHERE c.estado NOT IN ("Cancelada","Cancelado")
                  AND NOT EXISTS (SELECT 1 FROM pagos p WHERE p.id_cita=c.id_cita)';
        $parameters = [];
        if ($clientId !== null) {
            $sql .= ' AND c.id_cliente=:client';
            $parameters['client'] = $clientId;
        }
        if ($appointmentId !== null) {
            $sql .= ' AND c.id_cita=:appointment';
            $parameters['appointment'] = $appointmentId;
        }

        $query = $this->db->prepare($sql . ' ORDER BY c.fecha_cita DESC');
        $query->execute($parameters);
        return $query->fetchAll();
    }

    public function createPayment(array $data): void
    {
        $this->db->beginTransaction();
        try {
            // Lock the parent appointment so parallel requests cannot duplicate its payment.
            $lock = $this->db->prepare('SELECT id_cita FROM citas WHERE id_cita=:id FOR UPDATE');
            $lock->execute(['id' => $data['cita']]);
            if (!$lock->fetchColumn()) {
                throw new DomainException('No se encontró la cita seleccionada.');
            }
            $existing = $this->db->prepare('SELECT 1 FROM pagos WHERE id_cita=:id LIMIT 1');
            $existing->execute(['id' => $data['cita']]);
            if ($existing->fetchColumn()) {
                throw new DomainException('Esta cita ya tiene un pago registrado.');
            }
            $query = $this->db->prepare(
                'INSERT INTO pagos (id_cita,monto,metodo_pago,estado_pago)
                 VALUES (:cita,:monto,:metodo,:estado)'
            );
            $query->execute($data);
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function createReview(array $data): void
    {
        $this->db->beginTransaction();
        try {
            // The same parent-row lock guarantees at most one review per appointment.
            $lock = $this->db->prepare('SELECT id_cita FROM citas WHERE id_cita=:id FOR UPDATE');
            $lock->execute(['id' => $data['cita']]);
            if (!$lock->fetchColumn()) {
                throw new DomainException('No se encontró la cita seleccionada.');
            }
            $existing = $this->db->prepare('SELECT 1 FROM resenas WHERE id_cita=:id LIMIT 1');
            $existing->execute(['id' => $data['cita']]);
            if ($existing->fetchColumn()) {
                throw new DomainException('Esta cita ya tiene una reseña registrada.');
            }
            $query = $this->db->prepare(
                'INSERT INTO resenas (id_cita,calificacion,comentario) VALUES (:cita,:calificacion,:comentario)'
            );
            $query->execute($data);
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
