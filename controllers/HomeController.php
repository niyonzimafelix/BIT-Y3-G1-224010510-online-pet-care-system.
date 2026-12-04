<?php
declare(strict_types=1);

final class HomeController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $owner = null;
        $pets = [];
        $appointments = [];
        $upcomingAppointments = [];

        if (current_user_id() !== null && ($_SESSION['role'] ?? '') === 'owner') {
            $ownerId = current_owner_id($this->pdo);
            if ($ownerId === null) {
                http_response_code(403);
                exit('No owner profile is associated with this account.');
            }

            $owner = (new Owner($this->pdo))->findByUserId(current_user_id());
            $pets = (new Pet($this->pdo))->forOwner($ownerId);
            $appointments = (new Appointment($this->pdo))->forOwner($ownerId);
            $upcomingAppointments = array_values(array_filter(
                $appointments,
                static fn(array $appointment): bool =>
                    $appointment['status'] !== 'cancelled'
                    && $appointment['appointment_date'] >= date('Y-m-d H:i:s')
            ));
            usort(
                $upcomingAppointments,
                static fn(array $first, array $second): int =>
                    strcmp($first['appointment_date'], $second['appointment_date'])
            );
            $upcomingAppointments = array_slice($upcomingAppointments, 0, 3);
        }

        $serviceCount = count((new Service($this->pdo))->all());
        $title = 'Home';
        require __DIR__ . '/../views/home.php';
    }
}
