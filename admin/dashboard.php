<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

$page_title = 'Data Produk';
$admin_menu = 'dashboard';

$sql = 'SELECT id, product_name, category, price, stock, image, created_at FROM products ORDER BY id DESC';
$result = mysqli_query($conn, $sql);

$pesan = '';
if (!empty($_GET['added'])) {
    $pesan = 'Produk berhasil ditambahkan.';
}
if (!empty($_GET['updated'])) {
    $pesan = 'Data produk berhasil diubah.';
}
if (!empty($_GET['deleted'])) {
    $pesan = 'Produk berhasil dihapus.';
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($pesan !== '') : ?>
  <div class="alert alert-success alert-soft mb-4"><?php echo h($pesan); ?></div>
<?php endif; ?>

<div class="admin-card">
  <div class="card-head">
    <div>
      <h1 class="h4 mb-1" style="font-family:'Cormorant Garamond',serif;">Data Produk</h1>
      <p class="text-muted small mb-0">Tabel produk dari database — tambah / ubah / hapus.</p>
    </div>
    <a href="add_product.php" class="btn-admin-rose"><i class="fa-solid fa-plus me-2"></i>Tambah Produk</a>
  </div>
  <div class="table-responsive admin-table-wrap">
    <table class="table admin-table align-middle mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Gambar</th>
          <th>Nama (product_name)</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Tanggal</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && mysqli_num_rows($result) > 0) : ?>
          <?php while ($row = mysqli_fetch_assoc($result)) :
              $thumb = url_gambar($row['image'], true);
              ?>
          <tr>
            <td><?php echo (int) $row['id']; ?></td>
            <td><img class="thumb" src="<?php echo h($thumb); ?>" alt="" /></td>
            <td><strong><?php echo h($row['product_name']); ?></strong></td>
            <td><?php echo h($row['category']); ?></td>
            <td><?php echo h(format_rp($row['price'])); ?></td>
            <td><?php echo (int) $row['stock']; ?></td>
            <td class="small text-muted"><?php echo h($row['created_at']); ?></td>
            <td class="text-end text-nowrap">
              <a href="../product_detail.php?id=<?php echo (int) $row['id']; ?>" class="btn-admin-outline btn-sm me-1" target="_blank" rel="noopener">Lihat</a>
              <a href="edit_product.php?id=<?php echo (int) $row['id']; ?>" class="btn-admin-outline btn-sm me-1">Edit</a>
              <a href="delete_product.php?id=<?php echo (int) $row['id']; ?>" class="btn-admin-danger btn-sm">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">Belum ada data. <a href="add_product.php">Tambah produk pertama</a>.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
