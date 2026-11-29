<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private PDO $db) {}

    public function login(): void
    {
        if (current_user()) {
            redirect('dashboard');
        }
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $user = (new User($this->db))->authenticate(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                redirect('dashboard');
            }
            $error = 'El correo o la contraseña no son correctos.';
        }
        render('auth/login', ['title' => 'Iniciar sesión', 'error' => $error, 'guest' => true]);
    }

    public function register(): void
    {
        if (current_user()) {
            redirect('dashboard');
        }
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $name = trim($_POST['nombre'] ?? '');
            $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            if ($name === '' || mb_strlen($name) > 100 || !$email || strlen($password) < 8) {
                $error = 'Revisa tus datos. La contraseña debe tener al menos 8 caracteres.';
            } else {
                try {
                    $id = (new User($this->db))->register($name, $email, $password);
                    session_regenerate_id(true);
                    $_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email, 'role' => 'Cliente'];
                    redirect('dashboard');
                } catch (PDOException $exception) {
                    if ($exception->getCode() === '23000') {
                        $error = 'Ya existe una cuenta con ese correo electrónico.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }
        render('auth/register', ['title' => 'Crear cuenta', 'error' => $error, 'guest' => true]);
    }

    public function logout(): void
    {
        require_login();
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $params['path'],
                    'domain' => $params['domain'],
                    'secure' => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => 'Lax',
                ]
            );
        }
        session_destroy();
        redirect('login');
    }
}
