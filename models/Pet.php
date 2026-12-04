<?php
declare(strict_types=1);

final class Pet
{
    public function __construct(private PDO $pdo)
    {
    }

    public function forOwner(int $ownerId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT pet_id, name, species, breed, dob FROM pets
             WHERE owner_id = :owner_id ORDER BY name'
        );
        $statement->execute(['owner_id' => $ownerId]);

        return $statement->fetchAll();
    }

    public function searchForOwner(int $ownerId, string $query): array
    {
        $statement = $this->pdo->prepare(
            'SELECT pet_id, name, species, breed FROM pets
             WHERE owner_id = :owner_id AND (name LIKE :name OR species LIKE :species)
             ORDER BY name LIMIT 20'
        );
        $search = '%' . $query . '%';
        $statement->execute([
            'owner_id' => $ownerId,
            'name' => $search,
            'species' => $search,
        ]);

        return $statement->fetchAll();
    }

    public function findForOwner(int $petId, int $ownerId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT pet_id, name, species, breed, dob FROM pets
             WHERE pet_id = :pet_id AND owner_id = :owner_id'
        );
        $statement->execute(['pet_id' => $petId, 'owner_id' => $ownerId]);
        $pet = $statement->fetch();

        return $pet ?: null;
    }

    public function create(int $ownerId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO pets (owner_id, name, species, breed, dob)
             VALUES (:owner_id, :name, :species, :breed, :dob)'
        );
        $statement->execute([
            'owner_id' => $ownerId,
            'name' => $data['name'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?: null,
            'dob' => $data['dob'] ?: null,
        ]);
    }

    public function update(int $petId, int $ownerId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE pets SET name = :name, species = :species, breed = :breed, dob = :dob
             WHERE pet_id = :pet_id AND owner_id = :owner_id'
        );
        $statement->execute([
            'name' => $data['name'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?: null,
            'dob' => $data['dob'] ?: null,
            'pet_id' => $petId,
            'owner_id' => $ownerId,
        ]);
    }

    public function delete(int $petId, int $ownerId): void
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM pets WHERE pet_id = :pet_id AND owner_id = :owner_id'
        );
        $statement->execute(['pet_id' => $petId, 'owner_id' => $ownerId]);
    }

    public function allForAdmin(): array
    {
        return $this->pdo->query(
            'SELECT p.pet_id, p.name, p.species, p.breed, p.dob,
                    o.owner_id, o.full_name AS owner_name, u.email AS owner_email,
                    u.is_active AS owner_is_active
             FROM pets p
             INNER JOIN owners o ON o.owner_id = p.owner_id
             INNER JOIN users u ON u.user_id = o.user_id
             ORDER BY p.name, p.pet_id'
        )->fetchAll();
    }

    public function findForAdmin(int $petId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT pet_id, owner_id, name, species, breed, dob
             FROM pets WHERE pet_id = :pet_id'
        );
        $statement->execute(['pet_id' => $petId]);
        $pet = $statement->fetch();

        return $pet ?: null;
    }

    public function updateForAdmin(int $petId, int $ownerId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE pets SET owner_id = :owner_id, name = :name, species = :species,
                    breed = :breed, dob = :dob
             WHERE pet_id = :pet_id'
        );
        $statement->execute([
            'owner_id' => $ownerId,
            'name' => $data['name'],
            'species' => $data['species'],
            'breed' => $data['breed'] ?: null,
            'dob' => $data['dob'] ?: null,
            'pet_id' => $petId,
        ]);
    }

    public function deleteForAdmin(int $petId): void
    {
        $statement = $this->pdo->prepare('DELETE FROM pets WHERE pet_id = :pet_id');
        $statement->execute(['pet_id' => $petId]);
    }
}
