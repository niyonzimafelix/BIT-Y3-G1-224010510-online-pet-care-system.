<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/app_init.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (current_user_id() === null) {
    http_response_code(401);
    echo json_encode(['error' => 'Authentication required.']);
    exit;
}

$query = $_GET['q'] ?? '';
if (!is_string($query)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid search query.']);
    exit;
}
$query = trim($query);
if (strlen($query) > 80) {
    http_response_code(400);
    echo json_encode(['error' => 'Search query is too long.']);
    exit;
}

$ownerId = current_owner_id($pdo);
if ($ownerId === null) {
    http_response_code(403);
    echo json_encode(['error' => 'Owner profile not found.']);
    exit;
}

echo json_encode((new Pet($pdo))->searchForOwner($ownerId, $query), JSON_UNESCAPED_UNICODE);
