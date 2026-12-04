<?php
declare(strict_types=1);

final class Appointment
{
    private const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    public function __construct(private PDO $pdo)
    {
    }

    public function forOwner(int $ownerId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT a.appointment_id, a.pet_id, p.name AS pet_name, a.service_type,
                    s.name AS service_name,
                    a.appointment_date, a.status, a.notes
             FROM appointments a
             INNER JOIN pets p ON p.pet_id = a.pet_id
             INNER JOIN services s ON s.service_type = a.service_type
             WHERE p.owner_id = :owner_id
             ORDER BY a.appointment_date DESC'
        );
        $statement->execute(['owner_id' => $ownerId]);

        return $statement->fetchAll();
    }

    public function findForOwner(int $appointmentId, int $ownerId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT a.appointment_id, a.pet_id, a.service_type, s.name AS service_name,
                    a.appointment_date, a.status, a.notes
             FROM appointments a INNER JOIN pets p ON p.pet_id = a.pet_id
             INNER JOIN services s ON s.service_type = a.service_type
             WHERE a.appointment_id = :appointment_id AND p.owner_id = :owner_id'
        );
        $statement->execute(['appointment_id' => $appointmentId, 'owner_id' => $ownerId]);
        $appointment = $statement->fetch();

        return $appointment ?: null;
    }

    public function create(int $petId, array $data): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO appointments (pet_id, service_type, appointment_date, status, notes)
             VALUES (:pet_id, :service_type, :appointment_date, :status, :notes)"
        );
        $statement->execute([
            'pet_id' => $petId,
            'service_type' => $data['service_type'],
            'appointment_date' => $data['appointment_date'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?: null,
        ]);
    }

    public function update(int $appointmentId, int $ownerId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE appointments a INNER JOIN pets p ON p.pet_id = a.pet_id
             SET a.pet_id = :pet_id, a.service_type = :service_type,
                 a.appointment_date = :appointment_date, a.status = :status, a.notes = :notes
             WHERE a.appointment_id = :appointment_id AND p.owner_id = :owner_id'
        );
        $statement->execute([
            'pet_id' => $data['pet_id'],
            'service_type' => $data['service_type'],
            'appointment_date' => $data['appointment_date'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?: null,
            'appointment_id' => $appointmentId,
            'owner_id' => $ownerId,
        ]);
    }

    public function delete(int $appointmentId, int $ownerId): void
    {
        $statement = $this->pdo->prepare(
            'DELETE a FROM appointments a INNER JOIN pets p ON p.pet_id = a.pet_id
             WHERE a.appointment_id = :appointment_id AND p.owner_id = :owner_id'
        );
        $statement->execute(['appointment_id' => $appointmentId, 'owner_id' => $ownerId]);
    }

    public static function statuses(): array
    {
        return self::STATUSES;
    }

    public function allForAdmin(): array
    {
        return $this->pdo->query(
            'SELECT a.appointment_id, a.pet_id, p.name AS pet_name,
                    o.full_name AS owner_name, u.email AS owner_email,
                    a.service_type, s.name AS service_name, a.appointment_date,
                    a.status, a.notes
             FROM appointments a
             INNER JOIN pets p ON p.pet_id = a.pet_id
             INNER JOIN owners o ON o.owner_id = p.owner_id
             INNER JOIN users u ON u.user_id = o.user_id
             INNER JOIN services s ON s.service_type = a.service_type
             ORDER BY a.appointment_date DESC, a.appointment_id DESC'
        )->fetchAll();
    }

    public function findForAdmin(int $appointmentId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT appointment_id, pet_id, service_type, appointment_date, status, notes
             FROM appointments WHERE appointment_id = :appointment_id'
        );
        $statement->execute(['appointment_id' => $appointmentId]);
        $appointment = $statement->fetch();

        return $appointment ?: null;
    }

    public function updateForAdmin(int $appointmentId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE appointments SET pet_id = :pet_id, service_type = :service_type,
                    appointment_date = :appointment_date, status = :status, notes = :notes
             WHERE appointment_id = :appointment_id'
        );
        $statement->execute([
            'pet_id' => $data['pet_id'],
            'service_type' => $data['service_type'],
            'appointment_date' => $data['appointment_date'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?: null,
            'appointment_id' => $appointmentId,
        ]);
    }

    public function deleteForAdmin(int $appointmentId): void
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM appointments WHERE appointment_id = :appointment_id'
        );
        $statement->execute(['appointment_id' => $appointmentId]);
    }
}
