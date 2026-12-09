<?php
require_once __DIR__ . '/../../includes/admin.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM contact_messages WHERE id = :id');
$stmt->execute(['id' => $id ?: 0]);
$message = $stmt->fetch();
if (!$message) { http_response_code(404); exit('Pesan tidak ditemukan.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_admin_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'status') {
        $status = (string) ($_POST['status'] ?? '');
        if (!in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) { http_response_code(400); exit('Status tidak valid.'); }
        $update = db()->prepare('UPDATE contact_messages SET status = :status WHERE id = :id');
        $update->execute(['status' => $status, 'id' => $id]);
    } elseif ($action === 'delete') {
        $delete = db()->prepare('DELETE FROM contact_messages WHERE id = :id');
        $delete->execute(['id' => $id]);
        header('Location: index.php'); exit;
    }
    header('Location: show.php?id=' . (int) $id); exit;
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Detail Pesan</title><link rel="stylesheet" href="../../assets/site.css"><link rel="stylesheet" href="../admin.css"></head><body class="admin-body"><main class="admin-wrap"><h1>Detail Pesan #<?= (int) $message['id'] ?></h1><nav class="admin-nav"><a href="index.php">← Kembali ke daftar</a><a href="../index.php">Dashboard</a></nav><section class="admin-card"><p><strong>Nama:</strong> <?= e($message['name']) ?></p><p><strong>Email:</strong> <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a></p><p><strong>Subjek:</strong> <?= e($message['subject']) ?></p><p><strong>Tanggal:</strong> <?= e($message['created_at']) ?></p><h2>Isi pesan</h2><p><?= nl2br(e($message['message'])) ?></p><form class="admin-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="status"><label for="status">Status pesan</label><select id="status" name="status"><?php foreach (['Baru','Diproses','Selesai'] as $status): ?><option value="<?= e($status) ?>" <?= $message['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option><?php endforeach; ?></select><button class="button" type="submit">Simpan status</button></form><hr><form method="post" onsubmit="return confirm('Hapus pesan ini secara permanen?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><button class="button" type="submit">Hapus pesan</button></form></section></main></body></html>
