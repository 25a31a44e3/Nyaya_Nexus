<?php
require_once dirname(__DIR__) . '/config/database.php';

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
function request_json(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array {
    $u = current_user();
    if (!$u) json_response(['success'=>false,'message'=>'Please log in.'], 401);
    return $u;
}
function require_role(string $role): array {
    $u = require_login();
    if ($u['role'] !== $role) json_response(['success'=>false,'message'=>'Access denied.'], 403);
    return $u;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        json_response(['success'=>false,'message'=>'Invalid security token. Refresh and try again.'], 419);
    }
}
function log_action(?int $userId, string $action, string $details = ''): void {
    $s = db()->prepare('INSERT INTO audit_logs(user_id,action,details) VALUES(?,?,?)');
    $s->execute([$userId, $action, $details]);
}
