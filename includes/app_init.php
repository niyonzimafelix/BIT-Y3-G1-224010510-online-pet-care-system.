<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/functions.php';

$pdo = require __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Owner.php';
require_once __DIR__ . '/../models/Pet.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/PetController.php';
require_once __DIR__ . '/../controllers/AppointmentController.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../controllers/ServicesController.php';

if (current_user_id() !== null) {
    $statement = $pdo->prepare(
        'SELECT role, is_active FROM users WHERE user_id = :user_id'
    );
    $statement->execute(['user_id' => current_user_id()]);
    $account = $statement->fetch();
    if (!$account || !(bool) $account['is_active']) {
        unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['display_name']);
        flash('error', 'This account is inactive or no longer available.');
        redirect('login');
    }
    $_SESSION['role'] = $account['role'];
    current_user_display_name($pdo);
}
