<?php
// Bagian atas setiap halaman: <head> dan navigasi.
// Variabel yang diisi halaman sebelum memanggil berkas ini:
//   $judul : judul di tab browser
//   $aktif : menu yang sedang dibuka (beranda, katalog, keranjang, pengelola)
//   $base  : awalan alamat, "" untuk halaman utama dan "../" untuk folder admin
$base = $base ?? "";
$aktif = $aktif ?? "";
$menu = [
    "beranda" => ["Beranda", "index.php"],
    "katalog" => ["Katalog", "katalog.php"],
    "keranjang" => ["Keranjang", "keranjang.php"],
    "pengelola" => ["Pengelola", "admin/index.php"],
];
// Angka di menu Keranjang. Halaman yang memakai header ini sudah memuat includes/sesi.php.
$isiKeranjang = function_exists("jumlahKeranjang") ? jumlahKeranjang() : 0;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | Galeri Fashion Lokal</title>
  <link rel="icon" href="<?= $base ?>assets/img/ikon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="<?= $base ?>assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body>
<a class="lewati" href="#konten">Lewati ke konten</a>
<nav class="navbar navbar-expand-md nav-utama">
  <div class="container">
    <a class="navbar-brand merek" href="<?= $base ?>index.php">Galeri Fashion Lokal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-utama"
            aria-controls="menu-utama" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu-utama">
      <ul class="navbar-nav ms-auto">
        <?php foreach ($menu as $kunci => [$teks, $alamat]): ?>
          <li class="nav-item">
            <a class="nav-link<?= $aktif === $kunci ? " active" : "" ?>" href="<?= $base . $alamat ?>"
               <?= $aktif === $kunci ? 'aria-current="page"' : "" ?>><?= $teks ?><?php if ($kunci === "keranjang" && $isiKeranjang > 0): ?>
                <span class="angka-keranjang"><?= $isiKeranjang ?><span class="visually-hidden"> barang</span></span><?php endif; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
<main id="konten" class="konten">
