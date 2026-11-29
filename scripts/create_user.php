<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/Database.php';
$roleName = strtolower($argv[1] ?? '');
$roles = ['admin' => 'Administrador', 'empleado' => 'Empleado'];
if (!isset($roles[$roleName])) {
    fwrite(STDERR, "Uso: php scripts/create_user.php admin|empleado\n");
    exit(1);
}

$name = trim((string) readline('Nombre completo: '));
$email = trim((string) readline('Correo electrónico: '));
if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    fwrite(STDERR, "El nombre o correo no es válido.\n");
    exit(1);
}

$password = rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '=');
try {
    $db = Database::connection();
    $role = $db->prepare('SELECT id_rol FROM roles WHERE nombre_rol=:name LIMIT 1');
    $role->execute(['name' => $roles[$roleName]]);
    $roleId = $role->fetchColumn();
    if (!$roleId) {
        throw new RuntimeException('No se encontró el rol. Importa primero sql/schema.sql.');
    }
    $insert = $db->prepare(
        'INSERT INTO usuarios (nombre,email,password,id_rol) VALUES (:name,:email,:password,:role)'
    );
    $insert->execute([
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $roleId,
    ]);
    fwrite(STDOUT, "Cuenta creada para {$email}.\nContraseña temporal (guárdala ahora): {$password}\n");
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        fwrite(STDERR, "Ya existe una cuenta con ese correo electrónico.\n");
        exit(1);
    }
    throw $exception;
}
