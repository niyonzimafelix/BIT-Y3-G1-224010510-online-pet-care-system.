<?php
declare(strict_types=1);

final class AdminController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        require_admin();
        $stats = [
            'users' => (int) $this->pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'pets' => (int) $this->pdo->query('SELECT COUNT(*) FROM pets')->fetchColumn(),
            'appointments' => (int) $this->pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
            'services' => (new Service($this->pdo))->activeCount(),
        ];
        $title = 'Admin panel';
        require __DIR__ . '/../views/admin/index.php';
    }

    public function users(): void
    {
        require_admin();
        $users = (new User($this->pdo))->allForAdmin();
        $title = 'Manage accounts';
        require __DIR__ . '/../views/admin/users.php';
    }

    public function userForm(?int $userId = null): void
    {
        require_admin();
        $userModel = new User($this->pdo);
        $ownerModel = new Owner($this->pdo);
        $user = $userId === null ? null : $userModel->findForAdmin($userId);
        if ($userId !== null && $user === null) {
            http_response_code(404);
            exit('Account not found.');
        }

        $errors = [];
        $values = $user ?? [
            'username' => '',
            'email' => '',
            'role' => 'owner',
            'full_name' => '',
            'phone' => '',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'username' => post_string('username'),
                'email' => post_string('email'),
                'role' => post_string('role'),
                'full_name' => post_string('full_name'),
                'phone' => post_string('phone'),
            ];
            $password = $_POST['password'] ?? '';
            if (strlen($values['username']) < 3 || strlen($values['username']) > 50) {
                $errors[] = 'Username must be between 3 and 50 characters.';
            }
            if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 100) {
                $errors[] = 'Enter a valid email address (up to 100 characters).';
            }
            if (!in_array($values['role'], ['owner', 'admin'], true)) {
                $errors[] = 'Choose a valid account role.';
            }
            if ($values['role'] === 'owner') {
                if ($values['full_name'] === '' || strlen($values['full_name']) > 100) {
                    $errors[] = 'Enter the owner’s full name (up to 100 characters).';
                }
                if ($values['phone'] === '' || strlen($values['phone']) > 20) {
                    $errors[] = 'Enter a phone number (up to 20 characters).';
                }
            }
            if ($userId === null && (!is_string($password) || strlen($password) < 8 || strlen($password) > 72)) {
                $errors[] = 'Password must be between 8 and 72 characters.';
            } elseif ($userId !== null && $password !== ''
                && (!is_string($password) || strlen($password) < 8 || strlen($password) > 72)) {
                $errors[] = 'A new password must be between 8 and 72 characters.';
            }
            if ($user !== null && $userId === current_user_id()
                && $values['role'] !== 'admin') {
                $errors[] = 'You cannot change your own administrator role.';
            }
            if ($user !== null && (bool) $user['is_active']
                && $user['role'] === 'admin' && $values['role'] !== 'admin'
                && $userModel->activeAdminCount($userId) === 0) {
                $errors[] = 'At least one active administrator must remain.';
            }

            if (!$errors) {
                $this->pdo->beginTransaction();
                try {
                    $data = [
                        'username' => $values['username'],
                        'email' => $values['email'],
                        'role' => $values['role'],
                    ];
                    if ($userId === null) {
                        $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                        $userId = $userModel->createForAdmin($data);
                    } else {
                        $userModel->updateForAdmin($userId, $data);
                        if ($password !== '') {
                            $userModel->updatePassword(
                                $userId,
                                password_hash($password, PASSWORD_DEFAULT)
                            );
                        }
                    }

                    if ($values['role'] === 'owner') {
                        $ownerModel->saveForUser(
                            $userId,
                            $values['full_name'],
                            $values['phone'],
                            $values['email']
                        );
                    }
                    $this->pdo->commit();
                    flash('success', $user === null ? 'Account created.' : 'Account updated.');
                    redirect('admin/users');
                } catch (PDOException $exception) {
                    if ($this->pdo->inTransaction()) {
                        $this->pdo->rollBack();
                    }
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'That email address is already in use.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        $title = $user === null ? 'Create account' : 'Edit account';
        require __DIR__ . '/../views/admin/user_form.php';
    }

    public function setUserActive(int $userId): void
    {
        require_admin();
        verify_csrf();
        $userModel = new User($this->pdo);
        $user = $userModel->findForAdmin($userId);
        if ($user === null) {
            http_response_code(404);
            exit('Account not found.');
        }

        $activeValue = $_POST['is_active'] ?? '';
        if (!in_array($activeValue, ['0', '1', 0, 1], true)) {
            http_response_code(400);
            exit('Invalid account status.');
        }
        $isActive = (bool) $activeValue;
        if (!$isActive && $userId === current_user_id()) {
            flash('error', 'You cannot deactivate your own account.');
            redirect('admin/users');
        }
        if (!$isActive && (bool) $user['is_active'] && $user['role'] === 'admin'
            && $userModel->activeAdminCount($userId) === 0) {
            flash('error', 'At least one active administrator must remain.');
            redirect('admin/users');
        }

        $userModel->setActive($userId, $isActive);
        flash('success', $isActive ? 'Account reactivated.' : 'Account deactivated.');
        redirect('admin/users');
    }

    public function pets(): void
    {
        require_admin();
        $pets = (new Pet($this->pdo))->allForAdmin();
        $title = 'Manage pets';
        require __DIR__ . '/../views/admin/pets.php';
    }

    public function petForm(?int $petId = null): void
    {
        require_admin();
        $petModel = new Pet($this->pdo);
        $owners = (new Owner($this->pdo))->allForAdmin();
        $pet = $petId === null ? null : $petModel->findForAdmin($petId);
        if ($petId !== null && $pet === null) {
            http_response_code(404);
            exit('Pet not found.');
        }

        $errors = [];
        $values = $pet ?? [
            'owner_id' => $owners[0]['owner_id'] ?? '',
            'name' => '',
            'species' => '',
            'breed' => '',
            'dob' => '',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'owner_id' => post_string('owner_id'),
                'name' => post_string('name'),
                'species' => post_string('species'),
                'breed' => post_string('breed'),
                'dob' => post_string('dob'),
            ];
            $ownerId = filter_var($values['owner_id'], FILTER_VALIDATE_INT);
            $ownerIds = array_map(static fn(array $owner): int => (int) $owner['owner_id'], $owners);
            if ($ownerId === false || !in_array((int) $ownerId, $ownerIds, true)) {
                $errors[] = 'Choose a valid owner account.';
            }
            if ($values['name'] === '' || strlen($values['name']) > 100) {
                $errors[] = 'Pet name is required and must be at most 100 characters.';
            }
            if ($values['species'] === '' || strlen($values['species']) > 50) {
                $errors[] = 'Species is required and must be at most 50 characters.';
            }
            if (strlen($values['breed']) > 100) {
                $errors[] = 'Breed must be at most 100 characters.';
            }
            if ($values['dob'] !== '' && !$this->validDate($values['dob'])) {
                $errors[] = 'Enter a valid date of birth.';
            }

            if (!$errors) {
                $data = [
                    'name' => $values['name'],
                    'species' => $values['species'],
                    'breed' => $values['breed'],
                    'dob' => $values['dob'],
                ];
                if ($petId === null) {
                    $petModel->create((int) $ownerId, $data);
                } else {
                    $petModel->updateForAdmin($petId, (int) $ownerId, $data);
                }
                flash('success', $pet === null ? 'Pet created.' : 'Pet updated.');
                redirect('admin/pets');
            }
        }

        $title = $pet === null ? 'Create pet' : 'Edit pet';
        require __DIR__ . '/../views/admin/pet_form.php';
    }

    public function deletePet(int $petId): void
    {
        require_admin();
        verify_csrf();
        $petModel = new Pet($this->pdo);
        if ($petModel->findForAdmin($petId) === null) {
            http_response_code(404);
            exit('Pet not found.');
        }
        $petModel->deleteForAdmin($petId);
        flash('success', 'Pet and its appointments deleted.');
        redirect('admin/pets');
    }

    public function appointments(): void
    {
        require_admin();
        $appointments = (new Appointment($this->pdo))->allForAdmin();
        $title = 'Manage appointments';
        require __DIR__ . '/../views/admin/appointments.php';
    }

    public function appointmentForm(?int $appointmentId = null): void
    {
        require_admin();
        $appointmentModel = new Appointment($this->pdo);
        $appointment = $appointmentId === null
            ? null
            : $appointmentModel->findForAdmin($appointmentId);
        if ($appointmentId !== null && $appointment === null) {
            http_response_code(404);
            exit('Appointment not found.');
        }

        $pets = (new Pet($this->pdo))->allForAdmin();
        $serviceModel = new Service($this->pdo);
        $services = $serviceModel->all();
        if ($appointment !== null) {
            $currentService = $serviceModel->find($appointment['service_type']);
            if ($currentService && !(bool) $currentService['is_active']) {
                $services[] = $currentService;
            }
        }

        $errors = [];
        $values = $appointment ?? [
            'pet_id' => $pets[0]['pet_id'] ?? '',
            'service_type' => $services[0]['service_type'] ?? '',
            'appointment_date' => '',
            'status' => 'pending',
            'notes' => '',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'pet_id' => post_string('pet_id'),
                'service_type' => post_string('service_type'),
                'appointment_date' => post_string('appointment_date'),
                'status' => post_string('status'),
                'notes' => post_string('notes'),
            ];
            $petId = filter_var($values['pet_id'], FILTER_VALIDATE_INT);
            $petIds = array_map(static fn(array $pet): int => (int) $pet['pet_id'], $pets);
            if ($petId === false || !in_array((int) $petId, $petIds, true)) {
                $errors[] = 'Choose a valid pet.';
            }
            $selectedService = $serviceModel->find($values['service_type']);
            $retainingInactiveService = $appointment !== null
                && $values['service_type'] === $appointment['service_type'];
            if (!$selectedService || (!(bool) $selectedService['is_active'] && !$retainingInactiveService)) {
                $errors[] = 'Choose an active service.';
            }
            if (!in_array($values['status'], Appointment::statuses(), true)) {
                $errors[] = 'Choose a valid appointment status.';
            }
            if (!$this->validDateTime($values['appointment_date'])) {
                $errors[] = 'Enter a valid appointment date and time.';
            }
            if (strlen($values['notes']) > 2000) {
                $errors[] = 'Notes must be at most 2,000 characters.';
            }

            if (!$errors) {
                $data = [
                    'pet_id' => (int) $petId,
                    'service_type' => $values['service_type'],
                    'appointment_date' => str_replace('T', ' ', $values['appointment_date']) . ':00',
                    'status' => $values['status'],
                    'notes' => $values['notes'],
                ];
                if ($appointmentId === null) {
                    $appointmentModel->create($data['pet_id'], $data);
                } else {
                    $appointmentModel->updateForAdmin($appointmentId, $data);
                }
                flash('success', $appointment === null ? 'Appointment created.' : 'Appointment updated.');
                redirect('admin/appointments');
            }
        }

        $title = $appointment === null ? 'Create appointment' : 'Edit appointment';
        require __DIR__ . '/../views/admin/appointment_form.php';
    }

    public function deleteAppointment(int $appointmentId): void
    {
        require_admin();
        verify_csrf();
        $appointmentModel = new Appointment($this->pdo);
        if ($appointmentModel->findForAdmin($appointmentId) === null) {
            http_response_code(404);
            exit('Appointment not found.');
        }
        $appointmentModel->deleteForAdmin($appointmentId);
        flash('success', 'Appointment deleted.');
        redirect('admin/appointments');
    }

    public function services(): void
    {
        require_admin();
        $services = (new Service($this->pdo))->all(true);
        $title = 'Manage services';
        require __DIR__ . '/../views/admin/services.php';
    }

    public function serviceForm(?string $serviceType = null): void
    {
        require_admin();
        $serviceModel = new Service($this->pdo);
        $service = $serviceType === null ? null : $serviceModel->find($serviceType);
        if ($serviceType !== null && $service === null) {
            http_response_code(404);
            exit('Service not found.');
        }

        $errors = [];
        $values = $service ?? [
            'service_type' => '',
            'name' => '',
            'description' => '',
            'icon' => 'paw',
        ];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'service_type' => strtolower(post_string('service_type')),
                'name' => post_string('name'),
                'description' => post_string('description'),
                'icon' => post_string('icon'),
            ];
            if ($serviceType === null
                && !preg_match('/^[a-z0-9][a-z0-9_-]{0,49}$/', $values['service_type'])) {
                $errors[] = 'Service ID must start with a letter or number and contain only lowercase letters, numbers, underscores, or hyphens.';
            }
            if ($values['name'] === '' || strlen($values['name']) > 100) {
                $errors[] = 'Service name is required and must be at most 100 characters.';
            }
            if ($values['description'] === '' || strlen($values['description']) > 2000) {
                $errors[] = 'Enter a description of at most 2,000 characters.';
            }
            if ($values['icon'] === '' || strlen($values['icon']) > 40) {
                $errors[] = 'Enter a short icon or symbol (up to 10 characters).';
            }

            if (!$errors) {
                try {
                    if ($serviceType === null) {
                        $serviceModel->create($values);
                    } else {
                        $serviceModel->update($serviceType, $values);
                    }
                    flash('success', $service === null ? 'Service created.' : 'Service updated.');
                    redirect('admin/services');
                } catch (PDOException $exception) {
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'That service ID is already in use.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        $title = $service === null ? 'Create service' : 'Edit service';
        require __DIR__ . '/../views/admin/service_form.php';
    }

    public function setServiceActive(string $serviceType): void
    {
        require_admin();
        verify_csrf();
        $serviceModel = new Service($this->pdo);
        $service = $serviceModel->find($serviceType);
        if ($service === null) {
            http_response_code(404);
            exit('Service not found.');
        }

        $activeValue = $_POST['is_active'] ?? '';
        if (!in_array($activeValue, ['0', '1', 0, 1], true)) {
            http_response_code(400);
            exit('Invalid service status.');
        }
        $isActive = (bool) $activeValue;
        if (!$isActive && (bool) $service['is_active'] && $serviceModel->activeCount() <= 1) {
            flash('error', 'At least one active service must remain.');
            redirect('admin/services');
        }

        $serviceModel->setActive($serviceType, $isActive);
        flash('success', $isActive ? 'Service reactivated.' : 'Service deactivated.');
        redirect('admin/services');
    }

    private function validDate(string $value): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value && $value <= date('Y-m-d');
    }

    private function validDateTime(string $value): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value;
    }
}
