<?php
declare(strict_types=1);

session_start();

/*
RAMA MASTER / MARIADB
Esta versión usa únicamente MariaDB con XAMPP/phpMyAdmin.
*/
define('DB_DRIVER', 'mariadb');

define('MARIADB_HOST', 'localhost');
define('MARIADB_DB', 'galeria_mariadb');
define('MARIADB_USER', 'root');
define('MARIADB_PASS', '123456789');
define('MARIADB_CHARSET', 'utf8mb4');

define('MAX_IMAGE_SIZE', 5 * 1024 * 1024); // 5 MB

define('ALLOWED_IMAGE_TYPES', [
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif'
]);

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function require_login(): void {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
