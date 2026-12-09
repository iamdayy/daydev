<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Kontak';
$currentPage = 'contact';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $token)) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.';
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($name === '' || mb_strlen($name) > 120) $errors[] = 'Nama wajib diisi (maksimal 120 karakter).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) $errors[] = 'Alamat email tidak valid.';
    if ($subject === '' || mb_strlen($subject) > 180) $errors[] = 'Subjek wajib diisi (maksimal 180 karakter).';
    if ($message === '' || mb_strlen($message) > 5000) $errors[] = 'Pesan wajib diisi (maksimal 5.000 karakter).';

    if (!$errors) {
        try {
            $statement = db()->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)');
            $statement->execute(['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message]);
            $success = true;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (Throwable $exception) {
            $errors[] = 'Pesan belum dapat disimpan. Pastikan konfigurasi database sudah benar.';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="page-hero section-shell"><span class="eyebrow">GET IN TOUCH</span><h1>Mari bicarakan<br><span class="gradient-text">ide Anda.</span></h1><p class="lead">Ceritakan kebutuhan atau rencana proyek Anda. Kami akan menghubungi Anda kembali.</p></section>
  <section class="section section-muted"><div class="section-shell contact-layout">
    <div class="contact-copy"><span class="eyebrow">CONTACT DETAILS</span><h2>Mulai dari percakapan.</h2><p>Gunakan formulir ini untuk mengirim pertanyaan atau konsultasi. Pesan akan disimpan ke database agar dapat ditindaklanjuti.</p><p><strong>Email</strong><br><?= e(setting('contact_email', 'hello@daydev.studio')) ?></p><p><strong>Instagram</strong><br><a href="<?= e(setting('instagram_url', 'https://instagram.com/')) ?>" target="_blank" rel="noopener noreferrer">Kunjungi profil Instagram ↗</a></p></div>
    <div class="contact-form-wrap">
      <?php if ($success): ?><div class="notice notice-success" role="status">Terima kasih! Pesan Anda berhasil disimpan.</div><?php endif; ?>
      <?php if ($errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <form class="contact-form" method="post" action="contact.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label for="name">Nama</label><input id="name" name="name" type="text" maxlength="120" required value="<?= e($_POST['name'] ?? '') ?>">
        <label for="email">Email</label><input id="email" name="email" type="email" maxlength="190" required value="<?= e($_POST['email'] ?? '') ?>">
        <label for="subject">Subjek</label><input id="subject" name="subject" type="text" maxlength="180" required value="<?= e($_POST['subject'] ?? '') ?>">
        <label for="message">Ceritakan kebutuhan Anda</label><textarea id="message" name="message" rows="5" maxlength="5000" required><?= e($_POST['message'] ?? '') ?></textarea>
        <button class="button" type="submit">Kirim pesan ↗</button>
      </form>
    </div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
