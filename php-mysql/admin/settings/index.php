<?php
require_once __DIR__ . '/../../includes/admin.php';
require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_admin_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $key = trim((string) ($_POST['setting_key'] ?? ''));
    $value = trim((string) ($_POST['setting_value'] ?? ''));
    if ($action === 'delete') {
        $stmt = db()->prepare('DELETE FROM site_settings WHERE setting_key = :key');
        $stmt->execute(['key' => $key]);
    } elseif (in_array($action, ['save','add'], true)) {
        if (!preg_match('/^[a-z][a-z0-9_]{1,99}$/', $key) || $value === '') {
            $error = 'Key harus berupa huruf kecil, angka, atau underscore; nilai tidak boleh kosong.';
        } else {
            if ($key === 'instagram_url' && !filter_var($value, FILTER_VALIDATE_URL)) $error = 'URL Instagram tidak valid.';
            if ($key === 'contact_email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) $error = 'Email kontak tidak valid.';
            if ($error === '') {
                $stmt = db()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
                $stmt->execute(['key' => $key, 'value' => $value]);
            }
        }
    }
    if ($error === '') { header('Location: index.php'); exit; }
}
$settings = db()->query('SELECT setting_key, setting_value FROM site_settings ORDER BY setting_key')->fetchAll();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pengaturan Website</title><link rel="stylesheet" href="../../assets/site.css"><link rel="stylesheet" href="../admin.css"></head><body class="admin-body"><main class="admin-wrap"><h1>Pengaturan Website</h1><nav class="admin-nav"><a href="../index.php">Dashboard</a><a href="../messages/index.php">Pesan Kontak</a></nav><?php if ($error): ?><p class="admin-error"><?= e($error) ?></p><?php endif; ?><section class="admin-card"><h2>Tambah / ubah pengaturan</h2><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><label for="setting_key">Key</label><input id="setting_key" name="setting_key" placeholder="contoh: site_name" pattern="[a-z][a-z0-9_]{1,99}" required><label for="setting_value">Nilai</label><textarea id="setting_value" name="setting_value" required></textarea><button class="button" type="submit">Tambah / simpan</button></form></section><section class="admin-card"><h2>Daftar pengaturan</h2><?php if (!$settings): ?><p>Belum ada pengaturan.</p><?php else: ?><table class="admin-table"><thead><tr><th>Key</th><th>Nilai</th><th>Aksi</th></tr></thead><tbody><?php foreach ($settings as $item): ?><tr><td><?= e($item['setting_key']) ?></td><td><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save"><input type="hidden" name="setting_key" value="<?= e($item['setting_key']) ?>"><textarea name="setting_value" required><?= e($item['setting_value']) ?></textarea><button class="button button-small" type="submit">Simpan</button></form></td><td><form method="post" onsubmit="return confirm('Hapus pengaturan ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="setting_key" value="<?= e($item['setting_key']) ?>"><button class="button button-small" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table><?php endif; ?></section></main></body></html>
