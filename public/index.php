<?php
declare(strict_types=1);

require __DIR__ . '/../config/env.php';
loadEnv(__DIR__ . '/../.env');

// Harden the session cookie before starting the session.
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
session_start();
$config = require __DIR__ . '/../config/config.php';
$GLOBALS['app_config'] = $config;
date_default_timezone_set($config['timezone']);
require __DIR__ . '/../config/helpers.php';
require __DIR__ . '/../config/Database.php';

require __DIR__ . '/../config/Autoloader.php';
registerAutoloader(__DIR__ . '/..');

$logDirectory = __DIR__ . '/../storage/logs';
if (!is_dir($logDirectory)) {
    mkdir($logDirectory, 0750, true);
}
ini_set('error_log', $logDirectory . '/app.log');

try {
    $db = Database::connection();
    require __DIR__ . '/../routes/web.php';
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    render('errors/500', ['title' => 'Error del sistema']);
}
