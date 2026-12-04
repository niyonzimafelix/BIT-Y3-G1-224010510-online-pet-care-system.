<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function register(): void
    {
        $errors = [];
        $values = ['username' => '', 'full_name' => '', 'email' => '', 'phone' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $values = [
                'username' => post_string('username'),
                'full_name' => post_string('full_name'),
                'email' => post_string('email'),
                'phone' => post_string('phone'),
            ];
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (strlen($values['username']) < 3 || strlen($values['username']) > 50) {
                $errors[] = 'Username must be between 3 and 50 characters.';
            }
            if ($values['full_name'] === '' || strlen($values['full_name']) > 100) {
                $errors[] = 'Enter your full name (up to 100 characters).';
            }
            if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 100) {
                $errors[] = 'Enter a valid email address (up to 100 characters).';
            }
            if ($values['phone'] === '' || strlen($values['phone']) > 20) {
                $errors[] = 'Enter a phone number (up to 20 characters).';
            }
            if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
                $errors[] = 'Password must be between 8 and 72 characters.';
            } elseif (!is_string($confirmPassword) || $password !== $confirmPassword) {
                $errors[] = 'Password confirmation does not match.';
            }

            if (!$errors) {
                $this->pdo->beginTransaction();
                try {
                    $userId = (new User($this->pdo))->create(
                        $values['username'],
                        $values['email'],
                        password_hash($password, PASSWORD_DEFAULT)
                    );
                    (new Owner($this->pdo))->create(
                        $userId,
                        $values['full_name'],
                        $values['phone'],
                        $values['email']
                    );
                    $this->pdo->commit();
                    flash('success', 'Registration successful. Please sign in to continue.');
                    redirect('login');
                } catch (PDOException $exception) {
                    if ($this->pdo->inTransaction()) {
                        $this->pdo->rollBack();
                    }
                    if ($exception->getCode() === '23000') {
                        $errors[] = 'That email address is already registered.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        $title = 'Create account';
        require __DIR__ . '/../views/auth/register.php';
    }

    public function login(): void
    {
        $error = null;
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = post_string('email');
            $password = $_POST['password'] ?? '';
            $user = (new User($this->pdo))->findByEmail($email);

            if ($user && (bool) $user['is_active']
                && is_string($password) && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['role'] = $user['role'];
                flash('success', 'Welcome back, ' . $user['username'] . '.');
                redirect($user['role'] === 'admin' ? 'admin' : 'home');
            }

            $error = 'Email or password is incorrect.';
        }

        $title = 'Sign in';
        require __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        require_auth();
        verify_csrf();
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'You have signed out.');
        redirect('login');
    }
}
