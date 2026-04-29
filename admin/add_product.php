<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$page_title = 'Tambah Produk';
$admin_menu = 'tambah';

$errors = [];
$upload_dir = __DIR__ . '/../assets/uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $product_name = trim($_POST['product_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
    $stock = isset($_POST['stock']) ? (int) $_POST['stock'] : 0;
    $description = trim($_POST['description'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if ($product_name === '') {
        $errors[] = 'Nama produk wajib diisi.';
    }
    if ($category === '') {
        $errors[] = 'Kategori wajib diisi.';
    }
    if ($price < 0) {
        $errors[] = 'Harga tidak boleh negatif.';
    }
    if (strlen($image_url) > 500) {
        $errors[] = 'URL gambar terlalu panjang.';
    }

    $gambar = '';
    if (!empty($_FILES['image_file']['name']) && isset($_FILES['image_file']['error']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        $boleh = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $boleh, true)) {
            $nama_baru = 'product_' . date('Ymd_His') . '_' . mt_rand(1000, 9999) . '.' . $ext;
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $nama_baru)) {
                $gambar = $nama_baru;
            }
        } else {
            $errors[] = 'Format gambar tidak didukung (pakai jpg, png, gif, atau webp).';
        }
    }
    if ($gambar === '' && $image_url !== '') {
        $gambar = $image_url;
    }

    if (count($errors) === 0) {
        $sql = 'INSERT INTO products (product_name, category, price, stock, description, image) VALUES (?, ?, ?, ?, ?, ?)';
        $st = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($st, 'ssdiss', $product_name, $category, $price, $stock, $description, $gambar);
        if (mysqli_stmt_execute($st)) {
            header('Location: dashboard.php?added=1');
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
    <h1 class="h4 mb-0" style="font-family:'Cormorant Garamond',serif;">Form tambah produk</h1>
  </div>
  <div class="p-4">
    <form method="post" action="add_product.php" enctype="multipart/form-data" class="d-flex flex-column gap-3">
      <input type="hidden" name="save_product" value="1" />
      <div>
        <label class="form-label small text-uppercase text-muted">Nama produk (product_name) *</label>
        <input type="text" name="product_name" class="form-control form-control-mb" required value="<?php echo h($_POST['product_name'] ?? ''); ?>" />
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Kategori (category) *</label>
        <input type="text" name="category" class="form-control form-control-mb" required list="catlist" value="<?php echo h($_POST['category'] ?? 'Skincare'); ?>" />
        <datalist id="catlist">
          <option>Skincare</option><option>Lips</option><option>Face</option><option>Eyes</option><option>Fragrance</option><option>Body</option>
        </datalist>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label small text-uppercase text-muted">Harga / price (Rp) *</label>
          <input type="number" name="price" class="form-control form-control-mb" min="0" step="1000" required value="<?php echo h($_POST['price'] ?? ''); ?>" />
        </div>
        <div class="col-md-6">
          <label class="form-label small text-uppercase text-muted">Stok (stock) *</label>
          <input type="number" name="stock" class="form-control form-control-mb" min="0" required value="<?php echo h($_POST['stock'] ?? '0'); ?>" />
        </div>
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Deskripsi (description)</label>
        <textarea name="description" rows="4" class="form-control form-control-mb"><?php echo h($_POST['description'] ?? ''); ?></textarea>
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Upload gambar (opsional)</label>
        <input type="file" name="image_file" class="form-control form-control-mb" accept="image/jpeg,image/png,image/webp,image/gif" />
        <small class="text-muted">jpg, png, webp, atau gif.</small>
      </div>
      <div>
        <label class="form-label small text-uppercase text-muted">Atau URL gambar (opsional)</label>
        <input type="url" name="image_url" class="form-control form-control-mb" placeholder="https://..." value="<?php echo h($_POST['image_url'] ?? ''); ?>" />
        <small class="text-muted">Kalau tidak upload file, bisa pakai link gambar.</small>
      </div>
      <div class="d-flex gap-2 pt-2">
        <button type="submit" class="btn-admin-rose">Simpan</button>
        <a href="dashboard.php" class="btn-admin-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
