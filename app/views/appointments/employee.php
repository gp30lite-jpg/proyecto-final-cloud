<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">EQUIPO</span>
        <h1>Mi agenda</h1>
        <p>Consulta las citas asignadas a tu perfil y actualiza su estado.</p>
    </div>
</div>

<?php if (!$employeeMissing): ?>
<section class="panel form-panel booking-panel section-gap">
    <div class="panel-heading">
        <div>
            <h2>Agendar para una persona sin cuenta</h2>
            <p>Registra sus datos y elige uno de los servicios disponibles en tus sucursales.</p>
        </div>
    </div>
    <?php if (!$branches): ?>
        <div class="notice-box">
            Tu perfil aún no tiene una sucursal activa. Pide al administrador que revise tu configuración.
        </div>
    <?php else: ?>
        <form method="post" class="booking-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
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
            <label>
                Sucursal
                <select
                    name="sucursal"
                    required
                    onchange="window.location.href='appointments?sucursal='+this.value"
                >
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
            <?php if ($services): ?>
                <label>
                    Servicio
                    <select name="servicio" required>
                        <option value="">Selecciona un servicio</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= e($service['id_servicio']) ?>">
                                <?= e($service['nombre']) ?>
                                · <?= e(format_money($service['precio_especial'] ?? $service['precio'])) ?>
                                · <?= e($service['duracion_minutos']) ?> min
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php else: ?>
                <div class="notice-box">
                    No tienes servicios asignados en esta sucursal. Selecciona otra o pide al administrador que revise tu perfil.
                </div>
            <?php endif; ?>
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
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
            <div class="form-row">
                <label>
                    Fecha
                    <input type="date" name="fecha" min="<?= e(date('Y-m-d')) ?>" required>
                </label>
                <label>
                    Hora
                    <input type="time" name="hora" required>
                </label>
            </div>
            <?php if ($services): ?>
                <button class="button button-primary booking-submit" type="submit">
                    Registrar cita <span>→</span>
                </button>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="panel table-panel">
    <div class="panel-heading">
        <div>
            <h2>Citas asignadas</h2>
            <?php if (!$employeeMissing): ?>
                <p><?= count($appointments) ?> cita(s) en tu agenda.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($employeeMissing): ?>
        <div class="notice-box">
            Tu cuenta todavía no tiene un perfil de empleado.
            Pídele a un administrador que lo configure en Equipo y horarios.
        </div>
    <?php elseif (!$appointments): ?>
        <div class="empty-inline">Todavía no tienes citas asignadas.</div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Servicio</th>
                        <th>Sucursal</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Actualizar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><strong><?= e($appointment['cliente']) ?></strong></td>
                            <td><?= e($appointment['servicio']) ?></td>
                            <td><?= e($appointment['sucursal'] ?: '—') ?></td>
                            <td><?= e(date('d/m/Y', strtotime($appointment['fecha_cita']))) ?></td>
                            <td><?= e(substr($appointment['hora_cita'], 0, 5)) ?></td>
                            <td>
                                <span class="status status-<?= e(status_class($appointment['estado'])) ?>">
                                    <?= e($appointment['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="post" action="<?= e(url('appointments')) ?>" class="inline-status">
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
