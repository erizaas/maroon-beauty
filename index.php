<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page_title = 'Maroon Beauty Company — Luxury Skincare & Cosmetics';
$active_nav = 'home';

// produk unggulan: 4 terbaru
$sql_featured = 'SELECT id, product_name, category, price, stock, description, image FROM products ORDER BY created_at DESC LIMIT 4';
$result_featured = mysqli_query($conn, $sql_featured);
$featured_products = [];
if ($result_featured) {
    while ($row = mysqli_fetch_assoc($result_featured)) {
        $featured_products[] = $row;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
  <div class="container py-5 py-lg-0" style="min-height: 88vh; display:flex; align-items:center;">
    <div class="row align-items-center g-5 w-100">
      <div class="col-lg-6 reveal">
        <p class="hero-eyebrow mb-3"><i class="fa-solid fa-sparkles me-2"></i>The 2026 Edit · New Arrivals</p>
        <h1 class="hero-headline mb-4">
          Where <em>radiance</em><br/>
          meets ritual.
        </h1>
        <p class="lead mb-4" style="max-width: 480px; color:#6B5F54; font-weight: 300; font-size: 1.05rem;">
          A curation of premium skincare and cosmetics — formulated with botanical actives, crafted for skin that tells a story.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="products.php" class="btn-rose">Shop Collection <i class="fa-solid fa-arrow-right ms-2"></i></a>
          <a href="about.php" class="btn-outline-rose">Our Story</a>
        </div>
        <div class="d-flex align-items-center gap-4 mt-5 reveal delay-2">
          <div class="d-flex" style="margin-left: 0;">
            <div style="width:42px;height:42px;border-radius:999px;border:2px solid #fff;background:#E8C9C2;"></div>
            <div style="width:42px;height:42px;border-radius:999px;border:2px solid #fff;background:#D4A88E;margin-left:-12px;"></div>
            <div style="width:42px;height:42px;border-radius:999px;border:2px solid #fff;background:#B76E79;margin-left:-12px;"></div>
            <div style="width:42px;height:42px;border-radius:999px;border:2px solid #fff;background:#8B5A4D;margin-left:-12px;"></div>
          </div>
          <div>
            <div class="stars mb-1"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            <small style="color:#6B5F54;">Loved by <strong style="color:var(--dark-brown);">50,000+</strong> beauty enthusiasts</small>
          </div>
        </div>
      </div>
      <div class="col-lg-6 reveal delay-1">
        <div class="hero-image-wrap mx-auto" style="max-width: 480px;">
          <img src="https://images.pexels.com/photos/3785147/pexels-photo-3785147.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Maroon Beauty Hero" />
          <div class="position-absolute" style="top: 18%; left: -8%; background:#fff; padding: 0.85rem 1.25rem; border-radius: 14px; box-shadow: 0 20px 40px rgba(74,63,53,0.12); z-index:2;">
            <div class="d-flex align-items-center gap-2">
              <div style="width:42px;height:42px;border-radius:10px;background:var(--blush); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-droplet" style="color:var(--rose-gold);"></i></div>
              <div>
                <small style="font-size:0.7rem; color:#6B5F54; text-transform:uppercase; letter-spacing:0.15em;">Hydration</small>
                <div style="font-weight:600; font-size:0.9rem;">+98%</div>
              </div>
            </div>
          </div>
          <div class="position-absolute" style="bottom: 12%; right: -8%; background:#fff; padding: 0.85rem 1.25rem; border-radius: 14px; box-shadow: 0 20px 40px rgba(74,63,53,0.12); z-index:2;">
            <div class="d-flex align-items-center gap-2">
              <div style="width:42px;height:42px;border-radius:10px;background:var(--nude); display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-leaf" style="color:var(--rose-gold);"></i></div>
              <div>
                <small style="font-size:0.7rem; color:#6B5F54; text-transform:uppercase; letter-spacing:0.15em;">100% Vegan</small>
                <div style="font-weight:600; font-size:0.9rem;">Cruelty-Free</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-4 border-bottom border-line">
  <div class="container">
    <p class="text-center mb-3" style="font-size:0.7rem; letter-spacing:0.4em; text-transform:uppercase; color:#9A8E83;">As Featured In</p>
    <div class="row align-items-center justify-content-center gx-5 gy-3 text-center">
      <div class="col-6 col-md-2"><span class="press-logo">Vogue</span></div>
      <div class="col-6 col-md-2"><span class="press-logo" style="font-style:italic;">ELLE</span></div>
      <div class="col-6 col-md-2"><span class="press-logo">Harper's</span></div>
      <div class="col-6 col-md-2"><span class="press-logo" style="font-weight:700;">Cosmopolitan</span></div>
      <div class="col-6 col-md-2"><span class="press-logo" style="letter-spacing:0.2em;">ALLURE</span></div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">Shop By Category</p>
      <h2 class="section-title">Crafted for every <em>ritual</em></h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <a href="products.php?category=Skincare" class="promo-card text-decoration-none" style="background-image: url('https://images.pexels.com/photos/4465124/pexels-photo-4465124.jpeg?auto=compress&cs=tinysrgb&w=800');">
          <div>
            <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; opacity:0.9;">Skincare</small>
            <h3 class="font-display text-white" style="font-size:1.6rem; margin-top:0.25rem; margin-bottom:0.5rem;">Glow Essentials</h3>
            <span class="text-white" style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">Shop Now <i class="fa-solid fa-arrow-right ms-1"></i></span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-3">
        <a href="products.php?category=Face" class="promo-card text-decoration-none" style="background-image: url('https://images.pexels.com/photos/4041391/pexels-photo-4041391.jpeg?auto=compress&cs=tinysrgb&w=800');">
          <div>
            <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; opacity:0.9;">Cosmetics</small>
            <h3 class="font-display text-white" style="font-size:1.6rem; margin-top:0.25rem; margin-bottom:0.5rem;">Lip Couture</h3>
            <span class="text-white" style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">Shop Now <i class="fa-solid fa-arrow-right ms-1"></i></span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-3">
        <a href="products.php?category=Fragrance" class="promo-card text-decoration-none" style="background-image: url('https://images.pexels.com/photos/12456273/pexels-photo-12456273.jpeg?auto=compress&cs=tinysrgb&w=800');">
          <div>
            <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; opacity:0.9;">Fragrance</small>
            <h3 class="font-display text-white" style="font-size:1.6rem; margin-top:0.25rem; margin-bottom:0.5rem;">Signature Scents</h3>
            <span class="text-white" style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">Shop Now <i class="fa-solid fa-arrow-right ms-1"></i></span>
          </div>
        </a>
      </div>
      <div class="col-md-6 col-lg-3">
        <a href="products.php?category=Body" class="promo-card text-decoration-none" style="background-image: url('https://images.pexels.com/photos/3737594/pexels-photo-3737594.jpeg?auto=compress&cs=tinysrgb&w=800');">
          <div>
            <small style="font-size:0.7rem; letter-spacing:0.3em; text-transform:uppercase; opacity:0.9;">Body</small>
            <h3 class="font-display text-white" style="font-size:1.6rem; margin-top:0.25rem; margin-bottom:0.5rem;">Botanical Care</h3>
            <span class="text-white" style="font-size:0.8rem; letter-spacing:0.15em; text-transform:uppercase;">Shop Now <i class="fa-solid fa-arrow-right ms-1"></i></span>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products (dynamic dari database) -->
<section class="py-5 py-lg-7 bg-soft" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container">
    <div class="row align-items-end mb-5">
      <div class="col-md-8">
        <p class="section-eyebrow mb-2">Featured Products</p>
        <h2 class="section-title">The <em>Maroon</em> edit</h2>
      </div>
      <div class="col-md-4 text-md-end">
        <a href="products.php" style="color:var(--rose-gold); font-size:0.8rem; letter-spacing:0.2em; text-transform:uppercase; font-weight:600; text-decoration:none;">View All <i class="fa-solid fa-arrow-right ms-2"></i></a>
      </div>
    </div>

    <div class="row g-4">
      <?php if (count($featured_products) === 0) : ?>
        <div class="col-12 text-center py-5">
          <p style="color:#6B5F54;">Belum ada produk. <a href="admin/add_product.php">Tambah lewat halaman admin</a>.</p>
        </div>
      <?php else : ?>
        <?php foreach ($featured_products as $i => $p) :
            $img = url_gambar($p['image'], false);
            $is_new = ($i === 0);
            ?>
        <div class="col-6 col-lg-3">
          <div class="product-card" id="product-<?php echo (int) $p['id']; ?>">
            <div class="product-img-wrap">
              <?php if ($is_new) : ?><span class="product-tag new">New</span><?php endif; ?>
              <span class="product-wishlist" role="button" tabindex="0"><i class="fa-regular fa-heart"></i></span>
              <img src="<?php echo h($img); ?>" alt="<?php echo h($p['product_name']); ?>" />
              <a href="product_detail.php?id=<?php echo (int) $p['id']; ?>" class="product-quickview text-decoration-none text-white d-block">Quick View</a>
            </div>
            <div class="p-3">
              <small style="font-size:0.7rem; letter-spacing:0.2em; text-transform:uppercase; color:#9A8E83;"><?php echo h($p['category']); ?></small>
              <h5 class="font-display mt-1 mb-1" style="font-size:1.25rem; font-weight:500;"><?php echo h($p['product_name']); ?></h5>
              <div class="stars mb-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
              <div class="d-flex justify-content-between align-items-center">
                <strong style="color:var(--rose-gold); font-size:1.1rem;"><?php echo h(format_rp($p['price'])); ?></strong>
                <a href="product_detail.php?id=<?php echo (int) $p['id']; ?>" class="btn btn-sm d-inline-flex align-items-center justify-content-center p-0" style="background:var(--dark-brown); color:#fff; border-radius:999px; width:36px; height:36px;"><i class="fa-solid fa-plus"></i></a>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 order-lg-2">
        <p class="section-eyebrow mb-2">Best Seller</p>
        <h2 class="section-title mb-4">A drop of <em>luminosity</em> for every skin story.</h2>
        <p class="mb-4" style="color:#6B5F54; font-size:1.05rem; line-height:1.7;">
          Our award-winning Rose Glow Serum, infused with damask rose extract and 5% niacinamide, has become Indonesia's most-loved luxury serum — beloved by dermatologists and beauty editors alike.
        </p>
        <ul class="list-unstyled mb-4">
          <li class="mb-3"><i class="fa-solid fa-check me-3" style="color:var(--rose-gold);"></i><span style="color:#4A3F35;">Reduces visible pores in 14 days</span></li>
          <li class="mb-3"><i class="fa-solid fa-check me-3" style="color:var(--rose-gold);"></i><span style="color:#4A3F35;">Clinically tested on Asian skin</span></li>
          <li class="mb-3"><i class="fa-solid fa-check me-3" style="color:var(--rose-gold);"></i><span style="color:#4A3F35;">Free from parabens & sulfates</span></li>
        </ul>
        <a href="products.php" class="btn-rose">Discover the Ritual</a>
      </div>
      <div class="col-lg-6 order-lg-1">
        <div class="position-relative">
          <img src="https://images.pexels.com/photos/6621464/pexels-photo-6621464.jpeg?auto=compress&cs=tinysrgb&w=1000" class="img-fluid rounded-4 shadow-lg" alt="Best Seller" />
          <div class="position-absolute" style="bottom:-30px; right:-20px; background:#fff; padding:1.5rem 2rem; border-radius:18px; box-shadow:0 30px 60px rgba(74,63,53,0.15);">
            <div class="font-display" style="font-size:2.5rem; color:var(--rose-gold); line-height:1;">98%</div>
            <small style="color:#6B5F54;">Saw visible glow<br/>in 7 days</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7 bg-nude" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">Why Maroon</p>
      <h2 class="section-title">A philosophy of <em>conscious</em> luxury</h2>
      <div class="divider-flourish mx-auto mt-4" style="max-width:200px;"><i class="fa-solid fa-gem"></i></div>
    </div>
    <div class="row g-4 g-lg-5 text-center">
      <div class="col-md-6 col-lg-3">
        <div class="feature-icon"><i class="fa-solid fa-flask-vial"></i></div>
        <h5 class="font-display mb-2" style="font-size:1.35rem;">Clinically Proven</h5>
        <p style="color:#6B5F54; font-size:0.95rem;">Every formula is dermatologist-tested with measurable, visible results.</p>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-icon"><i class="fa-solid fa-leaf"></i></div>
        <h5 class="font-display mb-2" style="font-size:1.35rem;">Botanical Actives</h5>
        <p style="color:#6B5F54; font-size:0.95rem;">Wild-harvested ingredients sourced from sustainable Indonesian farms.</p>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-icon"><i class="fa-solid fa-rabbit"></i></div>
        <h5 class="font-display mb-2" style="font-size:1.35rem;">Cruelty-Free</h5>
        <p style="color:#6B5F54; font-size:0.95rem;">Certified vegan and never tested on animals — beauty without compromise.</p>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="feature-icon"><i class="fa-solid fa-gem"></i></div>
        <h5 class="font-display mb-2" style="font-size:1.35rem;">Luxury Packaging</h5>
        <p style="color:#6B5F54; font-size:0.95rem;">Heirloom-quality glass and recyclable rose-gold detailing in every box.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-5 py-lg-7" style="padding-top:7rem; padding-bottom:7rem;">
  <div class="container">
    <div class="text-center mb-5">
      <p class="section-eyebrow mb-2">Loved by you</p>
      <h2 class="section-title">Stories of <em>radiance</em></h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="quote-mark mb-2">"</div>
          <p style="color:#4A3F35; line-height:1.7; font-size:1rem;">The Rose Glow Serum changed my skincare routine entirely. My skin has never felt this soft, and the packaging is so beautiful — it's a piece of art on my vanity.</p>
          <div class="stars mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
          <div class="d-flex align-items-center gap-3 pt-3" style="border-top:1px solid var(--line);">
            <div style="width:48px;height:48px;border-radius:999px;background:linear-gradient(135deg,#F8D7DA,#B76E79); display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;">A</div>
            <div>
              <strong style="color:var(--dark-brown); font-size:0.95rem;">Aisyah Putri</strong>
              <small class="d-block" style="color:#9A8E83;">Verified Customer · Jakarta</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="quote-mark mb-2">"</div>
          <p style="color:#4A3F35; line-height:1.7; font-size:1rem;">I've tried every luxury brand from Sephora and nothing compares to Maroon's Velvet Lip Tint. The shade range for Asian skin tones is unmatched. Truly a hidden gem.</p>
          <div class="stars mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
          <div class="d-flex align-items-center gap-3 pt-3" style="border-top:1px solid var(--line);">
            <div style="width:48px;height:48px;border-radius:999px;background:linear-gradient(135deg,#F5E6DA,#B76E79); display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;">N</div>
            <div>
              <strong style="color:var(--dark-brown); font-size:0.95rem;">Nadia Karim</strong>
              <small class="d-block" style="color:#9A8E83;">Beauty Editor · Bandung</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="quote-mark mb-2">"</div>
          <p style="color:#4A3F35; line-height:1.7; font-size:1rem;">Maroon Beauty understands what Indonesian women need. As a dermatologist, I recommend their Pearl Eye Cream to all my patients — it genuinely delivers results.</p>
          <div class="stars mb-3"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
          <div class="d-flex align-items-center gap-3 pt-3" style="border-top:1px solid var(--line);">
            <div style="width:48px;height:48px;border-radius:999px;background:linear-gradient(135deg,#B76E79,#4A3F35); display:flex;align-items:center;justify-content:center;color:#fff;font-weight:600;">D</div>
            <div>
              <strong style="color:var(--dark-brown); font-size:0.95rem;">Dr. Salsabila</strong>
              <small class="d-block" style="color:#9A8E83;">Dermatologist · Surabaya</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section py-5 py-lg-7" style="padding-top:6rem; padding-bottom:6rem;">
  <div class="container position-relative">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <p style="font-size:0.7rem; letter-spacing:0.4em; text-transform:uppercase; color:var(--rose-gold); font-weight:600;" class="mb-3">Join the Maroon Society</p>
        <h2 class="font-display" style="font-size: clamp(2rem, 4vw, 3.5rem); font-weight:400; line-height:1.1; letter-spacing:-0.01em;">
          Receive 15% off your <em style="color:var(--rose-gold);">first order</em> and early access to new collections.
        </h2>
      </div>
      <div class="col-lg-5">
        <form class="d-flex flex-column flex-sm-row gap-2 mt-3 mt-lg-0" action="#" method="post" onsubmit="return false;">
          <input type="email" name="email" placeholder="Your email address" class="form-control form-control-lg" style="border-radius:999px; padding:1rem 1.5rem; border:none; background:rgba(255,255,255,0.1); color:#fff;" />
          <button type="button" class="btn-rose" style="white-space:nowrap;">Subscribe</button>
        </form>
        <small style="color:#C9C0B6; font-size:0.8rem;" class="mt-3 d-block">By subscribing, you agree to our Privacy Policy & receive marketing emails.</small>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.product-wishlist').forEach(function (w) {
  w.addEventListener('click', function () {
    var icon = w.querySelector('i');
    icon.classList.toggle('fa-regular');
    icon.classList.toggle('fa-solid');
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
