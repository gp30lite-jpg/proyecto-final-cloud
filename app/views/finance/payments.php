<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">ADMINISTRACIÓN</span>
        <h1>Pagos</h1>
        <p>Registra pagos asociados a una cita y consulta los movimientos.</p>
    </div>
</div>

<div class="content-grid content-grid-form">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Registrar pago</h2>
                <p>El importe incluye el precio especial de la sucursal y los descuentos aplicados.</p>
            </div>
        </div>
        <?php if (!$payable): ?>
            <div class="notice-box">No tienes citas disponibles para registrar un pago.</div>
        <?php else: ?>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    Cita
                    <select name="cita" required>
                        <option value="">Selecciona una cita</option>
                        <?php foreach ($payable as $row): ?>
                            <option value="<?= e($row['id_cita']) ?>">
                                <?= e(date('d/m/Y', strtotime($row['fecha_cita']))) ?>
                                · <?= e($row['servicio']) ?>
                                · <?= e(format_money($row['monto_pendiente'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Monto
                    <input type="number" name="monto" min="0.01" step="0.01" required placeholder="0.00">
                </label>
                <label>
                    Método de pago
                    <select name="metodo" required>
                        <option value="">Selecciona un método</option>
                        <?php foreach ($paymentMethods as $method): ?>
                            <option><?= e($method) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button class="button button-primary" type="submit">Registrar pago</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Historial de pagos</h2>
                <p><?= count($payments) ?> movimiento(s) registrado(s).</p>
            </div>
        </div>
        <?php if (!$payments): ?>
            <div class="empty-inline">Todavía no hay pagos registrados.</div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <?php if ($isAdmin): ?>
                                <th>Cliente</th>
                            <?php endif; ?>
                            <th>Servicio</th>
                            <th>Fecha</th>
                            <th>Método</th>
                            <th>Monto</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <?php if ($isAdmin): ?>
                                    <td><?= e($payment['cliente']) ?></td>
                                <?php endif; ?>
                                <td><?= e($payment['servicio']) ?></td>
                                <td><?= e(date('d/m/Y', strtotime($payment['fecha_pago']))) ?></td>
                                <td><?= e($payment['metodo_pago']) ?></td>
                                <td><strong><?= e(format_money($payment['monto'])) ?></strong></td>
                                <td>
                                    <span class="status status-<?= e(status_class($payment['estado_pago'])) ?>">
                                        <?= e($payment['estado_pago']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
