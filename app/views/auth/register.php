<div class="auth-form-wrap">
    <span class="eyebrow eyebrow-blue">COMIENZA HOY</span>
    <h2>Crea tu cuenta</h2>
    <p class="form-intro">Regístrate para reservar y administrar tus citas.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>
            Nombre completo
            <input
                type="text"
                name="nombre"
                required
                maxlength="100"
                autocomplete="name"
                placeholder="Tu nombre"
            >
        </label>
        <label>
            Correo electrónico
            <input
                type="email"
                name="email"
                required
                maxlength="100"
                autocomplete="email"
                placeholder="nombre@correo.com"
            >
        </label>
        <label>
            Contraseña
            <input
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
            >
        </label>
        <button class="button button-primary button-full" type="submit">
            Crear cuenta <span>→</span>
        </button>
    </form>

    <p class="auth-switch">
        ¿Ya tienes una cuenta?
        <a href="<?= e(url('login')) ?>">Iniciar sesión</a>
    </p>
</div>
