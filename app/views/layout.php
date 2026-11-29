<?php
$pageTitle = $title ?? $config['app_name'] ?? 'CitaNova';
$user = current_user();
$success = flash('success');
$errorMessage = flash('error');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10243a">
    <title><?= e($pageTitle) ?> · <?= e($config['app_name'] ?? 'CitaNova') ?></title>
    <link
        rel="stylesheet"
        href="assets/css/styles.css?v=<?= filemtime(__DIR__ . '/../../public/assets/css/styles.css') ?>"
    >
</head>
<body class="<?= !empty($guest) ? 'guest-body' : '' ?>">
<?php if (empty($guest)): ?>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="<?= e(url('dashboard')) ?>">
                <img class="brand-logo" src="assets/images/citanova-logo.png" alt="">
                <span>
                    <strong>CitaNova</strong>
                    <small>GESTIÓN PROFESIONAL</small>
                </span>
            </a>
            <div class="nav-caption">MENÚ PRINCIPAL</div>
            <nav class="main-nav">
                <a href="<?= e(url($user && $user['role'] === 'Empleado' ? 'appointments' : 'dashboard')) ?>">
                    <span class="nav-icon">⌂</span>
                    <?= $user && $user['role'] === 'Empleado' ? 'Mi agenda' : 'Panel general' ?>
                </a>
                <?php if (!$user || $user['role'] !== 'Empleado'): ?>
                    <a href="<?= e(url('appointments')) ?>">
                        <span class="nav-icon">▦</span>
                        <?= $user && $user['role'] === 'Administrador' ? 'Citas' : 'Reservar cita' ?>
                    </a>
                <?php endif; ?>
                <?php if ($user && $user['role'] === 'Administrador'): ?>
                    <a href="<?= e(url('services')) ?>">
                        <span class="nav-icon">◇</span> Servicios
                    </a>
                    <a href="<?= e(url('specialties')) ?>">
                        <span class="nav-icon">✳</span> Especialidades
                    </a>
                    <a href="<?= e(url('employees')) ?>">
                        <span class="nav-icon">♙</span> Equipo y horarios
                    </a>
                    <a href="<?= e(url('operations')) ?>">
                        <span class="nav-icon">⚙</span> Operación ampliada
                    </a>
                    <a href="<?= e(url('users')) ?>">
                        <span class="nav-icon">♧</span> Usuarios
                    </a>
                <?php endif; ?>
                <?php if (!$user || $user['role'] !== 'Empleado'): ?>
                    <a href="<?= e(url('payments')) ?>">
                        <span class="nav-icon">◈</span> Pagos
                    </a>
                    <a href="<?= e(url('reviews')) ?>">
                        <span class="nav-icon">☆</span> Reseñas
                    </a>
                <?php endif; ?>
            </nav>
            <div class="sidebar-bottom">
                <div class="secure-note">
                    <span class="secure-dot"></span>
                    <span>
                        Espacio de trabajo seguro
                        <small>Conexión protegida</small>
                    </span>
                </div>
                <form method="post" action="<?= e(url('logout')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="logout-link" type="submit">
                        <span class="nav-icon">↗</span> Cerrar sesión
                    </button>
                </form>
            </div>
        </aside>
        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumb">CitaNova <span>/</span> <?= e($pageTitle) ?></div>
                <div class="profile-chip">
                    <span class="avatar"><?= e(mb_strtoupper(mb_substr($user['name'] ?? 'U', 0, 1))) ?></span>
                    <span class="profile-copy">
                        <strong><?= e($user['name'] ?? '') ?></strong>
                        <small><?= e($user['role'] ?? '') ?></small>
                    </span>
                </div>
            </header>
            <section class="page-content">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($errorMessage): ?>
                    <div class="alert alert-error"><?= e($errorMessage) ?></div>
                <?php endif; ?>
                <?php require __DIR__ . '/' . $view . '.php'; ?>
            </section>
            <footer class="footer">
                © <?= date('Y') ?> CitaNova
                <span>Plataforma de gestión de citas</span>
            </footer>
        </main>
    </div>
<?php else: ?>
    <main class="auth-layout">
        <section class="auth-brand-panel">
            <a class="brand brand-light" href="<?= e(url('login')) ?>">
                <img class="brand-logo" src="assets/images/citanova-logo.png" alt="">
                <span>
                    <strong>CitaNova</strong>
                    <small>GESTIÓN PROFESIONAL</small>
                </span>
            </a>
            <div class="auth-hero">
                <span class="eyebrow">UNA MEJOR EXPERIENCIA, EN CADA CITA</span>
                <h1>Tu tiempo merece una gestión extraordinaria.</h1>
                <p>
                    Organiza tus servicios, equipo y reservas en un espacio diseñado para ofrecer
                    tranquilidad y profesionalismo.
                </p>
            </div>
            <div class="auth-decoration decoration-one"></div>
            <div class="auth-decoration decoration-two"></div>
            <div class="auth-panel-footer">
                CitaNova <span>·</span> Gestión profesional
            </div>
        </section>
        <section class="auth-form-panel">
            <div class="auth-mobile-brand">
                <img class="brand-logo" src="assets/images/citanova-logo.png" alt="">
                <strong>CitaNova</strong>
            </div>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($errorMessage): ?>
                <div class="alert alert-error"><?= e($errorMessage) ?></div>
            <?php endif; ?>
            <?php require __DIR__ . '/' . $view . '.php'; ?>
            <p class="auth-legal">Al continuar, aceptas nuestras políticas de servicio y privacidad.</p>
        </section>
    </main>
<?php endif; ?>
</body>
</html>
