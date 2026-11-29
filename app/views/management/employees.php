<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">ADMINISTRACIÓN</span>
        <h1>Equipo y horarios</h1>
        <p>Organiza a tus profesionales y define cuándo pueden recibir citas.</p>
    </div>
</div>

<div class="content-grid">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2><?= $editing ? 'Editar perfil' : 'Agregar profesional' ?></h2>
                <p>Solo aparecen cuentas registradas con el rol Empleado.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= e($editing['id_empleado']) ?>">
            <?php endif; ?>
            <label>
                Cuenta de empleado
                <select name="usuario" required>
                    <option value="">Selecciona una persona</option>
                    <?php foreach ($staff as $person): ?>
                        <option
                            value="<?= e($person['id_usuario']) ?>"
                            <?= (int) ($editing['id_usuario'] ?? 0) === (int) $person['id_usuario']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($person['nombre']) ?> · <?= e($person['email']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Especialidad
                <select name="especialidad" required>
                    <option value="">Selecciona una especialidad</option>
                    <?php foreach ($specialties as $specialty): ?>
                        <option
                            value="<?= e($specialty['id_especialidad']) ?>"
                            <?= (int) ($editing['id_especialidad'] ?? 0) === (int) $specialty['id_especialidad']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($specialty['nombre_especialidad']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Teléfono
                <input
                    name="telefono"
                    required
                    maxlength="20"
                    value="<?= e($editing['telefono'] ?? '') ?>"
                    placeholder="+52 55 0000 0000"
                >
            </label>
            <div class="form-actions">
                <button class="button button-primary" type="submit">
                    <?= $editing ? 'Guardar cambios' : 'Agregar profesional' ?>
                </button>
                <?php if ($editing): ?>
                    <a class="button button-secondary" href="<?= e(url('employees')) ?>">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2><?= !empty($scheduleEditing) ? 'Editar horario' : 'Nuevo horario' ?></h2>
                <p>El horario define los intervalos disponibles para reservar.</p>
            </div>
        </div>
        <form method="post" action="<?= e(url('schedule-save')) ?>" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if (!empty($scheduleEditing)): ?>
                <input type="hidden" name="id" value="<?= e($scheduleEditing['id_horario']) ?>">
            <?php endif; ?>
            <label>
                Profesional
                <select name="empleado" required>
                    <option value="">Selecciona un profesional</option>
                    <?php foreach ($employees as $employee): ?>
                        <option
                            value="<?= e($employee['id_empleado']) ?>"
                            <?= (int) ($scheduleEditing['id_empleado'] ?? 0) === (int) $employee['id_empleado']
                                ? 'selected'
                                : '' ?>
                        >
                            <?= e($employee['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Día de la semana
                <select name="dia" required>
                    <option value="">Selecciona un día</option>
                    <?php foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $day): ?>
                        <option <?= ($scheduleEditing['dia_semana'] ?? '') === $day ? 'selected' : '' ?>>
                            <?= e($day) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="form-row">
                <label>
                    Hora de inicio
                    <input
                        type="time"
                        name="inicio"
                        required
                        value="<?= e(isset($scheduleEditing['hora_inicio'])
                            ? substr($scheduleEditing['hora_inicio'], 0, 5)
                            : '') ?>"
                    >
                </label>
                <label>
                    Hora de término
                    <input
                        type="time"
                        name="fin"
                        required
                        value="<?= e(isset($scheduleEditing['hora_fin'])
                            ? substr($scheduleEditing['hora_fin'], 0, 5)
                            : '') ?>"
                    >
                </label>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">
                    <?= !empty($scheduleEditing) ? 'Guardar horario' : 'Agregar horario' ?>
                </button>
                <?php if (!empty($scheduleEditing)): ?>
                    <a class="button button-secondary" href="<?= e(url('employees')) ?>">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>
</div>

<section class="panel table-panel section-gap">
    <div class="panel-heading">
        <div>
            <h2>Profesionales</h2>
            <p><?= count($employees) ?> perfil(es) en el equipo.</p>
        </div>
    </div>
    <?php if (!$employees): ?>
        <div class="empty-inline">Todavía no hay profesionales registrados.</div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Profesional</th>
                        <th>Especialidad</th>
                        <th>Servicios</th>
                        <th>Teléfono</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td>
                                <strong><?= e($employee['nombre']) ?></strong>
                                <small class="cell-subtitle"><?= e($employee['email']) ?></small>
                            </td>
                            <td><?= e($employee['nombre_especialidad']) ?></td>
                            <td><?= e($employee['servicios'] ?: 'Sin servicios asignados') ?></td>
                            <td><?= e($employee['telefono']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a class="action-link" href="<?= e(url('employees', ['edit' => $employee['id_empleado']])) ?>">
                                        Editar
                                    </a>
                                    <form method="post" onsubmit="return confirm('¿Eliminar este perfil?')">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= e($employee['id_empleado']) ?>">
                                        <button class="action-link action-danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="panel table-panel section-gap">
    <div class="panel-heading">
        <div>
            <h2>Horarios de atención</h2>
            <p>Jornadas disponibles para cada profesional.</p>
        </div>
    </div>
    <?php if (!$schedules): ?>
        <div class="empty-inline">Agrega al menos un horario para habilitar las reservas.</div>
    <?php else: ?>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Profesional</th>
                        <th>Día</th>
                        <th>Desde</th>
                        <th>Hasta</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td><?= e($schedule['nombre']) ?></td>
                            <td><?= e($schedule['dia_semana']) ?></td>
                            <td><?= e(substr($schedule['hora_inicio'], 0, 5)) ?></td>
                            <td><?= e(substr($schedule['hora_fin'], 0, 5)) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a class="action-link" href="<?= e(url('employees', ['schedule' => $schedule['id_horario']])) ?>">
                                        Editar
                                    </a>
                                    <form
                                        method="post"
                                        action="<?= e(url('schedule-save')) ?>"
                                        onsubmit="return confirm('¿Eliminar este horario?')"
                                    >
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= e($schedule['id_horario']) ?>">
                                        <button class="action-link action-danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
