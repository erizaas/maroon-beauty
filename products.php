<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$page_title = 'Shop — Maroon Beauty Company';
$active_nav = 'shop';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

// tab kategori dari database
$categories = ['Semua'];
$res_cat = mysqli_query($conn, 'SELECT DISTINCT category FROM products ORDER BY category ASC');
if ($res_cat) {
    while ($c = mysqli_fetch_assoc($res_cat)) {
        if ($c['category'] !== '') {
            $categories[] = $c['category'];
        }
    }
}

// ambil produk pakai prepared statement (hindari SQL injection)
$products = [];
$like = '';
$use_search = ($search !== '');
$use_cat = ($category_filter !== '' && $category_filter !== 'Semua');

$result = false;
if ($use_search && $use_cat) {
    $like = '%' . $search . '%';
    $sql = 'SELECT id, product_name, category, price, stock, description, image, created_at FROM products
            WHERE (product_name LIKE ? OR description LIKE ? OR category LIKE ?) AND category = ?
            ORDER BY created_at DESC';
    $st = mysqli_prepare($conn, $sql);
    if ($st) {
        mysqli_stmt_bind_param($st, 'ssss', $like, $like, $like, $category_filter);
        mysqli_stmt_execute($st);
        $result = mysqli_stmt_get_result($st);
    }
} elseif ($use_search) {
    $like = '%' . $search . '%';
    $sql = 'SELECT id, product_name, category, price, stock, description, image, created_at FROM products
            WHERE (product_name LIKE ? OR description LIKE ? OR category LIKE ?)
            ORDER BY created_at DESC';
    $st = mysqli_prepare($conn, $sql);
    if ($st) {
        mysqli_stmt_bind_param($st, 'sss', $like, $like, $like);
        mysqli_stmt_execute($st);
        $result = mysqli_stmt_get_result($st);
    }
} elseif ($use_cat) {
    $sql = 'SELECT id, product_name, category, price, stock, description, image, created_at FROM products
            WHERE category = ? ORDER BY created_at DESC';
    $st = mysqli_prepare($conn, $sql);
    if ($st) {
        mysqli_stmt_bind_param($st, 's', $category_filter);
        mysqli_stmt_execute($st);
        $result = mysqli_stmt_get_result($st);
    }
} else {
    $result = mysqli_query($conn, 'SELECT id, product_name, category, price, stock, description, image, created_at FROM products ORDER BY created_at DESC');
}

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}

$total = count($products);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header compact">
  <div class="container position-relative">
    <p class="breadcrumb-mb mb-3"><a href="index.php">Home</a> &nbsp;/&nbsp; <span style="color:var(--rose-gold);">Shop</span></p>
    <h1 class="font-display" style="font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight:400; line-height:1; letter-spacing:-0.02em;">
      The <em style="color:var(--rose-gold);">Collection</em>
    </h1>
    <p class="mt-3" style="color:#6B5F54; max-width:560px; font-size:1.05rem;">
      Discover our complete range of premium skincare and cosmetics — formulated with botanical actives and crafted for every skin story.
    </p>
    <form class="row g-2 mt-4" method="get" action="products.php" style="max-width: 520px;">
      <?php if ($category_filter !== '' && $category_filter !== 'Semua') : ?>
        <input type="hidden" name="category" value="<?php echo h($category_filter); ?>" />
      <?php endif; ?>
      <div class="col">
        <input type="search" name="search" value="<?php echo h($search); ?>" class="form-control form-control-mb" placeholder="Cari nama, kategori, atau deskripsi..." />
      </div>
      <div class="col-auto">
        <button type="submit" class="btn-rose py-2 mt-2">Cari</button>
      </div>
    </form>
  </div>
</section>

<section class="py-4 border-bottom border-line">
  <div class="container">
    <div class="category-tabs">
      <?php foreach ($categories as $cat) :
          $is_active = ($category_filter === '' && $cat === 'Semua') || ($category_filter === $cat);
          $qs = [];
          if ($cat !== 'Semua') {
              $qs['category'] = $cat;
          }
          if ($search !== '') {
              $qs['search'] = $search;
          }
          $href = 'products.php' . (count($qs) ? '?' . http_build_query($qs) : '');
          ?>
      <a href="<?php echo h($href); ?>" class="cat-tab<?php echo $is_active ? ' active' : ''; ?>"><?php echo h($cat); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="py-5" style="padding-bottom:6rem !important;">
  <div class="container">
    <div class="row g-4">
      <aside class="col-lg-3 d-none d-lg-block">
        <div class="sticky-top" style="top: 100px;">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="font-display mb-0" style="font-size:1.5rem;">Filter</h5>
            <a href="products.php" style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:var(--rose-gold); text-decoration:none;">Reset</a>
          </div>
          <p style="color:#6B5F54; font-size:0.9rem;">Pakai tab kategori atau kotak cari. Data diambil dari database.</p>
          <div class="filter-section">
            <h6>Admin</h6>
            <p class="small text-muted mb-0">Kelola produk di <a href="admin/dashboard.php">dashboard admin</a>.</p>
          </div>
        </div>
      </aside>

      <div class="col-lg-9">
        <div class="toolbar d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
          <div style="font-size:0.9rem; color:#6B5F54;">
            Menampilkan <strong style="color:var(--dark-brown);"><?php echo (int) $total; ?></strong> produk
            <?php if ($search !== '') : ?> untuk &ldquo;<?php echo h($search); ?>&rdquo;<?php endif; ?>
          </div>
          <span class="small text-muted d-none d-md-inline">Urut: terbaru</span>
        </div>

        <div class="row g-4">
          <?php if ($total === 0) : ?>
            <div class="col-12">
              <div class="p-5 text-center bg-soft rounded-4 border border-line">
                <p class="mb-2" style="color:#6B5F54;">Tidak ada produk yang cocok.</p>
                <a href="products.php" class="btn-rose">Hapus filter</a>
              </div>
            </div>
          <?php else : ?>
            <?php foreach ($products as $p) :
                $img = url_gambar($p['image'], false);
                $badge_class = 'product-tag';
                $badge_text = '';
                if ((int) $p['stock'] <= 0) {
                    $badge_text = 'Habis';
                    $badge_class .= ' sold-out';
                } elseif (strtotime($p['created_at']) > strtotime('-30 days')) {
                    $badge_text = 'Baru';
                    $badge_class .= ' new';
                }
                ?>
            <div class="col-sm-6 col-lg-4" id="product-<?php echo (int) $p['id']; ?>">
              <div class="product-card">
                <div class="product-img-wrap">
                  <?php if ($badge_text !== '') : ?>
                    <span class="<?php echo h($badge_class); ?>"><?php echo h($badge_text); ?></span>
                  <?php endif; ?>
                  <span class="product-wishlist" role="button"><i class="fa-regular fa-heart"></i></span>
                  <img src="<?php echo h($img); ?>" alt="<?php echo h($p['product_name']); ?>" <?php echo (int) $p['stock'] <= 0 ? 'style="opacity:0.75;"' : ''; ?> />
                </div>
                <div class="p-3">
                  <small style="font-size:0.7rem; letter-spacing:0.2em; text-transform:uppercase; color:#9A8E83;"><?php echo h($p['category']); ?></small>
                  <h5 class="font-display mt-1 mb-1" style="font-size:1.25rem; font-weight:500;"><?php echo h($p['product_name']); ?></h5>
                  <p style="color:#6B5F54; font-size:0.85rem; margin-bottom:0.5rem; line-height:1.5;"><?php echo h(potong_teks($p['description'], 120)); ?></p>
                  <div class="stars mb-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i></div>
                  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <strong style="color:var(--rose-gold); font-size:1.1rem;"><?php echo h(format_rp($p['price'])); ?></strong>
                    <span class="stock-pill <?php echo h(stok_class($p['stock'])); ?>"><i class="fa-solid fa-circle" style="font-size:6px;"></i> <?php echo h(stok_teks($p['stock'])); ?></span>
                  </div>
                  <a href="product_detail.php?id=<?php echo (int) $p['id']; ?>" class="product-detail-btn"><?php echo (int) $p['stock'] <= 0 ? 'Ingatkan saya' : 'Lihat detail'; ?></a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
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
