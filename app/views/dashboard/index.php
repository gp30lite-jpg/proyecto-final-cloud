<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">VISTA GENERAL</span>
        <h1>Buenos días, <?= e($user['name']) ?></h1>
        <p>Este es el resumen de actividad de tu espacio de trabajo.</p>
    </div>
    <a class="button button-primary" href="<?= e(url('appointments')) ?>">
        <span>＋</span> Nueva cita
    </a>
</div>

<div class="metric-grid">
    <article class="metric-card">
        <div class="metric-top">
            <span>Citas de hoy</span>
            <span class="metric-icon icon-blue">▦</span>
        </div>
        <strong><?= e($metrics['today']) ?></strong>
        <small>Reservas programadas para hoy</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Por confirmar</span>
            <span class="metric-icon icon-amber">◷</span>
        </div>
        <strong><?= e($metrics['pending']) ?></strong>
        <small>Citas pendientes de confirmación</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Clientes registrados</span>
            <span class="metric-icon icon-violet">♙</span>
        </div>
        <strong><?= e($metrics['clients']) ?></strong>
        <small>Personas en tu comunidad</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Ingresos del mes</span>
            <span class="metric-icon icon-green">↗</span>
        </div>
        <strong><?= e(format_money($metrics['revenue'])) ?></strong>
        <small>Pagos completados este mes</small>
    </article>
</div>

<section class="panel table-panel">
    <div class="panel-heading">
        <div>
            <h2>Actividad reciente</h2>
            <p>Las últimas citas registradas en el sistema.</p>
        </div>
        <a class="text-link" href="<?= e(url('appointments')) ?>">
            Ver todas <span>→</span>
        </a>
    </div>
    <?php if (!$recent): ?>
        <div class="empty-inline">Todavía no hay citas registradas.</div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Servicio</th>
                        <th>Fecha y hora</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td><strong><?= e($row['cliente']) ?></strong></td>
                            <td><?= e($row['servicio']) ?></td>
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
