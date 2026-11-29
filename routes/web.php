<?php
declare(strict_types=1);

require __DIR__ . '/Router.php';

$route = $_GET['route'] ?? (current_user() ? 'dashboard' : 'login');
$router = new Router();

$router->get('login', static fn (): mixed => (new AuthController($db))->login());
$router->post('login', static fn (): mixed => (new AuthController($db))->login());
$router->get('register', static fn (): mixed => (new AuthController($db))->register());
$router->post('register', static fn (): mixed => (new AuthController($db))->register());
$router->post('logout', static fn (): mixed => (new AuthController($db))->logout());
$router->get('dashboard', static fn (): mixed => (new DashboardController($db))->index());
$router->get('services', static fn (): mixed => (new ManagementController($db))->catalog('services'));
$router->post('services', static fn (): mixed => (new ManagementController($db))->catalog('services'));
$router->get('specialties', static fn (): mixed => (new ManagementController($db))->catalog('specialties'));
$router->post('specialties', static fn (): mixed => (new ManagementController($db))->catalog('specialties'));
$router->get('employees', static fn (): mixed => (new ManagementController($db))->employees());
$router->post('employees', static fn (): mixed => (new ManagementController($db))->employees());
$router->get('schedules', static fn (): mixed => (new ManagementController($db))->employees());
$router->post('schedules', static fn (): mixed => (new ManagementController($db))->employees());
$router->get('operations', static fn (): mixed => (new ManagementController($db))->operations());
$router->post('operations', static fn (): mixed => (new ManagementController($db))->operations());
$router->get('users', static fn (): mixed => (new ManagementController($db))->users());
$router->post('users', static fn (): mixed => (new ManagementController($db))->users());
$router->post('schedule-save', static fn (): mixed => (new ManagementController($db))->schedules());
$router->get('appointments', static fn (): mixed => (new AppointmentController($db))->index());
$router->post('appointments', static fn (): mixed => (new AppointmentController($db))->index());
$router->get('payments', static fn (): mixed => (new FinanceController($db))->payments());
$router->post('payments', static fn (): mixed => (new FinanceController($db))->payments());
$router->get('reviews', static fn (): mixed => (new FinanceController($db))->reviews());
$router->post('reviews', static fn (): mixed => (new FinanceController($db))->reviews());

$router->dispatch($route);
