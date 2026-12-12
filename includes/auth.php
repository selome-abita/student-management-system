<?php
require_once __DIR__ . '/../config/config.php';

function require_login(): void {
    if (empty($_SESSION['user'])) {
        flash('warning', 'Please sign in first.');
        redirect('login.php');
    }
}
function current_user(): array {
    return $_SESSION['user'] ?? [];
}
function require_role(array $roles): void {
    require_login();
    if (!in_array(current_user()['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
}
