<?php
// pakai: $page_title, $active_nav (home|shop|about|contact|admin)
if (!isset($page_title)) {
    $page_title = 'Maroon Beauty';
}
if (!isset($active_nav)) {
    $active_nav = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo h($page_title); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/main.css" />
</head>
<body>

<div class="marquee">
  <div class="marquee-track">
    <span class="marquee-item"><i class="fa-solid fa-truck-fast"></i> Free Shipping On Orders Above Rp 350.000</span>
    <span class="marquee-item"><i class="fa-solid fa-leaf"></i> Cruelty-Free & Dermatologist Approved</span>
    <span class="marquee-item"><i class="fa-solid fa-star"></i> Rated 4.9 By Over 50,000 Beauty Enthusiasts</span>
    <span class="marquee-item"><i class="fa-solid fa-gift"></i> Complimentary Gift Wrapping On Every Order</span>
    <span class="marquee-item"><i class="fa-solid fa-truck-fast"></i> Free Shipping On Orders Above Rp 350.000</span>
    <span class="marquee-item"><i class="fa-solid fa-leaf"></i> Cruelty-Free & Dermatologist Approved</span>
    <span class="marquee-item"><i class="fa-solid fa-star"></i> Rated 4.9 By Over 50,000 Beauty Enthusiasts</span>
    <span class="marquee-item"><i class="fa-solid fa-gift"></i> Complimentary Gift Wrapping On Every Order</span>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-mb sticky-top">
  <div class="container py-2">
    <a class="navbar-brand brand-logo" href="index.php">Maroon<span>Beauty</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
      <i class="fa-solid fa-bars" style="color: var(--dark-brown);"></i>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-lg-4">
        <li class="nav-item"><a class="<?php echo nav_class('home', $active_nav); ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="<?php echo nav_class('shop', $active_nav); ?>" href="products.php">Shop</a></li>
        <li class="nav-item"><a class="<?php echo nav_class('about', $active_nav); ?>" href="about.php">About</a></li>
        <li class="nav-item"><a class="<?php echo nav_class('contact', $active_nav); ?>" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="<?php echo nav_class('admin', $active_nav); ?>" href="admin/dashboard.php">Admin</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <a href="products.php" class="text-decoration-none" style="color: var(--dark-brown);" title="Cari"><i class="fa-solid fa-magnifying-glass"></i></a>
        <a href="#" class="text-decoration-none" style="color: var(--dark-brown);"><i class="fa-regular fa-user"></i></a>
        <a href="products.php" class="text-decoration-none" style="color: var(--dark-brown);"><i class="fa-solid fa-bag-shopping"></i></a>
      </div>
    </div>
  </div>
</nav>
