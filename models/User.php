<?php
declare(strict_types=1);

final class User
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT user_id, username, email, password_hash, role, is_active
             FROM users WHERE email = :email'
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function displayName(int $userId): ?string
    {
        $statement = $this->pdo->prepare(
            'SELECT COALESCE(NULLIF(o.full_name, \'\'), u.username)
             FROM users u
             LEFT JOIN owners o ON o.user_id = u.user_id
             WHERE u.user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $name = $statement->fetchColumn();

        return $name === false ? null : (string) $name;
    }

    public function create(string $username, string $email, string $passwordHash): int
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :password_hash, 'owner')"
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function allForAdmin(): array
    {
        return $this->pdo->query(
            'SELECT u.user_id, u.username, u.email, u.role, u.is_active,
                    o.full_name, o.phone
             FROM users u
             LEFT JOIN owners o ON o.user_id = u.user_id
             ORDER BY u.username, u.user_id'
        )->fetchAll();
    }

    public function findForAdmin(int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT u.user_id, u.username, u.email, u.role, u.is_active,
                    o.full_name, o.phone
             FROM users u
             LEFT JOIN owners o ON o.user_id = u.user_id
             WHERE u.user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function createForAdmin(array $data): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :password_hash, :role)'
        );
        $statement->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role' => $data['role'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateForAdmin(int $userId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET username = :username, email = :email, role = :role
             WHERE user_id = :user_id'
        );
        $statement->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'user_id' => $userId,
        ]);
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET password_hash = :password_hash WHERE user_id = :user_id'
        );
        $statement->execute(['password_hash' => $passwordHash, 'user_id' => $userId]);
    }

    public function setActive(int $userId, bool $isActive): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET is_active = :is_active WHERE user_id = :user_id'
        );
        $statement->execute([
            'is_active' => (int) $isActive,
            'user_id' => $userId,
        ]);
    }

    public function activeAdminCount(?int $excludingUserId = null): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1";
        $parameters = [];
        if ($excludingUserId !== null) {
            $sql .= ' AND user_id <> :user_id';
            $parameters['user_id'] = $excludingUserId;
        }
        $statement = $this->pdo->prepare($sql);
        $statement->execute($parameters);

        return (int) $statement->fetchColumn();
    }
}
