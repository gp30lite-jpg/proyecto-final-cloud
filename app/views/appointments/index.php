<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue"><?= $isAdmin ? 'OPERACIÓN' : 'RESERVAS' ?></span>
        <h1><?= e($title) ?></h1>
        <p>
            <?= $isAdmin
                ? 'Consulta las reservas y actualiza su estado.'
                : 'Selecciona un servicio y un profesional para solicitar tu cita.' ?>
        </p>
    </div>
    <a class="button button-primary" href="#booking-form">
        <span>＋</span> <?= $isAdmin ? 'Nueva cita' : 'Agendar reserva' ?>
    </a>
</div>

<section class="panel form-panel booking-panel" id="booking-form">
    <div class="panel-heading">
        <div>
            <h2><?= $isAdmin ? 'Agendar una cita' : 'Solicitar una cita' ?></h2>
            <p>
                <?= $isAdmin
                    ? 'Registra una reserva para un cliente y consulta la disponibilidad del equipo.'
                    : 'La disponibilidad se valida con la jornada del profesional y la duración del servicio.' ?>
            </p>
        </div>
    </div>
    <?php if (!$branches || !$services || !$employees): ?>
        <div class="notice-box">
            Aún faltan sucursales, servicios o profesionales para registrar una cita.
        </div>
    <?php else: ?>
        <form method="post" class="booking-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">

            <?php if ($isAdmin): ?>
                <label>
                    Cuenta de cliente (opcional)
                    <select name="cliente">
                        <option value="">Persona sin cuenta</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= e($client['id_usuario']) ?>">
                                <?= e($client['nombre']) ?> · <?= e($client['email']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="form-row">
                    <label>
                        Nombre
                        <input name="nombre_cliente" maxlength="100" required autocomplete="given-name">
                    </label>
                    <label>
                        Apellidos
                        <input name="apellidos_cliente" maxlength="100" required autocomplete="family-name">
                    </label>
                </div>
                <div class="form-row">
                    <label>
                        Teléfono
                        <input name="telefono_cliente" type="tel" maxlength="20" required autocomplete="tel">
                    </label>
                    <label>
                        DNI (8 dígitos)
                        <input
                            name="dni_cliente"
                            inputmode="numeric"
                            pattern="[0-9]{8}"
                            maxlength="8"
                            required
                            autocomplete="off"
                        >
                    </label>
                </div>
            <?php endif; ?>

            <label>
                Sucursal
                <select
                    name="sucursal"
                    required
                    onchange="window.location.href='appointments?sucursal='+this.value"
                >
                    <option value="">Selecciona sucursal</option>
                    <?php foreach ($branches as $branch): ?>
                        <option
                            value="<?= e($branch['id_sucursal']) ?>"
                            <?= $selectedBranch === (int) $branch['id_sucursal'] ? 'selected' : '' ?>
                        >
                            <?= e($branch['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Servicio
                <select name="servicio" required>
                    <option value="">Selecciona un servicio</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= e($service['id_servicio']) ?>">
                            <?= e($service['nombre']) ?>
                            <?= $service['categoria'] ? ' · ' . e($service['categoria']) : '' ?>
                            · <?= e(format_money($service['precio_especial'] ?? $service['precio'])) ?>
                            · <?= e($service['duracion_minutos']) ?> min
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Profesional
                <select name="empleado" required>
                    <option value="">Selecciona un profesional</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?= e($employee['id_empleado']) ?>">
                            <?= e($employee['nombre']) ?> · <?= e($employee['nombre_especialidad']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <?php if ($resources): ?>
                <label>
                    Recurso opcional
                    <select name="recurso">
                        <option value="">Sin asignar</option>
                        <?php foreach ($resources as $resource): ?>
                            <option value="<?= e($resource['id_recurso']) ?>">
                                <?= e($resource['nombre']) ?> · <?= e($resource['tipo']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>

            <?php if ($discounts): ?>
                <label>
                    Código de descuento opcional
                    <select name="descuento">
                        <option value="">Sin descuento</option>
                        <?php foreach ($discounts as $discount): ?>
                            <option value="<?= e($discount['codigo']) ?>">
                                <?= e($discount['codigo']) ?>
                                · <?= e($discount['tipo'] === 'Porcentaje'
                                    ? $discount['valor'] . '%'
                                    : format_money($discount['valor'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>

            <label>
                Fecha
                <input type="date" name="fecha" min="<?= e(date('Y-m-d')) ?>" required>
            </label>
            <label>
                Hora
                <input type="time" name="hora" required>
            </label>
            <button class="button button-primary booking-submit" type="submit">
                <?= $isAdmin ? 'Registrar cita' : 'Solicitar cita' ?> <span>→</span>
            </button>
        </form>
    <?php endif; ?>
</section>

<section class="panel table-panel section-gap">
    <div class="panel-heading">
        <div>
            <h2><?= $isAdmin ? 'Todas las citas' : 'Tus reservas' ?></h2>
            <p>
                <?= count($appointments) ?>
                <?= count($appointments) === 1 ? 'cita' : 'citas' ?> en esta vista.
            </p>
        </div>
    </div>
    <?php if ($filterError): ?>
        <div class="alert alert-error filter-alert"><?= e($filterError) ?></div>
    <?php endif; ?>
    <form method="get" action="<?= e(url('appointments')) ?>" class="appointment-filters">
        <label>
            Desde
            <input type="date" name="fecha_desde" value="<?= e($filters['desde']) ?>">
        </label>
        <label>
            Hasta
            <input type="date" name="fecha_hasta" value="<?= e($filters['hasta']) ?>">
        </label>
        <label>
            Empleado
            <select name="empleado">
                <option value="">Todos los empleados</option>
                <?php foreach ($employeeOptions as $employee): ?>
                    <option
                        value="<?= e($employee['id_empleado']) ?>"
                        <?= (int) $filters['empleado'] === (int) $employee['id_empleado'] ? 'selected' : '' ?>
                    >
                        <?= e($employee['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Sucursal
            <select name="sucursal_filtro">
                <option value="">Todas las sucursales</option>
                <?php foreach ($branchOptions as $branch): ?>
                    <option
                        value="<?= e($branch['id_sucursal']) ?>"
                        <?= (int) $filters['sucursal'] === (int) $branch['id_sucursal'] ? 'selected' : '' ?>
                    >
                        <?= e($branch['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Estado
            <select name="estado">
                <option value="">Todos los estados</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= e($status) ?>" <?= $filters['estado'] === $status ? 'selected' : '' ?>>
                        <?= e($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Ordenar por
            <select name="orden">
                <option value="fecha_desc" <?= $filters['orden'] === 'fecha_desc' ? 'selected' : '' ?>>
                    Fecha: más reciente
                </option>
                <option value="fecha_asc" <?= $filters['orden'] === 'fecha_asc' ? 'selected' : '' ?>>
                    Fecha: más próxima
                </option>
                <option value="empleado" <?= $filters['orden'] === 'empleado' ? 'selected' : '' ?>>
                    Empleado: A–Z
                </option>
                <option value="estado" <?= $filters['orden'] === 'estado' ? 'selected' : '' ?>>
                    Estado
                </option>
            </select>
        </label>
        <div class="filter-actions">
            <button class="button button-primary button-small" type="submit">Aplicar filtros</button>
            <a class="button button-secondary button-small" href="<?= e(url('appointments')) ?>">Limpiar</a>
        </div>
    </form>

    <?php if (!$appointments): ?>
        <div class="empty-inline">
            <?= $isAdmin
                ? 'No hay citas que coincidan con los filtros.'
                : 'No tienes citas que coincidan con los filtros. Puedes agendar una reserva cuando quieras.' ?>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <?php if ($isAdmin): ?>
                            <th>Cliente</th>
                        <?php endif; ?>
                        <th>Servicio</th>
                        <th>Profesional</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Importe</th>
                        <th>Estado</th>
                        <?php if ($isAdmin): ?>
                            <th>Sucursal</th>
                            <th>Actualizar</th>
                            <th>Último movimiento</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <?php if ($isAdmin): ?>
                                <td>
                                    <strong><?= e($appointment['cliente'] ?: '—') ?></strong>
                                    <?php if ($isAdmin && !empty($appointment['cliente_telefono'])): ?>
                                        <small class="cell-subtitle">
                                            Tel. <?= e($appointment['cliente_telefono']) ?>
                                            · DNI <?= e($appointment['cliente_dni']) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <td><?= e($appointment['servicio'] ?: '—') ?></td>
                            <td><?= e($appointment['empleado'] ?: '—') ?></td>
                            <td>
                                <?= e($appointment['fecha_cita']
                                    ? date('d/m/Y', strtotime($appointment['fecha_cita']))
                                    : '—') ?>
                            </td>
                            <td>
                                <?= e($appointment['hora_cita']
                                    ? substr($appointment['hora_cita'], 0, 5)
                                    : '—') ?>
                            </td>
                            <td>
                                <?= e(isset($appointment['precio'])
                                    ? format_money($appointment['precio'])
                                    : '—') ?>
                            </td>
                            <td>
                                <span class="status status-<?= e(status_class($appointment['estado'] ?? '')) ?>">
                                    <?= e($appointment['estado'] ?: 'Sin estado') ?>
                                </span>
                            </td>
                            <?php if ($isAdmin): ?>
                                <td><?= e($appointment['sucursal'] ?: '—') ?></td>
                                <td>
                                    <form method="post" class="inline-status">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="status">
                                        <input type="hidden" name="id" value="<?= e($appointment['id_cita']) ?>">
                                        <select name="estado" aria-label="Estado de cita">
                                            <?php foreach ($statuses as $status): ?>
                                                <option <?= $appointment['estado'] === $status ? 'selected' : '' ?>>
                                                    <?= e($status) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="button button-small button-secondary" type="submit">
                                            Guardar
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <span class="audit-summary">
                                        <?= e($appointment['ultimo_estado']
                                            ? 'Estado: ' . $appointment['ultimo_estado']
                                            : ($appointment['ultima_accion'] ?: 'Sin movimientos')) ?>
                                    </span>
                                    <small class="cell-subtitle">
                                        <?= e($appointment['ultimo_cambio_estado']
                                            ? date('d/m/Y H:i', strtotime($appointment['ultimo_cambio_estado']))
                                            : ($appointment['ultimo_detalle']
                                                ?: ($appointment['ultimo_cambio']
                                                    ? date('d/m/Y H:i', strtotime($appointment['ultimo_cambio']))
                                                    : 'Sin auditoría registrada'))) ?>
                                    </small>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        $paginationParams = [
            'fecha_desde' => $filters['desde'],
            'fecha_hasta' => $filters['hasta'],
            'empleado' => $filters['empleado'] ?: '',
            'sucursal_filtro' => $filters['sucursal'] ?: '',
            'estado' => $filters['estado'],
            'orden' => $filters['orden'],
        ];
        $paginationParams = array_filter(
            $paginationParams,
            static fn (string|int $value): bool => $value !== '' && $value !== 0
        );
        ?>
        <nav class="pagination" aria-label="Paginación de citas">
            <span class="pagination-summary">
                Página <?= e($pagination['page']) ?> de <?= e($pagination['pages']) ?>
                · <?= e($pagination['total']) ?> resultado(s)
            </span>
            <?php if ($pagination['pages'] > 1): ?>
                <?php if ($pagination['page'] > 1): ?>
                    <?php $previousParams = $paginationParams; $previousParams['pagina'] = $pagination['page'] - 1; ?>
                    <a class="button button-secondary button-small" href="<?= e(url('appointments', $previousParams)) ?>">Anterior</a>
                <?php endif; ?>
                <?php if ($pagination['page'] < $pagination['pages']): ?>
                    <?php $nextParams = $paginationParams; $nextParams['pagina'] = $pagination['page'] + 1; ?>
                    <a class="button button-primary button-small" href="<?= e(url('appointments', $nextParams)) ?>">Siguiente</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
