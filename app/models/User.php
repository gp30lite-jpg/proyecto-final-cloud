<?php
declare(strict_types=1);

final class User
{
    public function __construct(private PDO $db) {}

    public function authenticate(string $email, string $password): ?array
    {
        $query = $this->db->prepare(
            'SELECT u.id_usuario, u.nombre, u.email, u.password, r.nombre_rol
             FROM usuarios u JOIN roles r ON r.id_rol = u.id_rol WHERE u.email = :email'
        );
        $query->execute(['email' => $email]);
        $user = $query->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return null;
        }

        return [
            'id' => (int) $user['id_usuario'],
            'name' => $user['nombre'],
            'email' => $user['email'],
            'role' => $user['nombre_rol'],
        ];
    }

    public function register(string $name, string $email, string $password): int
    {
        $role = $this->db->prepare("SELECT id_rol FROM roles WHERE nombre_rol = 'Cliente' LIMIT 1");
        $role->execute();
        $roleId = $role->fetchColumn();
        if (!$roleId) {
            throw new RuntimeException('No existe el rol Cliente. Ejecuta el script de instalación SQL.');
        }

        $query = $this->db->prepare(
            'INSERT INTO usuarios (nombre, email, password, id_rol)
             VALUES (:name, :email, :password, :role)'
        );
        $query->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $roleId,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function clients(): array
    {
        return $this->db->query(
            "SELECT u.id_usuario, u.nombre, u.email FROM usuarios u
             JOIN roles r ON r.id_rol = u.id_rol WHERE r.nombre_rol = 'Cliente' ORDER BY u.nombre"
        )->fetchAll();
    }

    public function managedUsers(): array
    {
        return $this->db->query(
            'SELECT u.id_usuario,u.nombre,u.email,u.fecha_creacion,r.nombre_rol,
                    creador.nombre AS creado_por
             FROM usuarios u
             JOIN roles r ON r.id_rol=u.id_rol
             LEFT JOIN usuarios creador ON creador.id_usuario=u.creado_por
             ORDER BY u.fecha_creacion DESC,u.id_usuario DESC'
        )->fetchAll();
    }

    public function createManagedUser(string $name, string $email, string $password, string $roleName, int $creatorId): void
    {
        $role = $this->db->prepare('SELECT id_rol FROM roles WHERE nombre_rol=:name LIMIT 1');
        $role->execute(['name' => $roleName]);
        $roleId = $role->fetchColumn();
        if (!$roleId) {
            throw new DomainException('El tipo de cuenta seleccionado no es válido.');
        }

        $query = $this->db->prepare(
            'INSERT INTO usuarios (nombre,email,password,id_rol,creado_por)
             VALUES (:name,:email,:password,:role,:creator)'
        );
        $query->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $roleId,
            'creator' => $creatorId,
        ]);
    }
}
