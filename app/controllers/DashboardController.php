<?php
declare(strict_types=1);

final class DashboardController
{
    public function __construct(private PDO $db) {}

    public function index(): void
    {
        $user = require_login();
        $isAdmin = $user['role'] === 'Administrador';
        $appointments = new Appointment($this->db);

        if ($isAdmin) {
            render('dashboard/index', [
                'title' => 'Panel de control',
                'metrics' => $appointments->dashboard(),
                'recent' => $appointments->recent(),
                'user' => $user,
            ]);
            return;
        }

        if ($user['role'] === 'Empleado') {
            redirect('appointments');
        }

        $mine = $appointments->all($user['id']);
        render('dashboard/client', ['title' => 'Mis citas', 'appointments' => $mine, 'user' => $user]);
    }
}
