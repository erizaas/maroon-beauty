<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page_title = 'Kontak — Maroon Beauty Company';
$active_nav = 'contact';

$form_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    // demo: tidak kirim email, cuma tampil notifikasi
    $form_success = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header compact">
  <div class="container position-relative">
    <p class="breadcrumb-mb mb-3"><a href="index.php">Home</a> &nbsp;/&nbsp; <span style="color:var(--rose-gold);">Kontak</span></p>
    <h1 class="font-display" style="font-size: clamp(2.25rem, 4vw, 3.5rem); font-weight:400; line-height:1.1;">
      Kami siap <em style="color:var(--rose-gold);">mendengar</em> dari Anda
    </h1>
    <p class="mt-3" style="color:#6B5F54; max-width:560px; font-size:1.05rem;">
      Concierge kecantikan, pertanyaan grosir, atau media — tim kami membalas paling lambat 1 hari kerja.
    </p>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-bottom:6rem;">
  <div class="container">
    <?php if ($form_success) : ?>
      <div class="alert alert-success border-0 rounded-4 shadow-sm mb-5" role="alert">
        <strong>Terima kasih.</strong> Pesan Anda sudah kami terima .
      </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="contact-card h-100">
          <div class="contact-icon mb-3"><i class="fa-solid fa-location-dot"></i></div>
          <h5 class="font-display mb-2" style="font-size:1.35rem;">Alamat</h5>
          <p class="mb-0" style="color:#6B5F54; line-height:1.7;">Maroon Beauty Atelier<br/>Jl. Pakuan, Tegallega<br/>Bogor Tengah, Kota Bogor 16143<br/>Indonesia</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-card h-100">
          <div class="contact-icon mb-3"><i class="fa-solid fa-phone"></i></div>
          <h5 class="font-display mb-2" style="font-size:1.35rem;">Telepon</h5>
          <p class="mb-1" style="color:#6B5F54;">+62 21 555 0142</p>
          <small class="text-muted">Sen–Sab, 09.00–18.00 WIB</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-card h-100">
          <div class="contact-icon mb-3"><i class="fa-solid fa-envelope"></i></div>
          <h5 class="font-display mb-2" style="font-size:1.35rem;">Email</h5>
          <p class="mb-0"><a href="mailto:hello@maroonbeauty.co" style="color:var(--rose-gold); text-decoration:none;">hello@maroonbeauty.co</a></p>
          <small class="text-muted">Media: press@maroonbeauty.co</small>
        </div>
      </div>
    </div>

    <div class="row g-5 align-items-start">
      <div class="col-lg-6">
        <p class="section-eyebrow mb-2">Formulir</p>
        <h2 class="section-title mb-4">Hubungi <em>kami</em></h2>
        <form method="post" action="contact.php" class="d-flex flex-column gap-3">
          <input type="hidden" name="contact_submit" value="1" />
          <div>
            <label class="form-label small text-uppercase" style="letter-spacing:0.15em;">Nama lengkap</label>
            <input type="text" name="name" class="form-control form-control-mb" required placeholder="Nama Anda" />
          </div>
          <div>
            <label class="form-label small text-uppercase" style="letter-spacing:0.15em;">Email</label>
            <input type="email" name="email" class="form-control form-control-mb" required placeholder="nama@email.com" />
          </div>
          <div>
            <label class="form-label small text-uppercase" style="letter-spacing:0.15em;">Topik</label>
            <select name="subject" class="form-select form-control-mb">
              <option>Pertanyaan umum</option>
              <option>Pesanan &amp; pengiriman</option>
              <option>Grosir / B2B</option>
              <option>Media &amp; kolaborasi</option>
            </select>
          </div>
          <div>
            <label class="form-label small text-uppercase" style="letter-spacing:0.15em;">Pesan</label>
            <textarea name="message" rows="5" class="form-control form-control-mb" required placeholder="Tulis pesan Anda di sini"></textarea>
          </div>
          <button type="submit" class="btn-rose align-self-start">Kirim pesan</button>
        </form>
      </div>
      <div class="col-lg-6">
        <div class="rounded-4 overflow-hidden border border-line shadow-sm" style="min-height:320px; background:var(--soft-gray);">
          <iframe title="Peta" src="https://www.openstreetmap.org/export/embed.html?bbox=106.795%2C-6.603%2C106.817%2C-6.587&amp;layer=mapnik" style="width:100%; height:420px; border:0;"></iframe>
        </div>
        <p class="small text-muted mt-2 mb-0">Peta lokasi (OpenStreetMap).</p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
