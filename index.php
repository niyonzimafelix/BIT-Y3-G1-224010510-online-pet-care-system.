<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/app_init.php';

$route = $_GET['route'] ?? 'home';
if (!is_string($route)) {
    http_response_code(404);
    exit('Page not found.');
}

$auth = new AuthController($pdo);
$petController = new PetController($pdo);
$appointmentController = new AppointmentController($pdo);
$adminController = new AdminController($pdo);
$homeController = new HomeController($pdo);
$servicesController = new ServicesController($pdo);

switch ($route) {
    case 'home':
        $homeController->index();
        break;
    case 'register':
        $auth->register();
        break;
    case 'login':
        $auth->login();
        break;
    case 'logout':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $auth->logout();
        break;
    case 'admin':
        $adminController->index();
        break;
    case 'admin/users':
        $adminController->users();
        break;
    case 'admin/users/create':
        $adminController->userForm();
        break;
    case 'admin/users/edit':
        $adminController->userForm(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/users/status':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $adminController->setUserActive(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/pets':
        $adminController->pets();
        break;
    case 'admin/pets/create':
        $adminController->petForm();
        break;
    case 'admin/pets/edit':
        $adminController->petForm(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/pets/delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $adminController->deletePet(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/appointments':
        $adminController->appointments();
        break;
    case 'admin/appointments/create':
        $adminController->appointmentForm();
        break;
    case 'admin/appointments/edit':
        $adminController->appointmentForm(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/appointments/delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $adminController->deleteAppointment(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'admin/services':
        $adminController->services();
        break;
    case 'admin/services/create':
        $adminController->serviceForm();
        break;
    case 'admin/services/edit':
        $serviceType = $_GET['service_type'] ?? '';
        $adminController->serviceForm(is_string($serviceType) ? $serviceType : '');
        break;
    case 'admin/services/status':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $adminController->setServiceActive(post_string('service_type'));
        break;
    case 'pets':
        $petController->index();
        break;
    case 'pets/create':
        $petController->form();
        break;
    case 'pets/edit':
        $petController->form(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'pets/delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $petController->delete(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'appointments/create':
        $appointmentController->form();
        break;
    case 'appointments':
        $appointmentController->index();
        break;
    case 'appointments/edit':
        $appointmentController->form(filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'appointments/delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed.');
        }
        $appointmentController->delete(filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0);
        break;
    case 'services':
        $servicesController->index();
        break;
    default:
        http_response_code(404);
        $title = 'Page not found';
        require __DIR__ . '/views/errors/404.php';
}
