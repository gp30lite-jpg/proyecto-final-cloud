<?php
declare(strict_types=1);

final class AppointmentController
{
    public function __construct(private PDO $db) {}

    public function index(): void
    {
        $user = require_login();
        $isAdmin = $user['role'] === 'Administrador';
        $isEmployee = $user['role'] === 'Empleado';
        $model = new Appointment($this->db);
        $operations = new Operations($this->db);
        $statuses = $operations->appointmentStates();
        $employeeId = $isEmployee ? (new Employee($this->db))->idForUser($user['id']) : null;
        if ($isEmployee && $employeeId === null) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                verify_csrf();
                flash('error', 'Tu cuenta todavía no tiene un perfil de empleado.');
                redirect('appointments');
            }
            render('appointments/employee', [
                'title' => 'Mi agenda',
                'appointments' => [],
                'statuses' => $statuses,
                'employeeMissing' => true,
            ]);
            return;
        }
        $branches = $isEmployee
            ? $operations->branchesForEmployee($employeeId)
            : $operations->branches();
        $requestedBranch = is_string($_GET['sucursal'] ?? null)
            ? filter_var($_GET['sucursal'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        $branchIds = array_map(static fn (array $branch): int => (int) $branch['id_sucursal'], $branches);
        $selectedBranch = $requestedBranch && in_array($requestedBranch, $branchIds, true)
            ? $requestedBranch : ($branchIds[0] ?? 0);
        $filters = $this->readFilters($statuses);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $action = $_POST['action'] ?? '';
            if (!is_string($action)) {
                flash('error', 'La acción solicitada no es válida.');
                redirect('appointments');
            }
            if (($isAdmin || $isEmployee) && $action === 'status') {
                $returnFilters = [
                    'fecha_desde' => $filters['values']['desde'],
                    'fecha_hasta' => $filters['values']['hasta'],
                    'empleado' => $filters['values']['empleado'],
                    'sucursal_filtro' => $filters['values']['sucursal'],
                    'estado' => $filters['values']['estado'],
                    'orden' => $filters['values']['orden'],
                ];
                $returnFilters = array_filter(
                    $returnFilters,
                    static fn (string|int $value): bool => $value !== '' && $value !== 0
                );
                try {
                    $status = $this->postString('estado');
                    if (!in_array($status, $statuses, true)) {
                        throw new DomainException('El estado seleccionado no es válido.');
                    }
                    $model->updateStatus(
                        $this->postInt('id'),
                        $status,
                        $user['id'],
                        $isEmployee ? $employeeId : null
                    );
                    flash('success', 'El estado de la cita se actualizó.');
                } catch (DomainException $exception) {
                    flash('error', $exception->getMessage());
                }
                redirect('appointments', $isAdmin ? $returnFilters : []);
            }
            if (!in_array($action, ['', 'create'], true)) {
                flash('error', 'La acción solicitada no es válida.');
                redirect('appointments');
            }
            try {
                $date = $this->postString('fecha');
                $time = $this->postString('hora');
                if ($isAdmin || $isEmployee) {
                    $customer = $this->customerDetails();
                } else {
                    $customer = [
                        'cliente_nombre' => $user['name'],
                        'cliente_apellidos' => '',
                        'cliente_telefono' => '',
                        'cliente_dni' => '',
                    ];
                }
                $data = array_merge([
                    'cliente' => $isAdmin
                        ? $this->postOptionalInt('cliente')
                        : ($isEmployee ? null : $user['id']),
                    'empleado' => $isEmployee ? $employeeId : $this->postInt('empleado'),
                    'servicio' => $this->postInt('servicio'),
                    'sucursal' => $this->postInt('sucursal'),
                    'recurso' => $this->postOptionalInt('recurso'),
                    'descuento' => $this->postString('descuento'),
                    'fecha' => $date,
                    'hora' => $time,
                ], $customer);
                $dateObject = DateTime::createFromFormat('!Y-m-d', $date);
                $timeObject = DateTime::createFromFormat('!H:i', $time);
                if (!$data['empleado'] || !$data['servicio'] || !$data['sucursal']
                    || ($data['recurso'] !== null && !$data['recurso']) || !$dateObject
                    || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d')
                    || !$timeObject || $timeObject->format('H:i') !== $time
                    || new DateTimeImmutable($date . ' ' . $time) <= new DateTimeImmutable()) {
                    throw new DomainException('Selecciona un empleado, servicio, fecha futura y hora válida.');
                }
                $model->create($data);
                flash('success', $isAdmin || $isEmployee
                    ? 'La cita quedó registrada como pendiente.'
                    : 'Tu solicitud de cita quedó registrada como pendiente.');
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
            }
            redirect('appointments');
        }

        if ($isEmployee) {
            render('appointments/employee', [
                'title' => 'Mi agenda',
                'appointments' => $model->all(null, [], $employeeId),
                'statuses' => $statuses,
                'employeeMissing' => false,
                'employeeId' => $employeeId,
                'branches' => $branches,
                'selectedBranch' => $selectedBranch,
                'services' => $selectedBranch
                    ? $operations->servicesForEmployeeAtBranch($employeeId, $selectedBranch)
                    : [],
                'resources' => $selectedBranch ? $operations->resources($selectedBranch) : [],
                'discounts' => $operations->activeDiscounts(),
            ]);
            return;
        }

        $perPage = 10;
        $pageValue = filter_var($_GET['pagina'] ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $page = $pageValue === false ? 1 : $pageValue;
        $total = $model->countAll($isAdmin ? null : $user['id'], $filters['values']);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $pages);
        render('appointments/index', [
            'title' => $isAdmin ? 'Gestión de citas' : 'Reservar una cita',
            'isAdmin' => $isAdmin,
            'appointments' => $model->all($isAdmin ? null : $user['id'], $filters['values'], null, $page, $perPage),
            'filters' => $filters['values'],
            'filterError' => $filters['error'],
            'pagination' => [
                'page' => $page,
                'pages' => $pages,
                'total' => $total,
                'perPage' => $perPage,
            ],
            'employeeOptions' => (new Employee($this->db))->options(),
            'branchOptions' => $branches,
            'clients' => $isAdmin ? (new User($this->db))->clients() : [],
            'branches' => $branches,
            'selectedBranch' => $selectedBranch,
            'services' => $selectedBranch ? $operations->servicesForBranch($selectedBranch) : [],
            'employees' => $selectedBranch ? $operations->employeesAtBranch($selectedBranch) : [],
            'resources' => $selectedBranch ? $operations->resources($selectedBranch) : [],
            'discounts' => $operations->activeDiscounts(),
            'statuses' => $statuses,
        ]);
    }

    private function customerDetails(): array
    {
        $name = trim($this->postString('nombre_cliente'));
        $surnames = trim($this->postString('apellidos_cliente'));
        $phone = trim($this->postString('telefono_cliente'));
        $dni = trim($this->postString('dni_cliente'));
        $phoneDigits = preg_replace('/\D/', '', $phone);

        if ($name === '' || mb_strlen($name) > 100 || $surnames === '' || mb_strlen($surnames) > 100
            || !preg_match('/^\+?[0-9\s().-]{7,20}$/', $phone)
            || strlen((string) $phoneDigits) < 7 || strlen((string) $phoneDigits) > 15
            || !preg_match('/^\d{8}$/', $dni)) {
            throw new DomainException(
                'Completa nombre, apellidos, un teléfono válido y un DNI de 8 dígitos.'
            );
        }

        return [
            'cliente_nombre' => $name,
            'cliente_apellidos' => $surnames,
            'cliente_telefono' => $phone,
            'cliente_dni' => $dni,
        ];
    }

    private function readFilters(array $statuses): array
    {
        $filters = [
            'desde' => '',
            'hasta' => '',
            'empleado' => 0,
            'sucursal' => 0,
            'estado' => '',
            'orden' => 'fecha_desc',
        ];
        $errors = [];
        $dateFields = ['desde' => 'fecha_desde', 'hasta' => 'fecha_hasta'];

        foreach ($dateFields as $key => $input) {
            $value = $_GET[$input] ?? '';
            if ($value === '') {
                continue;
            }
            if (!is_string($value)) {
                $errors[] = 'Un filtro de fecha no tiene un formato válido y se ignoró.';
                continue;
            }
            $date = DateTime::createFromFormat('!Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) {
                $errors[] = 'Una de las fechas no tiene un formato válido y se ignoró.';
                continue;
            }
            $filters[$key] = $value;
        }

        if ($filters['desde'] !== '' && $filters['hasta'] !== ''
            && $filters['desde'] > $filters['hasta']) {
            $filters['hasta'] = '';
            $errors[] = 'La fecha final debe ser igual o posterior a la fecha inicial.';
        }

        $employee = $_GET['empleado'] ?? '';
        if ($employee !== '' && !is_string($employee)) {
            $errors[] = 'El filtro de empleado no es válido y se ignoró.';
        } elseif (is_string($employee) && $employee !== '') {
            $employeeId = filter_var($employee, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($employeeId === false) {
                $errors[] = 'El filtro de empleado no es válido y se ignoró.';
            } else {
                $filters['empleado'] = $employeeId;
            }

        }

        $branch = $_GET['sucursal_filtro'] ?? '';
        if ($branch !== '' && !is_string($branch)) {
            $errors[] = 'El filtro de sucursal no es válido y se ignoró.';
        } elseif (is_string($branch) && $branch !== '') {
            $branchId = filter_var($branch, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($branchId === false) {
                $errors[] = 'El filtro de sucursal no es válido y se ignoró.';
            } else {
                $filters['sucursal'] = $branchId;
            }
        }

        $status = $_GET['estado'] ?? '';
        if ($status !== '' && !is_string($status)) {
            $errors[] = 'El filtro de estado no es válido y se ignoró.';
        } elseif (is_string($status) && $status !== '') {
            if (in_array($status, $statuses, true)) {
                $filters['estado'] = $status;
            } else {
                $errors[] = 'El filtro de estado no es válido y se ignoró.';
            }
        }

        $order = $_GET['orden'] ?? '';
        $allowedOrders = ['fecha_desc', 'fecha_asc', 'empleado', 'estado'];
        if (is_string($order) && in_array($order, $allowedOrders, true)) {
            $filters['orden'] = $order;
        } elseif ($order !== '' && !is_string($order)) {
            $errors[] = 'El orden solicitado no es válido y se usó el orden predeterminado.';
        } elseif (is_string($order) && $order !== '') {
            $errors[] = 'El orden solicitado no es válido y se usó el orden predeterminado.';
        }

        return ['values' => $filters, 'error' => $errors ? implode(' ', $errors) : null];
    }

    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';
        if (!is_string($value)) {
            throw new DomainException('Uno o más campos tienen un formato no válido.');
        }
        return $value;
    }

    private function postInt(string $key): int
    {
        $value = filter_var($this->postString($key), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($value === false) {
            throw new DomainException('Selecciona una opción válida en los campos numéricos.');
        }
        return $value;
    }

    private function postOptionalInt(string $key): ?int
    {
        $value = $this->postString($key);
        return $value === '' ? null : $this->postInt($key);
    }
}
