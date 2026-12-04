<?php
declare(strict_types=1);

final class Owner
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(int $userId, string $fullName, string $phone, string $email): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO owners (user_id, full_name, phone, email)
             VALUES (:user_id, :full_name, :phone, :email)'
        );
        $statement->execute([
            'user_id' => $userId,
            'full_name' => $fullName,
            'phone' => $phone,
            'email' => $email,
        ]);
    }

    public function findByUserId(int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT owner_id, full_name, phone, email FROM owners WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $owner = $statement->fetch();

        return $owner ?: null;
    }

    public function saveForUser(int $userId, string $fullName, string $phone, string $email): void
    {
        if ($this->findByUserId($userId)) {
            $statement = $this->pdo->prepare(
                'UPDATE owners SET full_name = :full_name, phone = :phone, email = :email
                 WHERE user_id = :user_id'
            );
            $statement->execute([
                'full_name' => $fullName,
                'phone' => $phone,
                'email' => $email,
                'user_id' => $userId,
            ]);
            return;
        }

        $this->create($userId, $fullName, $phone, $email);
    }

    public function allForAdmin(): array
    {
        return $this->pdo->query(
            'SELECT o.owner_id, o.user_id, o.full_name, o.phone, o.email,
                    u.username, u.is_active
             FROM owners o INNER JOIN users u ON u.user_id = o.user_id
             ORDER BY o.full_name, o.owner_id'
        )->fetchAll();
    }
}
