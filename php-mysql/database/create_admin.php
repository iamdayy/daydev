<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Script ini hanya boleh dijalankan melalui CLI.\n");
}

$name = trim((string) readline('Nama admin: '));
$email = trim((string) readline('Email admin: '));
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Nama atau email tidak valid.\n");
    exit(1);
}

echo 'Password admin: ';
if (PHP_OS_FAMILY !== 'Windows') {
    shell_exec('stty -echo');
}
$password = (string) fgets(STDIN);
if (PHP_OS_FAMILY !== 'Windows') {
    shell_exec('stty echo');
    echo PHP_EOL;
}
$password = trim($password);
if (strlen($password) < 12) {
    fwrite(STDERR, "Password minimal 12 karakter.\n");
    exit(1);
}

$stmt = db()->prepare('INSERT INTO admins (name, email, password_hash) VALUES (:name, :email, :hash)');
$stmt->execute(['name' => $name, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT)]);
echo "Admin berhasil dibuat: {$email}\n";
