<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">ADMINISTRACIÓN</span>
        <h1>Usuarios</h1>
        <p>Crea cuentas y consulta quién las registró.</p>
    </div>
</div>

<div class="content-grid content-grid-form">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Nueva cuenta</h2>
                <p>Solo los administradores pueden crear cuentas desde aquí.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">
            <label>
                Nombre completo
                <input name="nombre" maxlength="100" autocomplete="name" required>
            </label>
            <label>
                Correo electrónico
                <input type="email" name="email" maxlength="100" autocomplete="email" required>
            </label>
            <label>
                Tipo de cuenta
                <select name="rol" required>
                    <option value="Cliente">Cliente</option>
                    <option value="Empleado">Empleado</option>
                    <option value="Administrador">Administrador</option>
                </select>
            </label>
            <label>
                Contraseña (10 a 72 caracteres)
                <input
                    type="password"
                    name="password"
                    minlength="10"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                >
            </label>
            <label>
                Confirmar contraseña
                <input
                    type="password"
                    name="confirmar_password"
                    minlength="10"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                >
            </label>
            <div class="notice-box">
                La contraseña se guarda como hash seguro; no se muestra ni se almacena en texto legible.
                Para que un empleado pueda atender citas, después crea su perfil en
                <strong>Equipo y horarios</strong>.
            </div>
            <button class="button button-primary" type="submit">Crear cuenta</button>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Cuentas registradas</h2>
                <p><?= count($managedUsers) ?> cuenta(s), incluyendo quién las creó.</p>
            </div>
        </div>
        <?php if (!$managedUsers): ?>
            <div class="empty-inline">Todavía no hay cuentas registradas.</div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Creada por</th>
                            <th>Fecha de creación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($managedUsers as $managedUser): ?>
                            <tr>
                                <td><strong><?= e($managedUser['nombre']) ?></strong></td>
                                <td><?= e($managedUser['email']) ?></td>
                                <td><span class="tag"><?= e($managedUser['nombre_rol']) ?></span></td>
                                <td>
                                    <?= e($managedUser['creado_por'] ?: 'Cuenta previa al registro de creadores') ?>
                                </td>
                                <td>
                                    <?= e(date('d/m/Y H:i', strtotime($managedUser['fecha_creacion']))) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
