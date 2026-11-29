<?php
declare(strict_types=1);

final class ManagementController
{
    public function __construct(private PDO $db) {}

    public function users(): void
    {
        $admin = require_role(['Administrador']);
        $users = new User($this->db);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                if ($this->postString('action') !== 'create') {
                    throw new DomainException('La acción solicitada no es válida.');
                }

                $name = trim($this->postString('nombre'));
                $email = trim($this->postString('email'));
                $role = $this->postString('rol');
                $password = $this->postString('password');
                $confirmation = $this->postString('confirmar_password');

                if ($name === '' || mb_strlen($name) > 100
                    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100
                    || !in_array($role, ['Cliente', 'Empleado', 'Administrador'], true)
                    || strlen($password) < 10 || strlen($password) > 72
                    || !hash_equals($password, $confirmation)) {
                    throw new DomainException(
                        'Revisa los datos: usa un correo válido y una contraseña de 10 a 72 caracteres que coincida con su confirmación.'
                    );
                }

                $users->createManagedUser($name, $email, $password, $role, $admin['id']);
                flash('success', 'La cuenta se creó correctamente. La contraseña se guardó protegida.');
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    flash('error', 'Ya existe una cuenta con ese correo electrónico.');
                } else {
                    throw $exception;
                }
            }
            redirect('users');
        }

        render('management/users', [
            'title' => 'Usuarios',
            'managedUsers' => $users->managedUsers(),
        ]);
    }

    public function catalog(string $type): void
    {
        require_role(['Administrador']);
        $catalog = new Catalog($this->db);
        $service = $type === 'services';
        $entity = $service ? 'servicio' : 'especialidad';
        $rows = $service ? $catalog->services() : $catalog->specialties();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $action = $this->postString('action', 'save');
                if ($action === 'delete') {
                    $catalog->delete(
                        $service ? 'servicios' : 'especialidades',
                        $service ? 'id_servicio' : 'id_especialidad',
                        $this->postPositiveInt('id')
                    );
                } elseif (in_array($action, ['', 'save'], true)) {
                    $name = trim($this->postString('nombre'));
                    $description = trim($this->postString('descripcion'));
                    if ($name === '' || mb_strlen($name) > 100) {
                        throw new DomainException('Escribe un nombre válido de hasta 100 caracteres.');
                    }
                    if ($service) {
                        $price = filter_var($this->postString('precio'), FILTER_VALIDATE_FLOAT);
                        $duration = filter_var($this->postString('duracion'), FILTER_VALIDATE_INT);
                        $category = filter_var($this->postString('categoria'), FILTER_VALIDATE_INT);
                        if ($price === false || $price < 0 || $duration === false || $duration < 1) {
                            throw new DomainException('El precio y la duración deben ser valores válidos.');
                        }
                        if ($category === false || $category < 1) {
                            throw new DomainException('Selecciona una categoría de servicio.');
                        }
                        $catalog->saveService([
                            'nombre' => $name, 'descripcion' => $description,
                            'precio' => $price, 'duracion' => $duration, 'categoria' => $category,
                        ], $this->postOptionalPositiveInt('id'));
                    } else {
                        $catalog->saveSpecialty(
                            ['nombre' => $name, 'descripcion' => $description],
                            $this->postOptionalPositiveInt('id')
                        );
                    }
                } else {
                    throw new DomainException('La acción solicitada no es válida.');
                }
                flash('success', ucfirst($entity) . ' guardado correctamente.');
                redirect($type);
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
                redirect($type);
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    flash('error', 'No se puede eliminar este registro porque está relacionado con otros datos.');
                    redirect($type);
                }
                throw $exception;
            }
        }

        $editing = null;
        if (!empty($_GET['edit'])) {
            foreach ($rows as $row) {
                $rowId = (int) ($row[$service ? 'id_servicio' : 'id_especialidad']);
                if ($rowId === (int) $_GET['edit']) {
                    $editing = $row;
                    break;
                }
            }
        }
        render('management/catalog', [
            'title' => $service ? 'Servicios' : 'Especialidades',
            'type' => $type,
            'isService' => $service,
            'rows' => $rows,
            'editing' => $editing,
            'categories' => $service ? $catalog->serviceCategories() : [],
        ]);
    }

    public function employees(): void
    {
        require_role(['Administrador']);
        $employees = new Employee($this->db);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $action = $this->postString('action');
                if ($action === 'delete') {
                    $employees->delete($this->postPositiveInt('id'));
                    flash('success', 'El perfil del empleado se eliminó.');
                    redirect('employees');
                }
                if (!in_array($action, ['', 'save'], true)) {
                    throw new DomainException('La acción solicitada no es válida.');
                }
                $data = [
                    'usuario' => $this->postPositiveInt('usuario'),
                    'especialidad' => $this->postPositiveInt('especialidad'),
                    'telefono' => trim($this->postString('telefono')),
                ];
                if ($data['telefono'] === '' || mb_strlen($data['telefono']) > 20) {
                    throw new DomainException('Completa todos los campos con datos válidos.');
                }
                $employees->save($data, $this->postOptionalPositiveInt('id'));
                flash('success', 'El perfil del empleado se guardó correctamente.');
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    flash('error', (is_string($_POST['action'] ?? null) ? $_POST['action'] : '') === 'delete'
                        ? 'No se puede eliminar el perfil porque tiene citas asociadas.'
                        : 'Ese usuario ya tiene un perfil de empleado, o la selección no es válida.');
                } else {
                    throw $exception;
                }
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
            }
            redirect('employees');
        }
        $staff = $employees->availableAccounts();
        $allEmployees = $employees->all();
        $editing = null;
        if (!empty($_GET['edit'])) {
            foreach ($allEmployees as $employee) {
                if ((int) $employee['id_empleado'] === (int) $_GET['edit']) {
                    $editing = $employee;
                    $staff[] = [
                        'id_usuario' => $employee['id_usuario'],
                        'nombre' => $employee['nombre'],
                        'email' => $employee['email'],
                    ];
                    break;
                }
            }
        }
        $schedules = $employees->schedules();
        $scheduleEditing = null;
        if (!empty($_GET['schedule'])) {
            foreach ($schedules as $schedule) {
                if ((int) $schedule['id_horario'] === (int) $_GET['schedule']) {
                    $scheduleEditing = $schedule;
                    break;
                }
            }
        }
        render('management/employees', [
            'title' => 'Equipo y horarios',
            'employees' => $allEmployees,
            'staff' => $staff,
            'specialties' => (new Catalog($this->db))->specialties(),
            'schedules' => $schedules,
            'editing' => $editing,
            'scheduleEditing' => $scheduleEditing,
        ]);
    }

    public function schedules(): void
    {
        require_role(['Administrador']);
        $employees = new Employee($this->db);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('employees');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            try {
                $action = $this->postString('action');
                if ($action === 'delete') {
                    $employees->deleteSchedule($this->postPositiveInt('id'));
                    flash('success', 'El horario se eliminó.');
                    redirect('employees');
                }
                if (!in_array($action, ['', 'save'], true)) {
                    throw new DomainException('La acción solicitada no es válida.');
                }
                $days = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                $employee = $this->postPositiveInt('empleado');
                $day = $this->postString('dia');
                $start = $this->postString('inicio');
                $end = $this->postString('fin');
                if (!in_array($day, $days, true) || !$this->validTime($start)
                    || !$this->validTime($end) || $start >= $end) {
                    throw new DomainException('Revisa el día y el rango de horas del horario.');
                }
                $employees->saveSchedule([
                    'empleado' => $employee, 'dia' => $day,
                    'inicio' => $start, 'fin' => $end,
                ], $this->postOptionalPositiveInt('id'));
                flash('success', 'El horario se guardó correctamente.');
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
            }
            redirect('employees');
        }
        redirect('employees');
    }

    public function operations(): void
    {
        require_role(['Administrador']);
        $operations = new Operations($this->db);
        $employees = (new Employee($this->db))->all();
        $clients = (new User($this->db))->clients();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
            try {
                switch ($action) {
                    case 'branch':
                        $name = trim($this->postString('nombre'));
                        $address = trim($this->postString('direccion'));
                        $phone = trim($this->postString('telefono'));
                        $timezone = trim($this->postString('zona_horaria', 'America/Mexico_City'));
                        if ($name === '' || mb_strlen($name) > 100 || $address === '' || mb_strlen($address) > 255
                            || mb_strlen($phone) > 20 || !in_array($timezone, timezone_identifiers_list(), true)) {
                            throw new DomainException('Completa la sucursal con datos válidos y una zona horaria IANA.');
                        }
                        $operations->createBranch($name, $address, $phone, $timezone);
                        flash('success', 'Sucursal creada y vinculada al catálogo y al equipo existente.');
                        break;

                    case 'category':
                        $name = trim($this->postString('nombre'));
                        $description = trim($this->postString('descripcion'));
                        if ($name === '' || mb_strlen($name) > 100) {
                            throw new DomainException('La categoría necesita un nombre de hasta 100 caracteres.');
                        }
                        $operations->createCategory($name, $description);
                        flash('success', 'Categoría creada. Ya puedes asignarla a un servicio.');
                        break;

                    case 'resource':
                        $branch = $this->postPositiveInt('sucursal');
                        $name = trim($this->postString('nombre'));
                        $type = trim($this->postString('tipo'));
                        $capacity = $this->postPositiveInt('capacidad');
                        if ($name === '' || mb_strlen($name) > 100 || $type === '' || mb_strlen($type) > 50) {
                            throw new DomainException('Revisa el nombre, tipo, sucursal y capacidad del recurso.');
                        }
                        $operations->createResource($branch, $name, $type, $capacity);
                        flash('success', 'Recurso añadido a la sucursal.');
                        break;

                    case 'discount':
                        $code = strtoupper(trim($this->postString('codigo')));
                        $type = $this->postString('tipo');
                        $value = filter_var($this->postString('valor'), FILTER_VALIDATE_FLOAT);
                        $start = $this->postString('fecha_inicio');
                        $end = $this->postString('fecha_fin');
                        $description = trim($this->postString('descripcion'));
                        if (!preg_match('/^[A-Z0-9-]{3,40}$/', $code)
                            || !in_array($type, ['Porcentaje', 'Monto'], true)
                            || $value === false || $value <= 0 || ($type === 'Porcentaje' && $value > 100)
                            || !$this->validDate($start) || !$this->validDate($end) || $start > $end) {
                            throw new DomainException('Revisa el código, valor y vigencia del descuento.');
                        }
                        $operations->createDiscount([
                            'code' => $code, 'description' => $description !== '' ? $description : null,
                            'type' => $type, 'value' => $value, 'start' => $start, 'end' => $end,
                        ]);
                        flash('success', 'Código de descuento creado.');
                        break;

                    case 'absence':
                        $employee = $this->postPositiveInt('empleado');
                        $start = $this->postString('fecha_inicio');
                        $end = $this->postString('fecha_fin');
                        $reason = trim($this->postString('motivo'));
                        if (!$this->validDate($start) || !$this->validDate($end)
                            || $start > $end || $reason === '' || mb_strlen($reason) > 255) {
                            throw new DomainException('Indica profesional, fechas válidas y motivo de ausencia.');
                        }
                        $operations->createAbsence([
                            'employee' => $employee, 'start' => $start, 'end' => $end,
                            'reason' => $reason, 'status' => 'Aprobada',
                        ]);
                        flash('success', 'Ausencia registrada; las reservas de esos días se bloquearán.');
                        break;

                    case 'exception':
                        $employee = $this->postPositiveInt('empleado');
                        $date = $this->postString('fecha');
                        $type = $this->postString('tipo');
                        $start = $this->postString('hora_inicio');
                        $end = $this->postString('hora_fin');
                        $reason = trim($this->postString('motivo'));
                        $hasRange = $start !== '' && $end !== '';
                        $hasPartialRange = ($start === '') !== ($end === '');
                        if (!$this->validDate($date)
                            || !in_array($type, ['Bloqueo', 'Horario especial'], true)
                            || ($type === 'Horario especial' && (!$hasRange || $start >= $end))
                            || $hasPartialRange
                            || ($hasRange && (!$this->validTime($start)
                                || !$this->validTime($end) || $start >= $end))
                            || mb_strlen($reason) > 255) {
                            throw new DomainException('Revisa el día, tipo y rango de la excepción.');
                        }
                        $operations->createException([
                            'employee' => $employee, 'date' => $date,
                            'start' => $hasRange ? $start : null,
                            'end' => $hasRange ? $end : null,
                            'type' => $type, 'reason' => $reason !== '' ? $reason : null,
                        ]);
                        flash('success', 'Excepción de horario registrada.');
                        break;

                    case 'waitlist':
                        $client = $this->postPositiveInt('cliente');
                        $service = $this->postPositiveInt('servicio');
                        $employee = $this->postOptionalPositiveInt('empleado');
                        $branch = $this->postOptionalPositiveInt('sucursal');
                        $date = $this->postString('fecha_preferida');
                        $period = $this->postString('turno');
                        if (($date !== '' && !$this->validDate($date))
                            || !in_array($period, ['Mañana', 'Tarde', 'Indiferente'], true)) {
                            throw new DomainException('Revisa los datos de la solicitud para lista de espera.');
                        }
                        $operations->createWaitlist([
                            'client' => $client, 'service' => $service,
                            'employee' => $employee, 'branch' => $branch,
                            'date' => $date !== '' ? $date : null, 'period' => $period,
                        ]);
                        flash('success', 'Solicitud añadida a la lista de espera.');
                        break;

                    case 'payment_method':
                        $name = trim($this->postString('nombre'));
                        if ($name === '' || mb_strlen($name) > 50) {
                            throw new DomainException('El método necesita un nombre de hasta 50 caracteres.');
                        }
                        $operations->addPaymentMethod($name);
                        flash('success', 'Método de pago añadido.');
                        break;

                    case 'toggle_payment_method':
                        $name = trim($this->postString('nombre'));
                        $activeValue = $this->postString('activo');
                        if (!in_array($activeValue, ['0', '1'], true)) {
                            throw new DomainException('El estado del método de pago no es válido.');
                        }
                        $active = $activeValue === '1';
                        $operations->setPaymentMethodActive($name, $active);
                        flash('success', 'Disponibilidad del método de pago actualizada.');
                        break;

                    default:
                        throw new DomainException('La acción solicitada no es válida.');
                }
            } catch (DomainException $exception) {
                flash('error', $exception->getMessage());
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    flash('error', 'Ya existe un registro con esos datos o la relación no es válida.');
                } else {
                    throw $exception;
                }
            }
            redirect('operations');
        }

        render('management/operations', [
            'title' => 'Operación ampliada',
            'data' => $operations->overview(),
            'employees' => $employees,
            'clients' => $clients,
            'services' => (new Catalog($this->db))->services(),
        ]);
    }

    private function validDate(string $value): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function validTime(string $value): bool
    {
        $time = DateTime::createFromFormat('!H:i', $value);
        return $time !== false && $time->format('H:i') === $value;
    }

    private function postString(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $default;
        if (!is_string($value)) {
            throw new DomainException('Uno o más campos tienen un formato no válido.');
        }
        return $value;
    }

    private function postPositiveInt(string $key): int
    {
        $rawValue = $this->postString($key);
        $value = filter_var($rawValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($value === false) {
            throw new DomainException('Selecciona una opción válida en los campos numéricos.');
        }
        return $value;
    }

    private function postOptionalPositiveInt(string $key): ?int
    {
        $rawValue = $this->postString($key);
        return $rawValue === '' ? null : $this->postPositiveInt($key);
    }
}
