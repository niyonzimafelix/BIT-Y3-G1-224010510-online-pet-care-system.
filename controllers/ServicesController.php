<?php
declare(strict_types=1);

final class ServicesController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function index(): void
    {
        $services = (new Service($this->pdo))->all();
        $canBook = current_user_id() !== null && ($_SESSION['role'] ?? '') === 'owner';
        $title = 'Services';
        require __DIR__ . '/../views/services/index.php';
    }
}
