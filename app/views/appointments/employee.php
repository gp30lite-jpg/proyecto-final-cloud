<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">EQUIPO</span>
        <h1>Mi agenda</h1>
        <p>Consulta las citas asignadas a tu perfil y actualiza su estado.</p>
    </div>
</div>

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
