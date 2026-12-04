<?php
declare(strict_types=1);

final class AppointmentController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        require_auth();
        $ownerId = current_owner_id($this->pdo);
        if ($ownerId === null) {
            http_response_code(403);
            exit('No owner profile is associated with this account.');
        }

        $appointments = (new Appointment($this->pdo))->forOwner($ownerId);
        $title = 'My appointments';
        require __DIR__ . '/../views/appointments/index.php';
    }

    public function form(?int $appointmentId = null): void
    {
        require_auth();
        $ownerId = current_owner_id($this->pdo);
        if ($ownerId === null) {
            http_response_code(403);
            exit('No owner profile is associated with this account.');
        }

        $petModel = new Pet($this->pdo);
        $pets = $petModel->forOwner($ownerId);
        if (!$pets) {
            flash('error', 'Add a pet before booking an appointment.');
            redirect('pets');
        }

        $appointment = $appointmentId === null
            ? null
            : (new Appointment($this->pdo))->findForOwner($appointmentId, $ownerId);
        if ($appointmentId !== null && $appointment === null) {
            http_response_code(404);
            exit('Appointment not found.');
        }

        $serviceModel = new Service($this->pdo);
        $services = $serviceModel->all();
        if ($appointment !== null) {
            $currentService = $serviceModel->find($appointment['service_type']);
            if ($currentService && !(bool) $currentService['is_active']) {
                $services[] = $currentService;
            }
        }

        $values = $appointment ?? [
            'pet_id' => (string) $pets[0]['pet_id'],
            'service_type' => $this->requestedService($services),
            'appointment_date' => '',
            'status' => 'pending',
            'notes' => '',
        ];
        $errors = [];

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
            if ($petId === false || !$petModel->findForOwner((int) $petId, $ownerId)) {
                $errors[] = 'Choose one of your pets.';
            }
            $selectedService = $serviceModel->find($values['service_type']);
            $retainingInactiveService = $appointment !== null
                && $values['service_type'] === $appointment['service_type'];
            if (!$selectedService || (!(bool) $selectedService['is_active'] && !$retainingInactiveService)) {
                $errors[] = 'Choose a valid service.';
            }
            if (!$this->validDateTime($values['appointment_date'])) {
                $errors[] = 'Choose a valid appointment date and time.';
            }
            if (!in_array($values['status'], Appointment::statuses(), true)) {
                $errors[] = 'Choose a valid appointment status.';
            }
            if (strlen($values['notes']) > 2000) {
                $errors[] = 'Notes must be at most 2,000 characters.';
            }

            if (!$errors) {
                $data = $values;
                $data['pet_id'] = (int) $petId;
                $data['appointment_date'] = str_replace('T', ' ', $values['appointment_date']) . ':00';
                $model = new Appointment($this->pdo);
                if ($appointmentId === null) {
                    $model->create($data['pet_id'], $data);
                    flash('success', 'Appointment booked.');
                } else {
                    $model->update($appointmentId, $ownerId, $data);
                    flash('success', 'Appointment updated.');
                }
                redirect('appointments');
            }
        }

        $title = $appointmentId === null ? 'Book an appointment' : 'Edit appointment';
        require __DIR__ . '/../views/appointments/form.php';
    }

    public function delete(int $appointmentId): void
    {
        require_auth();
        verify_csrf();
        $ownerId = current_owner_id($this->pdo);
        if ($ownerId === null) {
            http_response_code(403);
            exit('No owner profile is associated with this account.');
        }

        (new Appointment($this->pdo))->delete($appointmentId, $ownerId);
        flash('success', 'Appointment cancelled and removed.');
        redirect('appointments');
    }

    private function validDateTime(string $value): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $value);
        return $date !== false && $date->format('Y-m-d\TH:i') === $value;
    }

    private function requestedService(array $services): string
    {
        $service = $_GET['service'] ?? 'veterinary';
        foreach ($services as $availableService) {
            if (is_string($service) && $availableService['service_type'] === $service) {
                return $service;
            }
        }

        return $services[0]['service_type'] ?? '';
    }
}
