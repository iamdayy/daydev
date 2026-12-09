<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

function admin_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function verify_admin_csrf(): void
{
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi tidak valid. Muat ulang halaman dan coba kembali.');
    }
}

function admin_url(string $path = ''): string
{
    return $path === '' ? 'index.php' : $path;
}
