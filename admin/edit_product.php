<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$page_title = 'Edit Produk';
$admin_menu = '';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$errors = [];
$product = null;

if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

$st = mysqli_prepare($conn, 'SELECT * FROM products WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($st, 'i', $id);
mysqli_stmt_execute($st);
$res = mysqli_stmt_get_result($st);
if ($res && mysqli_num_rows($res) === 1) {
    $product = mysqli_fetch_assoc($res);
} else {
    header('Location: dashboard.php');
    exit;
}

$upload_dir = __DIR__ . '/../assets/uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
    $stock = isset($_POST['stock']) ? (int) $_POST['stock'] : 0;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if ($product_name === '') {
        $errors[] = 'Nama produk wajib diisi.';
    }
    if (strlen($image_url) > 500) {
        $errors[] = 'URL gambar terlalu panjang.';
    }

    $gambar = $product['image'];

    if (!empty($_FILES['image_file']['name']) && isset($_FILES['image_file']['error']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $boleh = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $boleh, true)) {
            $nama_baru = 'product_' . date('Ymd_His') . '_' . mt_rand(1000, 9999) . '.' . $ext;
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $nama_baru)) {
                $lama = $product['image'];
                if ($lama !== '' && !preg_match('#^https?://#i', $lama)) {
                    $path_lama = $upload_dir . basename($lama);
                    if (file_exists($path_lama)) {
                        @unlink($path_lama);
                    }
                }
                $gambar = $nama_baru;
            }
        } else {
            $errors[] = 'Format gambar tidak didukung.';
        }
    } elseif ($image_url !== '') {
        $gambar = $image_url;
    }

    if (count($errors) === 0) {
        $sql = 'UPDATE products SET product_name = ?, category = ?, price = ?, stock = ?, description = ?, image = ? WHERE id = ? LIMIT 1';
        $st2 = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($st2, 'ssdissi', $product_name, $category, $price, $stock, $description, $gambar, $id);
        if (mysqli_stmt_execute($st2)) {
            header('Location: dashboard.php?updated=1');
            exit;
        }
        $errors[] = 'Gagal simpan: ' . mysqli_error($conn);
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php if (!empty($errors)) : ?>
  <div class="alert alert-danger alert-soft mb-4"><?php foreach ($errors as $e) {
      echo '<div>' . h($e) . '</div>';
  } ?></div>
<?php endif; ?>

<div class="admin-card" style="max-width: 720px;">
  <div class="card-head">
    <h1 class="h4 mb-0" style="font-family:'Cormorant Garamond',serif;">Edit produk #<?php echo (int) $id; ?></h1>
  </div>
  <div class="p-4">
    <form method="post" action="edit_product.php?id=<?php echo (int) $id; ?>" enctype="multipart/form-data" class="d-flex flex-column gap-3">
      <input type="hidden" name="update_product" value="1" />
      <div>
        <label class="form-label small text-uppercase text-muted">Nama produk *</label>
        <input type="text" name="product_name" class="form-control form-control-mb" required value="<?php echo h($_POST['product_name'] ?? $product['product_name']); ?>" />
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Kategori *</label>
        <input type="text" name="category" class="form-control form-control-mb" required value="<?php echo h($_POST['category'] ?? $product['category']); ?>" />
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small text-uppercase text-muted">Harga (Rp) *</label>
          <input type="number" name="price" class="form-control form-control-mb" min="0" step="1000" required value="<?php echo h($_POST['price'] ?? $product['price']); ?>" />
        </div>
        <div class="col-md-6">
          <label class="form-label small text-uppercase text-muted">Stok *</label>
          <input type="number" name="stock" class="form-control form-control-mb" min="0" required value="<?php echo h($_POST['stock'] ?? $product['stock']); ?>" />
        </div>
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control form-control-mb"><?php echo h($_POST['description'] ?? $product['description']); ?></textarea>
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Gambar sekarang</label><br />
        <img src="<?php echo h(url_gambar($product['image'], true)); ?>" alt="" class="thumb mb-2" style="width:80px;height:80px;border-radius:12px;object-fit:cover;" />
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Ganti file gambar (opsional)</label>
        <input type="file" name="image_file" class="form-control form-control-mb" accept="image/jpeg,image/png,image/webp,image/gif" />
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Atau URL gambar</label>
        <?php
        $url_sekarang = preg_match('#^https?://#i', $product['image']) ? $product['image'] : '';
        ?>
        <input type="url" name="image_url" class="form-control form-control-mb" placeholder="https://..." value="<?php echo h($_POST['image_url'] ?? $url_sekarang); ?>" />
      </div>
      <div class="d-flex gap-2 pt-2">
        <button type="submit" class="btn-admin-rose">Update</button>
        <a href="dashboard.php" class="btn-admin-outline">Kembali</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
