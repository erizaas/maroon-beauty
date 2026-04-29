<?php

// untuk menampilkan teks dengan aman di html
function h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// untuk memberi class active pada navbar
function nav_class($key, $aktif)
{
    $c = 'nav-link nav-link-mb';

    if ($aktif === $key) {
        $c .= ' active';
    }

    return $c;
}

// format angka menjadi format rupiah
function format_rp($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// mengambil url gambar produk
function url_gambar($isi_kolom, $dari_folder_admin = false)
{
    $isi_kolom = trim((string) $isi_kolom);

    // gambar default kalau kosong
    if ($isi_kolom === '') {
        return 'https://images.pexels.com/photos/3785147/pexels-photo-3785147.jpeg?auto=compress&cs=tinysrgb&w=800';
    }

    // kalau berupa link langsung
    if (preg_match('#^https?://#i', $isi_kolom)) {
        return $isi_kolom;
    }

    // kalau file upload lokal
    $awalan = $dari_folder_admin ? '../assets/uploads/' : 'assets/uploads/';

    return $awalan . basename($isi_kolom);
}

// menentukan class status stok
function stok_class($stok)
{
    $stok = (int) $stok;

    if ($stok <= 0) {
        return 'stock-out';
    }

    if ($stok < 10) {
        return 'stock-low';
    }

    return 'stock-in';
}

// menampilkan text status stok
function stok_teks($stok)
{
    $stok = (int) $stok;

    if ($stok <= 0) {
        return 'Habis';
    }

    if ($stok < 10) {
        return 'Stok menipis · ' . $stok;
    }

    return 'Tersedia · ' . $stok;
}

// memotong teks panjang agar lebih rapi di card produk
function potong_teks($teks, $max = 120)
{
    $teks = (string) $teks;
    
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($teks, 'UTF-8') <= $max) {
            return $teks;
        }

        return mb_substr($teks, 0, $max - 1, 'UTF-8') . '…';
    }

    if (strlen($teks) <= $max) {
        return $teks;
    }

    return substr($teks, 0, $max - 3) . '…';
}