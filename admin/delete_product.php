<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$page_title = 'Hapus Produk';
$admin_menu = '';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = null;

if ($id > 0) {
    $st = mysqli_prepare($conn, 'SELECT id, product_name, image FROM products WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($st, 'i', $id);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    if ($res && mysqli_num_rows($res) === 1) {
        $product = mysqli_fetch_assoc($res);
    }
}

$upload_dir = __DIR__ . '/../assets/uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete']) && $product) {
    $pid = (int) $product['id'];
    $img = $product['image'];

    if (!preg_match('#^https?://#i', $img) && $img !== '') {
        $path = $upload_dir . basename($img);
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    $st2 = mysqli_prepare($conn, 'DELETE FROM products WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($st2, 'i', $pid);
    mysqli_stmt_execute($st2);
    header('Location: dashboard.php?deleted=1');
    exit;
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php if (!$product) : ?>
  <div class="alert alert-warning alert-soft">Produk tidak ditemukan.</div>
  <a href="dashboard.php" class="btn-admin-outline">Kembali ke dashboard</a>
<?php else : ?>
  <div class="admin-card" style="max-width: 520px;">
    <div class="card-head">
      <h1 class="h5 mb-0" style="font-family:'Cormorant Garamond',serif;">Hapus produk?</h1>
    </div>
    <div class="p-4">
      <p class="text-muted">Data ini akan dihapus dari database.</p>
      <p><strong><?php echo h($product['product_name']); ?></strong> (id: <?php echo (int) $product['id']; ?>)</p>
      <form method="post" action="delete_product.php?id=<?php echo (int) $id; ?>" class="d-flex gap-2 mt-4">
        <input type="hidden" name="confirm_delete" value="1" />
        <button type="submit" class="btn-admin-danger">Ya, hapus</button>
        <a href="dashboard.php" class="btn-admin-outline">Batal</a>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
