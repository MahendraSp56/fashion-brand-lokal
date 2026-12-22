<?php
// Bagian atas setiap halaman: <head> dan navigasi.
// Variabel yang diisi halaman sebelum memanggil berkas ini:
//   $judul : judul di tab browser
//   $aktif : menu yang sedang dibuka (beranda, katalog, keranjang, akun, pengaturan)
//   $base  : awalan alamat, "" untuk halaman utama dan "../" untuk folder admin
// Halaman Pengelola tidak ada di menu ini. Pengelola dibuka dari halaman Pengaturan (ikon roda gigi).
$base = $base ?? "";
$aktif = $aktif ?? "";
$menu = [
    "beranda" => ["Beranda", "index.php"],
    "katalog" => ["Katalog", "katalog.php"],
    "keranjang" => ["Keranjang", "keranjang.php"],
];
// Halaman yang memakai header ini sudah memuat includes/sesi.php.
$isiKeranjang = function_exists("jumlahKeranjang") ? jumlahKeranjang() : 0;
$akunMasuk = function_exists("pelanggan") ? pelanggan() : null;
$tautanAkun = $akunMasuk ? ["Profil", "profil.php"] : ["Masuk", "masuk.php"];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | Galeri Fashion Lokal</title>
  <link rel="icon" href="<?= $base ?>assets/img/ikon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="<?= $base ?>assets/css/bootstrap.min.css">
  <?php // ?v= ikut berubah setiap kali style.css diganti, jadi browser tidak memakai salinan lama dari cache. ?>
  <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=<?= filemtime(__DIR__ . "/../assets/css/style.css") ?>">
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
      <ul class="navbar-nav ms-auto align-items-md-center">
        <?php foreach ($menu as $kunci => [$teks, $alamat]): ?>
          <li class="nav-item">
            <a class="nav-link<?= $aktif === $kunci ? " active" : "" ?>" href="<?= $base . $alamat ?>"
               <?= $aktif === $kunci ? 'aria-current="page"' : "" ?>><?= $teks ?><?php if ($kunci === "keranjang" && $isiKeranjang > 0): ?>
                <span class="angka-keranjang"><?= $isiKeranjang ?><span class="visually-hidden"> barang</span></span><?php endif; ?></a>
          </li>
        <?php endforeach; ?>
        <li class="nav-item">
          <a class="nav-link<?= $aktif === "akun" ? " active" : "" ?>" href="<?= $base . $tautanAkun[1] ?>"
             <?= $aktif === "akun" ? 'aria-current="page"' : "" ?>><?= $tautanAkun[0] ?></a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-gear<?= $aktif === "pengaturan" ? " active" : "" ?>" href="<?= $base ?>pengaturan.php"
             title="Pengaturan"<?= $aktif === "pengaturan" ? ' aria-current="page"' : "" ?>>
            <svg class="ikon-gear" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">
              <path fill="currentColor" fill-rule="evenodd" d="M19.11 9.32 L21.95 9.77 L21.95 14.23 L19.11 14.68 L18.92 15.14 L20.61 17.46 L17.46 20.61 L15.14 18.92 L14.68 19.11 L14.23 21.95 L9.77 21.95 L9.32 19.11 L8.86 18.92 L6.54 20.61 L3.39 17.46 L5.08 15.14 L4.89 14.68 L2.05 14.23 L2.05 9.77 L4.89 9.32 L5.08 8.86 L3.39 6.54 L6.54 3.39 L8.86 5.08 L9.32 4.89 L9.77 2.05 L14.23 2.05 L14.68 4.89 L15.14 5.08 L17.46 3.39 L20.61 6.54 L18.92 8.86 Z M15.30 12 A3.3 3.3 0 1 0 8.70 12 A3.3 3.3 0 1 0 15.30 12 Z"/>
            </svg>
            <span class="teks-gear">Pengaturan</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<main id="konten" class="konten">
