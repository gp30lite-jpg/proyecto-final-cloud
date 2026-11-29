<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">TU ESPACIO</span>
        <h1>Hola, <?= e($user['name']) ?></h1>
        <p>Consulta tus próximas citas o reserva una nueva experiencia.</p>
    </div>
    <a class="button button-primary" href="<?= e(url('appointments')) ?>">
        <span>＋</span> Reservar una cita
    </a>
</div>

<section class="panel table-panel">
    <div class="panel-heading">
        <div>
            <h2>Mis citas</h2>
            <p>Historial y estado de tus reservas.</p>
        </div>
    </div>
    <?php if (!$appointments): ?>
        <div class="empty-state empty-state-compact">
            <span class="empty-icon">▦</span>
            <h2>Aún no tienes citas</h2>
            <p>Elige un servicio y horario para agendar tu primera cita.</p>
            <a class="button button-primary" href="<?= e(url('appointments')) ?>">Explorar citas</a>
        </div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Profesional</th>
                        <th>Fecha y hora</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $row): ?>
                        <tr>
                            <td><strong><?= e($row['servicio']) ?></strong></td>
                            <td><?= e($row['empleado']) ?></td>
                            <td>
                                <?= e(date('d/m/Y', strtotime($row['fecha_cita']))) ?>
                                · <?= e(substr($row['hora_cita'], 0, 5)) ?>
                            </td>
                            <td>
                                <span class="status status-<?= e(status_class($row['estado'])) ?>">
                                    <?= e($row['estado']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
