<?php
declare(strict_types=1);

final class PetController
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

        $pets = (new Pet($this->pdo))->forOwner($ownerId);
        $title = 'My pets';
        require __DIR__ . '/../views/pets/index.php';
    }

    public function form(?int $petId = null): void
    {
        require_auth();
        $ownerId = current_owner_id($this->pdo);
        if ($ownerId === null) {
            http_response_code(403);
            exit('No owner profile is associated with this account.');
        }

        $pet = $petId === null ? null : (new Pet($this->pdo))->findForOwner($petId, $ownerId);
        if ($petId !== null && $pet === null) {
            http_response_code(404);
            exit('Pet not found.');
        }

        $errors = [];
        $values = $pet ?? ['name' => '', 'species' => '', 'breed' => '', 'dob' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'name' => post_string('name'),
                'species' => post_string('species'),
                'breed' => post_string('breed'),
                'dob' => post_string('dob'),
            ];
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
                $model = new Pet($this->pdo);
                if ($petId === null) {
                    $model->create($ownerId, $values);
                    flash('success', 'Pet added.');
                } else {
                    $model->update($petId, $ownerId, $values);
                    flash('success', 'Pet details updated.');
                }
                redirect('pets');
            }
        }

        $title = $petId === null ? 'Add a pet' : 'Edit pet';
        require __DIR__ . '/../views/pets/form.php';
    }

    public function delete(int $petId): void
    {
        require_auth();
        verify_csrf();
        $ownerId = current_owner_id($this->pdo);
        if ($ownerId === null) {
            http_response_code(403);
            exit('No owner profile is associated with this account.');
        }

        (new Pet($this->pdo))->delete($petId, $ownerId);
        flash('success', 'Pet and its appointments have been deleted.');
        redirect('pets');
    }

    private function validDate(string $value): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value && $value <= date('Y-m-d');
    }
}
