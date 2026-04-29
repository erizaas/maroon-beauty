<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = null;

if ($id > 0) {
    $st = mysqli_prepare($conn, 'SELECT * FROM products WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($st, 'i', $id);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    if ($res && mysqli_num_rows($res) === 1) {
        $product = mysqli_fetch_assoc($res);
    }
}

if (!$product) {
    $page_title = 'Produk tidak ditemukan — Maroon Beauty';
} else {
    $page_title = $product['product_name'] . ' — Maroon Beauty';
}
$active_nav = 'shop';

require_once __DIR__ . '/includes/header.php';
?>

<?php if (!$product) : ?>
<section class="page-header compact">
  <div class="container text-center py-5">
    <h1 class="font-display mb-3">Produk tidak ditemukan</h1>
    <a href="products.php" class="btn-rose">Kembali ke toko</a>
  </div>
</section>
<?php else :
    $img = url_gambar($product['image'], false);
    ?>
<section class="page-header compact">
  <div class="container position-relative">
    <p class="breadcrumb-mb mb-3"><a href="index.php">Home</a> &nbsp;/&nbsp; <a href="products.php">Shop</a> &nbsp;/&nbsp; <span style="color:var(--rose-gold);"><?php echo h($product['product_name']); ?></span></p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-6">
        <div class="product-img-wrap rounded-4 overflow-hidden shadow-sm" style="max-width:520px;margin:0 auto;">
          <img src="<?php echo h($img); ?>" alt="<?php echo h($product['product_name']); ?>" class="w-100" style="aspect-ratio:1/1;object-fit:cover;" />
        </div>
      </div>
      <div class="col-lg-6">
        <p class="section-eyebrow mb-2"><?php echo h($product['category']); ?></p>
        <h1 class="font-display mb-3" style="font-size:2.5rem; font-weight:500;"><?php echo h($product['product_name']); ?></h1>
        <p class="mb-2"><strong style="color:var(--rose-gold); font-size:1.75rem;"><?php echo h(format_rp($product['price'])); ?></strong></p>
        <p class="mb-4"><span class="stock-pill <?php echo h(stok_class($product['stock'])); ?>"><i class="fa-solid fa-circle" style="font-size:6px;"></i> <?php echo h(stok_teks($product['stock'])); ?></span></p>
        <p style="color:#6B5F54; line-height:1.8; font-size:1.05rem;"><?php echo nl2br(h($product['description'])); ?></p>
        <p class="small text-muted mt-4">Dicatat: <?php echo h($product['created_at']); ?></p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="products.php" class="btn-outline-rose">Lanjut belanja</a>
          <a href="contact.php" class="btn-rose">Tanya concierge</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
