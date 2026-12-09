<?php
require_once __DIR__ . '/../includes/admin.php';
if (admin_logged_in()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_admin_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id, name, email, password_hash FROM admins WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: index.php');
        exit;
    }
    $error = 'Email atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin — Daydev</title><link rel="stylesheet" href="../assets/site.css"><link rel="stylesheet" href="admin.css"></head><body><main class="admin-login"><section class="admin-panel"><a class="brand" href="../index.php"><span class="brand-mark">d</span><span>daydev<span class="brand-dot">.</span></span></a><h1>Login Admin</h1><p>Masuk untuk mengelola pesan dan pengaturan website.</p><?php if ($error): ?><p class="admin-error" role="alert"><?= e($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="username"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"><button class="button" type="submit">Masuk</button></form><a href="../index.php">← Kembali ke website</a></section></main></body></html>
