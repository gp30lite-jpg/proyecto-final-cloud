<?php
declare(strict_types=1);

final class Appointment
{
    public function __construct(private PDO $db) {}

    public function all(
        ?int $clientId = null,
        array $filters = [],
        ?int $employeeId = null,
        int $page = 1,
        int $perPage = 0
    ): array
    {
        $sql = "SELECT c.*,
                       COALESCE(
                           NULLIF(TRIM(CONCAT_WS(' ',c.cliente_nombre,c.cliente_apellidos)),''),
                           cliente.nombre
                       ) AS cliente,
                       empleado.nombre AS empleado,
                       s.nombre AS servicio,
                       COALESCE(bs.precio_especial,s.precio) AS precio,
                       s.duracion_minutos,
                       b.nombre AS sucursal,
                       auditoria.accion AS ultima_accion,
                       auditoria.detalles AS ultimo_detalle,
                       auditoria.fecha_cambio AS ultimo_cambio,
                       estado_historial.estado_nuevo AS ultimo_estado,
                       estado_historial.fecha_cambio AS ultimo_cambio_estado
                FROM citas c
                LEFT JOIN usuarios cliente ON cliente.id_usuario=c.id_cliente
                JOIN empleados e ON e.id_empleado=c.id_empleado
                JOIN usuarios empleado ON empleado.id_usuario=e.id_usuario
                JOIN servicios s ON s.id_servicio=c.id_servicio
                LEFT JOIN sucursales_servicios bs
                    ON bs.id_sucursal=c.id_sucursal AND bs.id_servicio=c.id_servicio
                LEFT JOIN sucursales b ON b.id_sucursal=c.id_sucursal
                LEFT JOIN (
                    SELECT historial.id_cita, historial.accion, historial.detalles, historial.fecha_cambio
                    FROM auditoria_citas historial
                    JOIN (
                        SELECT id_cita, MAX(id_auditoria) AS id_auditoria
                        FROM auditoria_citas
                        GROUP BY id_cita
                    ) ultimo ON ultimo.id_auditoria=historial.id_auditoria
                ) auditoria ON auditoria.id_cita=c.id_cita";
        $sql .= '
                LEFT JOIN (
                    SELECT historial.id_cita, historial.estado_nuevo, historial.fecha_cambio
                    FROM historial_estados_cita historial
                    JOIN (
                        SELECT id_cita, MAX(id_historial) AS id_historial
                        FROM historial_estados_cita
                        GROUP BY id_cita
                    ) ultimo ON ultimo.id_historial=historial.id_historial
                ) estado_historial ON estado_historial.id_cita=c.id_cita';
        $conditions = [];
        $parameters = [];

        if ($clientId !== null) {
            $conditions[] = 'c.id_cliente=:client';
            $parameters['client'] = $clientId;
        }
        if ($employeeId !== null) {
            $conditions[] = 'c.id_empleado=:assignedEmployee';
            $parameters['assignedEmployee'] = $employeeId;
        }
        if (!empty($filters['desde'])) {
            $conditions[] = 'c.fecha_cita>=:desde';
            $parameters['desde'] = $filters['desde'];
        }
        if (!empty($filters['hasta'])) {
            $conditions[] = 'c.fecha_cita<=:hasta';
            $parameters['hasta'] = $filters['hasta'];
        }
        if (!empty($filters['empleado'])) {
            $conditions[] = 'c.id_empleado=:empleado';
            $parameters['empleado'] = $filters['empleado'];
        }
        if (!empty($filters['sucursal'])) {
            $conditions[] = 'c.id_sucursal=:sucursal';
            $parameters['sucursal'] = $filters['sucursal'];
        }
        if (!empty($filters['estado'])) {
            $conditions[] = 'c.estado=:estado';
            $parameters['estado'] = $filters['estado'];
        }
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $orderBy = match ($filters['orden'] ?? 'fecha_desc') {
            'fecha_asc' => 'c.fecha_cita ASC, c.hora_cita ASC',
            'empleado' => 'empleado.nombre ASC, c.fecha_cita DESC, c.hora_cita DESC',
            'estado' => 'c.estado ASC, c.fecha_cita DESC, c.hora_cita DESC',
            default => 'c.fecha_cita DESC, c.hora_cita DESC',
        };
        $sql .= ' ORDER BY ' . $orderBy;
        if ($perPage > 0) {
            $page = max(1, $page);
            $sql .= ' LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage);
        }
        $query = $this->db->prepare($sql);
        $query->execute($parameters);
        return $query->fetchAll();
    }

    public function countAll(?int $clientId = null, array $filters = [], ?int $employeeId = null): int
    {
        $sql = 'SELECT COUNT(*) FROM citas c';
        $conditions = [];
        $parameters = [];

        if ($clientId !== null) {
            $conditions[] = 'c.id_cliente=:client';
            $parameters['client'] = $clientId;
        }
        if ($employeeId !== null) {
            $conditions[] = 'c.id_empleado=:assignedEmployee';
            $parameters['assignedEmployee'] = $employeeId;
        }
        if (!empty($filters['desde'])) {
            $conditions[] = 'c.fecha_cita>=:desde';
            $parameters['desde'] = $filters['desde'];
        }
        if (!empty($filters['hasta'])) {
            $conditions[] = 'c.fecha_cita<=:hasta';
            $parameters['hasta'] = $filters['hasta'];
        }
        if (!empty($filters['empleado'])) {
            $conditions[] = 'c.id_empleado=:empleado';
            $parameters['empleado'] = $filters['empleado'];
        }
        if (!empty($filters['sucursal'])) {
            $conditions[] = 'c.id_sucursal=:sucursal';
            $parameters['sucursal'] = $filters['sucursal'];
        }
        if (!empty($filters['estado'])) {
            $conditions[] = 'c.estado=:estado';
            $parameters['estado'] = $filters['estado'];
        }
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $query = $this->db->prepare($sql);
        $query->execute($parameters);
        return (int) $query->fetchColumn();
    }

    public function create(array $data): int
    {
        $this->db->beginTransaction();
        try {
            if ($data['cliente'] !== null) {
                $client = $this->db->prepare(
                    "SELECT 1 FROM usuarios u JOIN roles r ON r.id_rol=u.id_rol
                     WHERE u.id_usuario=:id AND r.nombre_rol='Cliente' LIMIT 1"
                );
                $client->execute(['id' => $data['cliente']]);
                if (!$client->fetchColumn()) {
                    throw new DomainException('Selecciona una cuenta con rol Cliente para la cita.');
                }
            } elseif ($data['cliente_nombre'] === '' || $data['cliente_apellidos'] === ''
                || $data['cliente_telefono'] === '' || $data['cliente_dni'] === '') {
                throw new DomainException('Completa los datos de la persona que asistirá a la cita.');
            }

            $branch = $this->db->prepare('SELECT id_sucursal FROM sucursales WHERE id_sucursal=:id AND activa=1 FOR UPDATE');
            $branch->execute(['id' => $data['sucursal']]);
            if (!$branch->fetchColumn()) {
                throw new DomainException('Selecciona una sucursal activa.');
            }

            // Locking the employee row serializes bookings for that employee.
            $lock = $this->db->prepare('SELECT id_empleado FROM empleados WHERE id_empleado=:id FOR UPDATE');
            $lock->execute(['id' => $data['empleado']]);
            if (!$lock->fetch()) {
                throw new DomainException('El empleado seleccionado no existe.');
            }

            $service = $this->db->prepare(
                'SELECT s.duracion_minutos,COALESCE(bs.precio_especial,s.precio) AS precio
                 FROM servicios s
                 JOIN sucursales_servicios bs ON bs.id_servicio=s.id_servicio
                 WHERE s.id_servicio=:id AND bs.id_sucursal=:branch AND bs.activo=1'
            );
            $service->execute(['id' => $data['servicio'], 'branch' => $data['sucursal']]);
            $serviceRow = $service->fetch();
            if (!$serviceRow) {
                throw new DomainException('El servicio seleccionado no existe.');
            }
            $duration = (int) $serviceRow['duracion_minutos'];

            $availability = $this->db->prepare(
                'SELECT 1 FROM sucursales_servicios bs
                 JOIN sucursales_empleados be ON be.id_sucursal=bs.id_sucursal
                 JOIN empleados_servicios es ON es.id_empleado=be.id_empleado
                                               AND es.id_servicio=bs.id_servicio
                 WHERE bs.id_sucursal=:branch AND bs.id_servicio=:service
                   AND be.id_empleado=:employee AND bs.activo=1 AND be.activo=1 LIMIT 1'
            );
            $availability->execute([
                'branch' => $data['sucursal'], 'service' => $data['servicio'],
                'employee' => $data['empleado'],
            ]);
            if (!$availability->fetchColumn()) {
                throw new DomainException('El profesional no ofrece ese servicio en la sucursal elegida.');
            }

            $day = [
                'Monday' => 'Lunes', 'Tuesday' => 'Martes', 'Wednesday' => 'Miércoles',
                'Thursday' => 'Jueves', 'Friday' => 'Viernes', 'Saturday' => 'Sábado',
                'Sunday' => 'Domingo',
            ][date('l', strtotime($data['fecha']))];
            $absence = $this->db->prepare(
                "SELECT 1 FROM ausencias_empleados
                 WHERE id_empleado=:employee AND estado='Aprobada'
                   AND fecha_inicio<=:start_date AND fecha_fin>=:end_date LIMIT 1"
            );
            $absence->execute([
                'employee' => $data['empleado'],
                'start_date' => $data['fecha'],
                'end_date' => $data['fecha'],
            ]);
            if ($absence->fetchColumn()) {
                throw new DomainException('El profesional tiene una ausencia aprobada en esa fecha.');
            }

            $schedule = $this->db->prepare(
                'SELECT 1 FROM horarios WHERE id_empleado=:empleado AND dia_semana=:dia
                 AND hora_inicio<=:inicio AND hora_fin>=:fin LIMIT 1'
            );
            $start = strtotime($data['fecha'] . ' ' . $data['hora']);
            $end = $start + ((int) $duration * 60);
            if (date('Y-m-d', $end) !== $data['fecha']) {
                throw new DomainException('La duración del servicio debe terminar dentro de la misma jornada.');
            }
            $endTime = date('H:i:s', $end);
            $schedule->execute([
                'empleado' => $data['empleado'],
                'dia' => $day,
                'inicio' => $data['hora'],
                'fin' => $endTime,
            ]);
            $hasRegularHours = (bool) $schedule->fetchColumn();

            $specialHours = $this->db->prepare(
                "SELECT 1 FROM excepciones_horario
                 WHERE id_empleado=:employee AND fecha=:date AND tipo='Horario especial'
                   AND hora_inicio<=:start AND hora_fin>=:end LIMIT 1"
            );
            $specialHours->execute([
                'employee' => $data['empleado'], 'date' => $data['fecha'],
                'start' => $data['hora'], 'end' => $endTime,
            ]);
            $hasSpecialHours = (bool) $specialHours->fetchColumn();
            if (!$hasRegularHours && !$hasSpecialHours) {
                throw new DomainException('El horario solicitado no está dentro de la jornada del empleado.');
            }

            $blocked = $this->db->prepare(
                "SELECT 1 FROM excepciones_horario
                 WHERE id_empleado=:employee AND fecha=:date AND tipo='Bloqueo'
                   AND (hora_inicio IS NULL OR (hora_inicio<:end AND hora_fin>:start))
                 LIMIT 1"
            );
            $blocked->execute([
                'employee' => $data['empleado'], 'date' => $data['fecha'],
                'start' => $data['hora'], 'end' => $endTime,
            ]);
            if ($blocked->fetchColumn()) {
                throw new DomainException('El horario está bloqueado por una excepción.');
            }

            // Compare appointment intervals using each service's duration.
            $overlap = $this->db->prepare(
                "SELECT c.id_cita, s.duracion_minutos FROM citas c
                 JOIN servicios s ON s.id_servicio=c.id_servicio
                 WHERE c.id_empleado=:empleado AND c.fecha_cita=:fecha
                 AND c.estado NOT IN ('Cancelada','Cancelado')
                 AND ADDTIME(c.hora_cita, SEC_TO_TIME(s.duracion_minutos * 60)) > :inicio
                 AND c.hora_cita < :fin"
            );
            $overlap->execute([
                'empleado' => $data['empleado'],
                'fecha' => $data['fecha'],
                'inicio' => $data['hora'],
                'fin' => $endTime,
            ]);
            if ($overlap->fetch()) {
                throw new DomainException('Ese horario coincide con otra cita. Selecciona una hora distinta.');
            }

            $resourceId = $data['recurso'] ?? null;
            if ($resourceId) {
                $resource = $this->db->prepare(
                    'SELECT capacidad FROM recursos
                     WHERE id_recurso=:resource AND id_sucursal=:branch AND activo=1 FOR UPDATE'
                );
                $resource->execute(['resource' => $resourceId, 'branch' => $data['sucursal']]);
                $resourceCapacity = $resource->fetchColumn();
                if (!$resourceCapacity) {
                    throw new DomainException('El recurso elegido no pertenece a la sucursal seleccionada.');
                }
                $resourceBusy = $this->db->prepare(
                    "SELECT COUNT(*) FROM citas_recursos cr
                     JOIN citas c ON c.id_cita=cr.id_cita
                     JOIN servicios s ON s.id_servicio=c.id_servicio
                     WHERE cr.id_recurso=:resource AND c.fecha_cita=:date
                       AND c.estado NOT IN ('Cancelada','Cancelado')
                       AND ADDTIME(c.hora_cita,SEC_TO_TIME(s.duracion_minutos*60))>:start
                       AND c.hora_cita<:end"
                );
                $resourceBusy->execute([
                    'resource' => $resourceId, 'date' => $data['fecha'],
                    'start' => $data['hora'], 'end' => $endTime,
                ]);
                if ((int) $resourceBusy->fetchColumn() >= (int) $resourceCapacity) {
                    throw new DomainException('El recurso no tiene capacidad disponible durante ese intervalo.');
                }
            }

            $discountAmount = 0.0;
            $discount = null;
            $discountCode = strtoupper(trim((string) ($data['descuento'] ?? '')));
            if ($discountCode !== '') {
                $discountQuery = $this->db->prepare(
                    'SELECT id_descuento,tipo,valor FROM descuentos
                     WHERE codigo=:code AND activo=1
                       AND fecha_inicio<=:start_date AND fecha_fin>=:end_date LIMIT 1'
                );
                $discountQuery->execute([
                    'code' => $discountCode,
                    'start_date' => $data['fecha'],
                    'end_date' => $data['fecha'],
                ]);
                $discount = $discountQuery->fetch();
                if (!$discount) {
                    throw new DomainException('El código de descuento no existe o no está vigente para esa fecha.');
                }
                $discountAmount = $discount['tipo'] === 'Porcentaje'
                    ? (float) $serviceRow['precio'] * (float) $discount['valor'] / 100
                    : (float) $discount['valor'];
                $discountAmount = min((float) $serviceRow['precio'], round($discountAmount, 2));
            }

            $insert = $this->db->prepare(
                "INSERT INTO citas
                 (id_cliente,cliente_nombre,cliente_apellidos,cliente_telefono,cliente_dni,
                  id_empleado,id_servicio,id_sucursal,fecha_cita,hora_cita,estado)
                 VALUES
                 (:cliente,:cliente_nombre,:cliente_apellidos,:cliente_telefono,:cliente_dni,
                  :empleado,:servicio,:sucursal,:fecha,:hora,'Pendiente')"
            );
            $insert->execute([
                'cliente' => $data['cliente'],
                'cliente_nombre' => $data['cliente_nombre'] !== '' ? $data['cliente_nombre'] : null,
                'cliente_apellidos' => $data['cliente_apellidos'] !== '' ? $data['cliente_apellidos'] : null,
                'cliente_telefono' => $data['cliente_telefono'] !== '' ? $data['cliente_telefono'] : null,
                'cliente_dni' => $data['cliente_dni'] !== '' ? $data['cliente_dni'] : null,
                'empleado' => $data['empleado'],
                'servicio' => $data['servicio'],
                'sucursal' => $data['sucursal'],
                'fecha' => $data['fecha'],
                'hora' => $data['hora'],
            ]);
            $id = (int) $this->db->lastInsertId();
            if ($resourceId) {
                $resourceLink = $this->db->prepare(
                    'INSERT INTO citas_recursos (id_cita,id_recurso) VALUES (:appointment,:resource)'
                );
                $resourceLink->execute(['appointment' => $id, 'resource' => $resourceId]);
            }
            if ($discount) {
                $discountLink = $this->db->prepare(
                    'INSERT INTO citas_descuentos (id_cita,id_descuento,monto_aplicado)
                     VALUES (:appointment,:discount,:amount)'
                );
                $discountLink->execute([
                    'appointment' => $id, 'discount' => $discount['id_descuento'],
                    'amount' => $discountAmount,
                ]);
            }
            $audit = $this->db->prepare(
                "INSERT INTO auditoria_citas (id_cita,accion,detalles) VALUES (:id,'Creación','Cita registrada')"
            );
            $audit->execute(['id' => $id]);
            $history = $this->db->prepare(
                "INSERT INTO historial_estados_cita
                 (id_cita,id_usuario,estado_anterior,estado_nuevo)
                 VALUES (:appointment,:user,NULL,'Pendiente')"
            );
            $history->execute(['appointment' => $id, 'user' => $data['cliente']]);
            if ($data['cliente'] !== null) {
                $this->notify($data['cliente'], $id, 'cita_creada');
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function updateStatus(int $id, string $status, int $userId, ?int $employeeId = null): void
    {
        $this->db->beginTransaction();
        try {
            $current = $this->db->prepare(
                'SELECT c.estado,c.id_cliente,c.id_empleado,c.id_servicio,c.id_sucursal,
                        s.nombre AS servicio,COALESCE(bs.precio_especial,s.precio) AS precio,
                        u.email,u.nombre AS cliente
                 FROM citas c JOIN servicios s ON s.id_servicio=c.id_servicio
                 LEFT JOIN sucursales_servicios bs
                    ON bs.id_sucursal=c.id_sucursal AND bs.id_servicio=c.id_servicio
                 LEFT JOIN usuarios u ON u.id_usuario=c.id_cliente
                 WHERE c.id_cita=:id FOR UPDATE'
            );
            $current->execute(['id' => $id]);
            $appointment = $current->fetch();
            if (!$appointment) {
                throw new DomainException('No se encontró la cita solicitada.');
            }
            if ($employeeId !== null && (int) $appointment['id_empleado'] !== $employeeId) {
                throw new DomainException('No tienes permiso para actualizar una cita que no está asignada a tu perfil.');
            }
            $query = $this->db->prepare('UPDATE citas SET estado=:status WHERE id_cita=:id');
            $query->execute(['status' => $status, 'id' => $id]);
            if ($appointment['estado'] !== $status) {
                $history = $this->db->prepare(
                    'INSERT INTO historial_estados_cita
                     (id_cita,id_usuario,estado_anterior,estado_nuevo)
                     VALUES (:appointment,:user,:old,:new)'
                );
                $history->execute([
                    'appointment' => $id, 'user' => $userId,
                    'old' => $appointment['estado'], 'new' => $status,
                ]);
            }
            $audit = $this->db->prepare(
                'INSERT INTO auditoria_citas (id_cita,accion,detalles) VALUES (:id,:accion,:detalles)'
            );
            $audit->execute(['id' => $id, 'accion' => 'Cambio de estado', 'detalles' => 'Nuevo estado: ' . $status]);
            if ($appointment['id_cliente'] !== null) {
                $this->notify((int) $appointment['id_cliente'], $id, 'cita_estado');
            }
            if ($status === 'Completada') {
                $this->issueInvoice($id, $appointment);
            }
            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function find(int $id): ?array
    {
        $query = $this->db->prepare(
            'SELECT c.*, s.precio FROM citas c JOIN servicios s ON s.id_servicio=c.id_servicio WHERE c.id_cita=:id'
        );
        $query->execute(['id' => $id]);
        return $query->fetch() ?: null;
    }

    public function dashboard(): array
    {
        return [
            'today' => (int) $this->db->query("SELECT COUNT(*) FROM citas WHERE fecha_cita=CURDATE() AND estado<>'Cancelada'")->fetchColumn(),
            'pending' => (int) $this->db->query("SELECT COUNT(*) FROM citas WHERE estado='Pendiente'")->fetchColumn(),
            'clients' => (int) $this->db->query("SELECT COUNT(*) FROM usuarios u JOIN roles r ON r.id_rol=u.id_rol WHERE r.nombre_rol='Cliente'")->fetchColumn(),
            'revenue' => (float) $this->db->query("SELECT COALESCE(SUM(monto),0) FROM pagos WHERE estado_pago='Completado' AND MONTH(fecha_pago)=MONTH(CURDATE()) AND YEAR(fecha_pago)=YEAR(CURDATE())")->fetchColumn(),
        ];
    }

    public function recent(): array
    {
        return $this->db->query(
            "SELECT c.id_cita,c.fecha_cita,c.hora_cita,c.estado,
                    COALESCE(
                        NULLIF(TRIM(CONCAT_WS(' ',c.cliente_nombre,c.cliente_apellidos)),''),
                        u.nombre
                    ) AS cliente,
                    s.nombre AS servicio
             FROM citas c LEFT JOIN usuarios u ON u.id_usuario=c.id_cliente
             JOIN servicios s ON s.id_servicio=c.id_servicio
             ORDER BY c.fecha_registro DESC LIMIT 6"
        )->fetchAll();
    }

    private function notify(int $userId, int $appointmentId, string $templateCode): void
    {
        $template = $this->db->prepare(
            'SELECT id_plantilla FROM plantillas_notificacion
             WHERE codigo=:code AND activa=1 LIMIT 1'
        );
        $template->execute(['code' => $templateCode]);
        $templateId = $template->fetchColumn();
        $recipient = $this->db->prepare('SELECT email FROM usuarios WHERE id_usuario=:id');
        $recipient->execute(['id' => $userId]);
        $email = $recipient->fetchColumn();
        if (!$email) {
            return;
        }
        $insert = $this->db->prepare(
            "INSERT INTO notificaciones
             (id_usuario,id_plantilla,id_cita,canal,destinatario,estado)
             VALUES (:user,:template,:appointment,'Sistema',:destination,'Pendiente')"
        );
        $insert->execute([
            'user' => $userId,
            'template' => $templateId ?: null,
            'appointment' => $appointmentId,
            'destination' => $email,
        ]);
    }

    private function issueInvoice(int $appointmentId, array $appointment): void
    {
        $existing = $this->db->prepare('SELECT id_factura FROM facturas WHERE id_cita=:id');
        $existing->execute(['id' => $appointmentId]);
        if ($existing->fetchColumn()) {
            return;
        }
        $discountQuery = $this->db->prepare(
            'SELECT COALESCE(SUM(monto_aplicado),0)
             FROM citas_descuentos WHERE id_cita=:id'
        );
        $discountQuery->execute(['id' => $appointmentId]);
        $discountAmount = (float) $discountQuery->fetchColumn();
        $price = (float) $appointment['precio'];
        $total = max(0, round($price - $discountAmount, 2));
        $folio = sprintf('CN-%d-%s', $appointmentId, date('YmdHis'));
        $invoice = $this->db->prepare(
            "INSERT INTO facturas (id_cita,folio,subtotal,impuesto,total,estado)
             VALUES (:appointment,:folio,:subtotal,0,:total,'Emitida')"
        );
        $invoice->execute([
            'appointment' => $appointmentId,
            'folio' => $folio,
            'subtotal' => $price,
            'total' => $total,
        ]);
        $invoiceId = (int) $this->db->lastInsertId();
        $detail = $this->db->prepare(
        'INSERT INTO detalle_facturas
         (id_factura,id_servicio,descripcion,cantidad,precio_unitario,importe)
         VALUES (:invoice,:service,:description,1,:unit_price,:line_total)'
        );
        $detail->execute([
        'invoice' => $invoiceId,
        'service' => $appointment['id_servicio'],
        'description' => $appointment['servicio'],
        'unit_price' => $price,
        'line_total' => $price,
        ]);
        if ($discountAmount > 0) {
            $discountDetail = $this->db->prepare(
                "INSERT INTO detalle_facturas
                 (id_factura,id_servicio,descripcion,cantidad,precio_unitario,importe)
                 VALUES (:invoice,NULL,'Descuento aplicado',1,:amount,:negative)"
            );
            $discountDetail->execute([
                'invoice' => $invoiceId,
                'amount' => -$discountAmount,
                'negative' => -$discountAmount,
            ]);
        }
    }
}
