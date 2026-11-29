<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $route, array $parameters = []): string
{
    $path = ltrim($route, '/');
    return $path . ($parameters ? '?' . http_build_query($parameters) : '');
}

function redirect(string $route, array $parameters = []): never
{
    header('Location: ' . url($route, $parameters));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('La sesión del formulario expiró. Regresa e inténtalo de nuevo.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function render(string $view, array $variables = []): void
{
    $config = $GLOBALS['app_config'] ?? require __DIR__ . '/config.php';
    extract($variables, EXTR_SKIP);
    require __DIR__ . '/../app/views/layout.php';
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash('error', 'Inicia sesión para continuar.');
        redirect('login');
    }

    return $user;
}

function require_role(array $roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        render('errors/403', ['title' => 'Acceso restringido']);
        exit;
    }

    return $user;
}

function format_money(string|float|int|null $amount): string
{
    return 'S/ ' . number_format((float) $amount, 2);
}

function status_class(string $status): string
{
    return match (mb_strtolower($status, 'UTF-8')) {
        'confirmada', 'confirmado', 'completada', 'completado', 'pagado' => 'success',
        'pendiente', 'en espera' => 'warning',
        'cancelada', 'cancelado', 'rechazado' => 'danger',
        default => 'neutral',
    };
}
