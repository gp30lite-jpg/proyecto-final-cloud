<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">ADMINISTRACIÓN AVANZADA</span>
        <h1>Operación ampliada</h1>
        <p>Sedes, recursos, ausencias, descuentos y listas de espera conectados con las reservas.</p>
    </div>
</div>

<div class="metric-grid">
    <article class="metric-card">
        <div class="metric-top">
            <span>Sucursales activas</span>
            <span class="metric-icon icon-blue">⌂</span>
        </div>
        <strong><?= count($data['branches']) ?></strong>
        <small>Con servicios, empleados y recursos</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Facturas emitidas</span>
            <span class="metric-icon icon-green">▤</span>
        </div>
        <strong><?= e($data['invoiceCount']) ?></strong>
        <small>Se generan al completar una cita</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Movimientos de estado</span>
            <span class="metric-icon icon-violet">↻</span>
        </div>
        <strong><?= e($data['stateHistoryCount']) ?></strong>
        <small>Historial de las citas</small>
    </article>
    <article class="metric-card">
        <div class="metric-top">
            <span>Notificaciones</span>
            <span class="metric-icon icon-amber">✉</span>
        </div>
        <strong><?= e($data['notificationCount']) ?></strong>
        <small>Avisos de reserva y cambios de estado</small>
    </article>
</div>

<div class="content-grid section-gap">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Nueva sucursal</h2>
                <p>Al crearla, se habilitan los servicios y profesionales existentes.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="branch">
            <label>
                Nombre
                <input name="nombre" maxlength="100" required placeholder="Sucursal Centro">
            </label>
            <label>
                Dirección
                <input name="direccion" maxlength="255" required placeholder="Calle, número y ciudad">
            </label>
            <label>
                Teléfono
                <input name="telefono" maxlength="20" placeholder="+52 55 0000 0000">
            </label>
            <label>
                Zona horaria
                <input name="zona_horaria" maxlength="64" required value="America/Mexico_City">
            </label>
            <button class="button button-primary" type="submit">Crear sucursal</button>
        </form>
        <div class="compact-list">
            <?php foreach ($data['branches'] as $branch): ?>
                <div>
                    <strong><?= e($branch['nombre']) ?></strong>
                    <small><?= e($branch['direccion']) ?> · <?= e($branch['zona_horaria']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Categoría de servicio</h2>
                <p>Clasifica el catálogo y asigna la categoría al editar un servicio.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="category">
            <label>
                Nombre
                <input name="nombre" maxlength="100" required placeholder="Ej. Consultas">
            </label>
            <label>
                Descripción
                <textarea name="descripcion" rows="3" placeholder="Uso de esta categoría"></textarea>
            </label>
            <button class="button button-primary" type="submit">Crear categoría</button>
        </form>
        <div class="tag-list">
            <?php foreach ($data['categories'] as $category): ?>
                <span class="tag"><?= e($category['nombre']) ?></span>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<div class="content-grid section-gap">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Agregar recurso</h2>
                <p>Consultorio, equipo o espacio reservable de una sucursal.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="resource">
            <label>
                Sucursal
                <select name="sucursal" required>
                    <option value="">Selecciona una sucursal</option>
                    <?php foreach ($data['branches'] as $branch): ?>
                        <option value="<?= e($branch['id_sucursal']) ?>"><?= e($branch['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>
                    Nombre
                    <input name="nombre" maxlength="100" required placeholder="Consultorio 2">
                </label>
                <label>
                    Tipo
                    <input name="tipo" maxlength="50" required placeholder="Consultorio">
                </label>
            </div>
            <label>
                Capacidad
                <input type="number" name="capacidad" min="1" value="1" required>
            </label>
            <button class="button button-primary" type="submit">Guardar recurso</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Recursos</h2>
                <p>Espacios asociados a sucursales.</p>
            </div>
        </div>
        <?php if (!$data['resources']): ?>
            <div class="empty-inline">No hay recursos registrados.</div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Recurso</th>
                            <th>Sucursal</th>
                            <th>Tipo</th>
                            <th>Capacidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['resources'] as $resource): ?>
                            <tr>
                                <td><strong><?= e($resource['nombre']) ?></strong></td>
                                <td><?= e($resource['sucursal']) ?></td>
                                <td><?= e($resource['tipo']) ?></td>
                                <td><?= e($resource['capacidad']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="content-grid section-gap">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Código de descuento</h2>
                <p>Válido para citas creadas dentro de sus fechas.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="discount">
            <div class="form-row">
                <label>
                    Código
                    <input
                        name="codigo"
                        maxlength="40"
                        pattern="[A-Za-z0-9-]{3,40}"
                        required
                        placeholder="BIENVENIDA10"
                    >
                </label>
                <label>
                    Tipo
                    <select name="tipo">
                        <option>Porcentaje</option>
                        <option>Monto</option>
                    </select>
                </label>
            </div>
            <label>
                Valor
                <input type="number" name="valor" min="0.01" step="0.01" required placeholder="10">
            </label>
            <div class="form-row">
                <label>Desde<input type="date" name="fecha_inicio" required></label>
                <label>Hasta<input type="date" name="fecha_fin" required></label>
            </div>
            <label>
                Descripción
                <input name="descripcion" maxlength="255" placeholder="Descuento de bienvenida">
            </label>
            <button class="button button-primary" type="submit">Crear descuento</button>
        </form>
        <?php if ($data['discounts']): ?>
            <div class="tag-list">
                <?php foreach ($data['discounts'] as $discount): ?>
                    <span class="tag">
                        <?= e($discount['codigo']) ?>
                        · <?= e($discount['tipo'] === 'Porcentaje'
                            ? $discount['valor'] . '%'
                            : format_money($discount['valor'])) ?>
                    </span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Métodos de pago</h2>
                <p>Elige qué métodos aparecen al registrar un pago.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="payment_method">
            <label>
                Nuevo método
                <input name="nombre" maxlength="50" required placeholder="Billetera digital">
            </label>
            <button class="button button-primary" type="submit">Agregar método</button>
        </form>
        <div class="compact-list">
            <?php foreach ($data['methods'] as $method): ?>
                <div>
                    <strong><?= e($method['nombre']) ?></strong>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="toggle_payment_method">
                        <input type="hidden" name="nombre" value="<?= e($method['nombre']) ?>">
                        <input type="hidden" name="activo" value="<?= $method['activo'] ? '0' : '1' ?>">
                        <button class="action-link" type="submit">
                            <?= $method['activo'] ? 'Desactivar' : 'Activar' ?>
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<div class="content-grid section-gap">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Registrar ausencia</h2>
                <p>Las ausencias aprobadas bloquean la reserva en ese intervalo.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="absence">
            <label>
                Profesional
                <select name="empleado" required>
                    <option value="">Selecciona profesional</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?= e($employee['id_empleado']) ?>"><?= e($employee['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>Desde<input type="date" name="fecha_inicio" required></label>
                <label>Hasta<input type="date" name="fecha_fin" required></label>
            </div>
            <label>
                Motivo
                <input name="motivo" maxlength="255" required placeholder="Vacaciones">
            </label>
            <button class="button button-primary" type="submit">Guardar ausencia</button>
        </form>
        <?php if ($data['absences']): ?>
            <div class="compact-list">
                <?php foreach (array_slice($data['absences'], 0, 5) as $absence): ?>
                    <div>
                        <strong><?= e($absence['empleado']) ?> · <?= e($absence['estado']) ?></strong>
                        <small>
                            <?= e($absence['fecha_inicio']) ?> – <?= e($absence['fecha_fin']) ?>
                            · <?= e($absence['motivo']) ?>
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Excepción de horario</h2>
                <p>Bloquea un día o habilita un horario especial.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="exception">
            <label>
                Profesional
                <select name="empleado" required>
                    <option value="">Selecciona profesional</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?= e($employee['id_empleado']) ?>"><?= e($employee['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>Fecha<input type="date" name="fecha" required></label>
                <label>
                    Tipo
                    <select name="tipo">
                        <option>Bloqueo</option>
                        <option>Horario especial</option>
                    </select>
                </label>
            </div>
            <div class="form-row">
                <label>Desde<input type="time" name="hora_inicio"></label>
                <label>Hasta<input type="time" name="hora_fin"></label>
            </div>
            <label>
                Motivo
                <input name="motivo" maxlength="255" placeholder="Cierre por evento">
            </label>
            <button class="button button-primary" type="submit">Guardar excepción</button>
        </form>
    </section>
</div>

<div class="content-grid section-gap">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Lista de espera</h2>
                <p>Registra clientes que buscan un turno alternativo.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="waitlist">
            <label>
                Cliente
                <select name="cliente" required>
                    <option value="">Selecciona cliente</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= e($client['id_usuario']) ?>">
                            <?= e($client['nombre']) ?> · <?= e($client['email']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Servicio
                <select name="servicio" required>
                    <option value="">Selecciona servicio</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= e($service['id_servicio']) ?>"><?= e($service['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Profesional opcional
                <select name="empleado">
                    <option value="">Cualquier profesional</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?= e($employee['id_empleado']) ?>"><?= e($employee['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Sucursal opcional
                <select name="sucursal">
                    <option value="">Cualquier sucursal</option>
                    <?php foreach ($data['branches'] as $branch): ?>
                        <option value="<?= e($branch['id_sucursal']) ?>"><?= e($branch['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>Fecha preferida<input type="date" name="fecha_preferida"></label>
                <label>
                    Turno
                    <select name="turno">
                        <option>Indiferente</option>
                        <option>Mañana</option>
                        <option>Tarde</option>
                    </select>
                </label>
            </div>
            <button class="button button-primary" type="submit">Añadir a lista de espera</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Solicitudes recientes</h2>
                <p><?= count($data['waitlist']) ?> solicitud(es) en la lista.</p>
            </div>
        </div>
        <?php if (!$data['waitlist']): ?>
            <div class="empty-inline">La lista de espera está vacía.</div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Servicio</th>
                            <th>Preferencia</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['waitlist'] as $entry): ?>
                            <tr>
                                <td><?= e($entry['cliente']) ?></td>
                                <td><?= e($entry['servicio']) ?></td>
                                <td>
                                    <?= e($entry['fecha_preferida'] ?: 'Flexible') ?>
                                    · <?= e($entry['turno_preferido']) ?>
                                </td>
                                <td>
                                    <span class="status status-<?= e(status_class($entry['estado'])) ?>">
                                        <?= e($entry['estado']) ?>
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
