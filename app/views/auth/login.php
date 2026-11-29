<div class="auth-form-wrap">
    <span class="eyebrow eyebrow-blue">BIENVENIDO DE NUEVO</span>
    <h2>Inicia sesión</h2>
    <p class="form-intro">Accede a tu espacio de trabajo y continúa donde lo dejaste.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>
            Correo electrónico
            <input
                type="email"
                name="email"
                required
                maxlength="100"
                autocomplete="email"
                placeholder="nombre@empresa.com"
            >
        </label>
        <label>
            Contraseña
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Ingresa tu contraseña"
            >
        </label>
        <button class="button button-primary button-full" type="submit">
            Iniciar sesión <span>→</span>
        </button>
    </form>

    <p class="auth-switch">
        ¿Aún no tienes una cuenta?
        <a href="<?= e(url('register')) ?>">Crear cuenta</a>
    </p>
</div>
