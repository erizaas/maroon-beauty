<?php
// set: $page_title, $admin_menu (dashboard|tambah|kosong)
if (!isset($page_title)) {
    $page_title = 'Admin';
}
if (!isset($admin_menu)) {
    $admin_menu = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo h($page_title); ?> — Admin Maroon Beauty</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Manrope:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/admin.css" />
</head>
<body class="admin-body">
<div class="admin-shell d-flex min-vh-100 w-100 overflow-x-hidden">
  <!-- sidebar: drawer di HP/tablet, tetap di kiri di desktop (offcanvas-lg) -->
  <aside class="offcanvas offcanvas-start offcanvas-lg admin-sidebar-offcanvas text-white border-end border-white border-opacity-10"
         tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header border-bottom border-white border-opacity-10 d-lg-none py-3">
      <span class="offcanvas-title fw-semibold" id="adminSidebarLabel" style="font-family:'Cormorant Garamond',serif;font-size:1.25rem;">Maroon<span style="color:var(--rose-gold);">Beauty</span></span>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column py-lg-4 px-3 px-lg-3 gap-1 admin-sidebar-body">
      <a href="dashboard.php" class="brand d-none d-lg-block mb-3 text-decoration-none">Maroon<span>Beauty</span></a>
      <p class="small text-uppercase mb-2 opacity-75 d-none d-lg-block" style="letter-spacing:0.2em;">Menu</p>
      <a class="nav-admin<?php echo $admin_menu === 'dashboard' ? ' active' : ''; ?>" href="dashboard.php"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
      <a class="nav-admin<?php echo $admin_menu === 'tambah' ? ' active' : ''; ?>" href="add_product.php"><i class="fa-solid fa-plus me-2"></i> Tambah Produk</a>
      <hr class="border-secondary border-opacity-50 my-3" />
      <a class="nav-admin" href="../index.php" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Buka Website</a>
      <a class="nav-admin" href="../products.php"><i class="fa-solid fa-store me-2"></i> Halaman Toko</a>
    </div>
  </aside>

  <div class="admin-content flex-grow-1 d-flex flex-column min-w-0">
    <!-- bar atas mobile: hamburger + judul -->
    <header class="admin-mobile-bar d-lg-none d-flex align-items-center justify-content-between px-3 py-2 border-bottom bg-white shadow-sm sticky-top">
      <button type="button" class="btn btn-outline-secondary border-0 px-2" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu">
        <i class="fa-solid fa-bars fa-lg"></i>
      </button>
      <span class="text-center flex-grow-1 fw-semibold text-secondary small text-uppercase" style="letter-spacing:0.12em;"><?php echo h($page_title); ?></span>
      <a href="../index.php" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener" title="Lihat web">Web</a>
    </header>

    <main class="admin-main flex-grow-1 w-100 min-w-0">
