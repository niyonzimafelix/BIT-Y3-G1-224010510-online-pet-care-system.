<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $route): never
{
    header('Location: index.php?route=' . rawurlencode($route));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        exit('The form expired or was invalid. Please go back and try again.');
    }
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function current_user_display_name(PDO $pdo): ?string
{
    $userId = current_user_id();
    if ($userId === null) {
        return null;
    }

    $displayName = $_SESSION['display_name'] ?? null;
    if (is_string($displayName) && trim($displayName) !== '') {
        return $displayName;
    }

    $displayName = (new User($pdo))->displayName($userId);
    if ($displayName !== null) {
        $_SESSION['display_name'] = $displayName;
    }

    return $displayName;
}

function current_owner_id(PDO $pdo): ?int
{
    $userId = current_user_id();
    if ($userId === null) {
        return null;
    }

    $statement = $pdo->prepare('SELECT owner_id FROM owners WHERE user_id = :user_id');
    $statement->execute(['user_id' => $userId]);
    $ownerId = $statement->fetchColumn();

    return $ownerId === false ? null : (int) $ownerId;
}

function require_auth(): void
{
    if (current_user_id() === null) {
        flash('error', 'Please sign in to continue.');
        redirect('login');
    }
}

function require_admin(): void
{
    require_auth();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access is required.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}
