<?php
declare(strict_types=1);

final class Service
{
    public function __construct(private PDO $pdo)
    {
    }

    public function all(bool $includeInactive = false): array
    {
        $sql = 'SELECT service_type, name, description, icon, is_active FROM services';
        if (!$includeInactive) {
            $sql .= ' WHERE is_active = 1';
        }
        $sql .= ' ORDER BY name';

        return $this->pdo->query($sql)->fetchAll();
    }

    public function find(string $serviceType): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT service_type, name, description, icon, is_active
             FROM services WHERE service_type = :service_type'
        );
        $statement->execute(['service_type' => $serviceType]);
        $service = $statement->fetch();

        return $service ?: null;
    }

    public function create(array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO services (service_type, name, description, icon)
             VALUES (:service_type, :name, :description, :icon)'
        );
        $statement->execute([
            'service_type' => $data['service_type'],
            'name' => $data['name'],
            'description' => $data['description'],
            'icon' => $data['icon'],
        ]);
    }

    public function update(string $serviceType, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE services SET name = :name, description = :description, icon = :icon
             WHERE service_type = :service_type'
        );
        $statement->execute([
            'name' => $data['name'],
            'description' => $data['description'],
            'icon' => $data['icon'],
            'service_type' => $serviceType,
        ]);
    }

    public function setActive(string $serviceType, bool $isActive): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE services SET is_active = :is_active WHERE service_type = :service_type'
        );
        $statement->execute([
            'is_active' => (int) $isActive,
            'service_type' => $serviceType,
        ]);
    }

    public function activeCount(): int
    {
        return (int) $this->pdo->query(
            'SELECT COUNT(*) FROM services WHERE is_active = 1'
        )->fetchColumn();
    }
}
