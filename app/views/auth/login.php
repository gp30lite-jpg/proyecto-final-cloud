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
            <span class="password-field">
                <input
                    id="login-password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Ingresa tu contraseña"
                >
                <button
                    class="password-toggle"
                    type="button"
                    data-password-toggle
                    aria-controls="login-password"
                    aria-label="Mostrar contraseña"
                    aria-pressed="false"
                >
                    <svg class="password-toggle-icon password-toggle-icon-show" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                    <svg class="password-toggle-icon password-toggle-icon-hide" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="m3 3 18 18"></path>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.9"></path>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4-.8"></path>
                    </svg>
                </button>
            </span>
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
<script src="assets/js/password-toggle.js" defer></script>
