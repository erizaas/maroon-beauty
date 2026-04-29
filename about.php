<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page_title = 'About Us — Maroon Beauty Company';
$active_nav = 'about';

$stat_products = 0;
$res_count = mysqli_query($conn, 'SELECT COUNT(*) AS c FROM products');
if ($res_count) {
    $row_c = mysqli_fetch_assoc($res_count);
    $stat_products = (int) $row_c['c'];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
  <div class="container position-relative">
    <p class="breadcrumb-mb mb-3"><a href="index.php">Home</a> &nbsp;/&nbsp; <span style="color:var(--rose-gold);">About Us</span></p>
    <div class="row align-items-end g-4">
      <div class="col-lg-8">
        <h1 class="font-display" style="font-size: clamp(2.5rem, 5.5vw, 5rem); font-weight:400; line-height:1; letter-spacing:-0.02em;">
          Born in Indonesia.<br/>
          Crafted with <em style="color:var(--rose-gold);">intention</em>.
        </h1>
      </div>
      <div class="col-lg-4">
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.7;">
          Since 2018, Maroon Beauty has been redefining what luxury means in Indonesian beauty — through botanical science, sustainable craft, and rituals made for every woman.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="position-relative">
          <img src="https://images.pexels.com/photos/3737621/pexels-photo-3737621.jpeg?auto=compress&cs=tinysrgb&w=1200" class="img-fluid rounded-4 shadow-lg" alt="Maroon Beauty Studio" style="border-radius: 280px 280px 30px 30px !important;" />
          <div class="position-absolute" style="bottom:-30px; right:-20px; background:#fff; padding:1.5rem 2rem; border-radius:18px; box-shadow:0 30px 60px rgba(74,63,53,0.15);">
            <div class="font-display" style="font-size:2.5rem; color:var(--rose-gold); line-height:1;">2018</div>
            <small style="color:#6B5F54;">Founded in<br/>Jakarta, Indonesia</small>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <p class="section-eyebrow mb-3">Company Profile</p>
        <h2 class="section-title mb-4">A house of <em>modern</em> beauty rituals.</h2>
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.8; margin-bottom:1.25rem;">
          Maroon Beauty Company is a homegrown Indonesian beauty house founded on the belief that luxury skincare should celebrate, not erase, what makes each of us unique. We blend dermatologist-grade science with the wisdom of traditional Nusantara botanicals — turmeric, rice ferment, kemiri oil, and damask rose — to create formulas that work in harmony with Asian skin.
        </p>
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.8; margin-bottom:2rem;">
          From our atelier in South Jakarta, a small team of chemists, beauty editors, and creative artisans craft each product as if it were our own. Today, Maroon is loved by over <strong style="color:var(--dark-brown);">50,000 customers</strong> across Indonesia and Southeast Asia.
        </p>
        <a href="products.php" class="btn-rose">Explore Our Products</a>
      </div>
    </div>
  </div>
</section>

<section class="py-5 bg-nude">
  <div class="container">
    <div class="row g-4">
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">50K+</div><small style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:#6B5F54;">Happy Customers</small></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number"><?php echo (int) $stat_products; ?></div><small style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:#6B5F54;">Products in Catalog</small></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">12</div><small style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:#6B5F54;">Beauty Awards</small></div></div>
      <div class="col-6 col-md-3"><div class="stat-card"><div class="stat-number">4.9</div><small style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:#6B5F54;">Avg. Rating</small></div></div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">Our Purpose</p>
      <h2 class="section-title">Vision &amp; <em>Mission</em></h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="vm-card">
          <div class="vm-icon"><i class="fa-solid fa-eye"></i></div>
          <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; color:var(--rose-gold); font-weight:600;">Vision</small>
          <h3 class="font-display mt-2 mb-3" style="font-size:1.85rem; font-weight:500;">Where every woman finds her radiance</h3>
          <p style="color:#6B5F54; line-height:1.8; font-size:1rem;">
            To become Southeast Asia's most-loved house of conscious luxury beauty — a brand that empowers women to celebrate their natural radiance through formulas crafted with care, science, and respect for the earth.
          </p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="vm-card">
          <div class="vm-icon"><i class="fa-solid fa-bullseye"></i></div>
          <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; color:var(--rose-gold); font-weight:600;">Mission</small>
          <h3 class="font-display mt-2 mb-3" style="font-size:1.85rem; font-weight:500;">Ritual, redefined for modern beauty</h3>
          <ul class="list-unstyled" style="color:#6B5F54; line-height:1.7; font-size:0.98rem;">
            <li class="mb-2"><i class="fa-solid fa-circle-check me-2" style="color:var(--rose-gold);"></i>Develop clinically proven formulas tailored for Asian skin.</li>
            <li class="mb-2"><i class="fa-solid fa-circle-check me-2" style="color:var(--rose-gold);"></i>Source ingredients ethically from Indonesian farms.</li>
            <li class="mb-2"><i class="fa-solid fa-circle-check me-2" style="color:var(--rose-gold);"></i>Champion sustainable, recyclable luxury packaging.</li>
            <li><i class="fa-solid fa-circle-check me-2" style="color:var(--rose-gold);"></i>Deliver beauty without compromise — cruelty-free, always.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7 bg-soft" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-5">
        <p class="section-eyebrow mb-2">Our Story</p>
        <h2 class="section-title mb-4">From a single <em>serum</em><br/>to a house of beauty.</h2>
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.8;">
          Maroon began in 2018 as a passion project by founder <strong style="color:var(--dark-brown);">Aretha Chandrawinata</strong> — a former dermatology researcher who couldn't find a luxury serum that respected both Indonesian skin and Indonesian craft.
        </p>
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.8;">
          What began in a small kitchen in Menteng has grown into a cult-loved beauty house — but our soul has never left that first batch of rose-infused serum.
        </p>
        <img src="https://images.pexels.com/photos/6621464/pexels-photo-6621464.jpeg?auto=compress&cs=tinysrgb&w=800" class="img-fluid rounded-4 mt-3 shadow" alt="Maroon origin" />
      </div>
      <div class="col-lg-7">
        <div class="timeline">
          <?php
          $milestones = [
              ['2018', 'The First Batch', 'Aretha hand-blends the first 200 bottles of Rose Glow Serum in her Menteng apartment. They sell out in 48 hours via Instagram.'],
              ['2020', 'A House Is Born', 'Maroon Beauty Company is officially incorporated. We launch our flagship Skincare Edit and open our first atelier in Kemang, South Jakarta.'],
              ['2022', 'Cosmetics & Recognition', 'Our Velvet Lip Tint launches and becomes the #1 best-selling lip product on Sociolla. Featured in Vogue Singapore as Indonesia\'s quiet luxury answer.'],
              ['2024', 'Going Regional', 'Maroon launches in Singapore, Malaysia, and the Philippines. We win Allure Best of Beauty for Pearl Eye Cream.'],
              ['2026', 'A New Era', 'We launch our first fragrance, Maroon Noir, and reach 50,000 loyal customers across Southeast Asia.'],
          ];
          foreach ($milestones as $m) :
              ?>
          <div class="timeline-item">
            <span class="timeline-dot"></span>
            <div class="timeline-year"><?php echo h($m[0]); ?></div>
            <h5 class="font-display mt-1 mb-2" style="font-size:1.5rem;"><?php echo h($m[1]); ?></h5>
            <p style="color:#6B5F54; line-height:1.7;"><?php echo h($m[2]); ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">What We Stand For</p>
      <h2 class="section-title">Our <em>core</em> values</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-flask-vial" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">01</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Science First</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">Every formula is dermatologist-tested, clinically backed, and refined through countless iterations until it performs flawlessly.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-leaf" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">02</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Sustainable Sourcing</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">We partner directly with Indonesian farms, paying fair-trade premiums for botanicals harvested with respect for the land.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-rabbit" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">03</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Cruelty-Free Always</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">Certified vegan and never tested on animals. Beauty should never come at the cost of compassion.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-recycle" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">04</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Conscious Packaging</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">Heirloom-quality recyclable glass and FSC-certified paper. Our packaging is designed to be kept, not discarded.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-heart" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">05</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Inclusive Beauty</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">From fair to deep, we craft shades and formulas that celebrate the full spectrum of Indonesian and Asian skin.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="value-card">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <i class="fa-solid fa-gem" style="font-size:1.75rem; color:var(--rose-gold);"></i><span class="value-num">06</span>
          </div>
          <h5 class="font-display mb-2" style="font-size:1.45rem; font-weight:500;">Quiet Luxury</h5>
          <p style="color:#6B5F54; line-height:1.7; font-size:0.95rem; margin-bottom:0;">We believe true luxury whispers, not shouts. Subtle craft, elegant restraint, and timeless beauty over fleeting trends.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7 bg-nude" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <p class="section-eyebrow mb-2">Why Choose Maroon</p>
        <h2 class="section-title mb-4">Beauty that <em>delivers</em>, beauty you can <em>trust</em>.</h2>
        <p style="color:#6B5F54; font-size:1.05rem; line-height:1.8; margin-bottom:2rem;">
          When you choose Maroon, you choose more than a product — you choose a philosophy. One that prioritizes substance over spectacle, science over hype, and you, always.
        </p>
        <div class="row g-4">
          <div class="col-sm-6">
            <div class="d-flex gap-3">
              <i class="fa-solid fa-shield-check fa-2x" style="color:var(--rose-gold);"></i>
              <div><strong style="color:var(--dark-brown); display:block; margin-bottom:0.25rem;">BPOM Certified</strong><small style="color:#6B5F54;">Every product is certified by BPOM Indonesia.</small></div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-3">
              <i class="fa-solid fa-truck-fast fa-2x" style="color:var(--rose-gold);"></i>
              <div><strong style="color:var(--dark-brown); display:block; margin-bottom:0.25rem;">Fast Delivery</strong><small style="color:#6B5F54;">Same-day in Jakarta, 1–3 days nationwide.</small></div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-3">
              <i class="fa-solid fa-rotate-left fa-2x" style="color:var(--rose-gold);"></i>
              <div><strong style="color:var(--dark-brown); display:block; margin-bottom:0.25rem;">30-Day Returns</strong><small style="color:#6B5F54;">Not in love? Return for a full refund, no questions.</small></div>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="d-flex gap-3">
              <i class="fa-solid fa-headset fa-2x" style="color:var(--rose-gold);"></i>
              <div><strong style="color:var(--dark-brown); display:block; margin-bottom:0.25rem;">Beauty Concierge</strong><small style="color:#6B5F54;">Personalized advice from our in-house experts.</small></div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6"><img src="https://images.pexels.com/photos/3785163/pexels-photo-3785163.jpeg?auto=compress&cs=tinysrgb&w=600" class="img-fluid rounded-4 shadow-sm" alt="Lab" /></div>
          <div class="col-6"><img src="https://images.pexels.com/photos/3785147/pexels-photo-3785147.jpeg?auto=compress&cs=tinysrgb&w=600" class="img-fluid rounded-4 shadow-sm" style="margin-top:2rem;" alt="Product" /></div>
          <div class="col-6"><img src="https://images.pexels.com/photos/3373735/pexels-photo-3373735.jpeg?auto=compress&cs=tinysrgb&w=600" class="img-fluid rounded-4 shadow-sm" alt="Lipstick" /></div>
          <div class="col-6"><img src="https://images.pexels.com/photos/4041391/pexels-photo-4041391.jpeg?auto=compress&cs=tinysrgb&w=600" class="img-fluid rounded-4 shadow-sm" style="margin-top:2rem;" alt="Cosmetics" /></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">The People Behind Maroon</p>
      <h2 class="section-title">Meet our <em>artisans</em></h2>
    </div>
    <div class="row g-4">
      <?php
      $team = [
          ['Aretha Chandrawinata', 'Founder & CEO', 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=400'],
          ['Dr. Larasati Wijaya', 'Chief Chemist', 'https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg?auto=compress&cs=tinysrgb&w=400'],
          ['Bianca Setiawan', 'Creative Director', 'https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg?auto=compress&cs=tinysrgb&w=400'],
          ['Maya Pratiwi', 'Beauty Concierge Lead', 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=400'],
      ];
      foreach ($team as $t) :
          ?>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <div class="team-img-wrap">
            <img src="<?php echo h($t[2]); ?>" alt="<?php echo h($t[0]); ?>" />
            <div class="team-socials">
              <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
            </div>
          </div>
          <h6 class="font-display mb-1" style="font-size:1.2rem;"><?php echo h($t[0]); ?></h6>
          <small style="color:#9A8E83; letter-spacing:0.1em; text-transform:uppercase; font-size:0.7rem;"><?php echo h($t[1]); ?></small>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-section py-5 py-lg-7" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container position-relative text-center">
    <p style="font-size:0.7rem; letter-spacing:0.4em; text-transform:uppercase; color:var(--rose-gold); font-weight:600;" class="mb-3">Begin Your Ritual</p>
    <h2 class="font-display mx-auto" style="font-size: clamp(2rem, 4vw, 3.5rem); font-weight:400; line-height:1.1; max-width: 800px;">
      Discover the radiance that <em style="color:var(--rose-gold);">Maroon</em> was made for.
    </h2>
    <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
      <a href="products.php" class="btn-rose">Shop Collection</a>
      <a href="contact.php" class="btn-rose" style="background:transparent; border-color:#fff;">Contact Us</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
