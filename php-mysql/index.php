<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Dari Ide Menjadi Aplikasi';
$currentPage = 'home';
require __DIR__ . '/includes/header.php';
?>
<main id="main">
  <section class="hero section-shell">
    <div class="hero-copy">
      <span class="eyebrow">DIGITAL PRODUCT STUDIO</span>
      <h1>Dari ide sederhana,<br><span class="gradient-text">menjadi solusi digital.</span></h1>
      <p class="lead">Kami membantu UMKM, mahasiswa, dan startup membangun website, aplikasi mobile, serta solusi AI/ML yang berguna dan mudah dikembangkan.</p>
      <div class="hero-actions"><a class="button" href="contact.php">Mulai konsultasi <span aria-hidden="true">↗</span></a><a class="button button-ghost" href="about.php">Kenali Daydev</a></div>
      <p class="hero-note">Diskusikan kebutuhan dan ide proyek Anda bersama kami.</p>
    </div>
    <div class="hero-visual" aria-label="Ilustrasi kode dan pengembangan digital"><div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div><div class="code-card"><div class="code-dots"><i></i><i></i><i></i></div><code><span>const</span> idea = <b>"your vision"</b>;<br><span>build</span>(idea);<br><em>// make it real</em></code><div class="code-status"><span></span> ready_to_build</div></div><div class="floating-tag tag-top">✳ Creative</div><div class="floating-tag tag-bottom">⌘ Technology</div></div>
  </section>
  <section class="section section-muted" id="capabilities">
    <div class="section-shell">
      <div class="section-heading"><span class="eyebrow">WHAT WE DO</span><h2>Teknologi yang menjawab kebutuhan.</h2><p>Kami fokus pada solusi yang tepat guna, bukan sekadar mengikuti tren.</p></div>
      <div class="card-grid">
        <article class="service-card"><div class="service-icon">⌘</div><h3>Web Development</h3><p>Website bisnis, landing page, dashboard, dan aplikasi web yang responsif.</p></article>
        <article class="service-card"><div class="service-icon">▣</div><h3>Mobile Apps</h3><p>Aplikasi mobile untuk mendukung aktivitas dan layanan bisnis Anda.</p></article>
        <article class="service-card"><div class="service-icon">✳</div><h3>AI &amp; Machine Learning</h3><p>Eksplorasi computer vision, otomasi, dan integrasi kecerdasan buatan.</p></article>
      </div>
    </div>
  </section>
  <section class="section section-shell cta-section"><div><span class="eyebrow">HAVE AN IDEA?</span><h2>Mari wujudkan ide Anda.</h2><p>Ceritakan kebutuhan proyek Anda. Kita mulai dari diskusi sederhana.</p></div><a class="button" href="contact.php">Hubungi kami ↗</a></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
