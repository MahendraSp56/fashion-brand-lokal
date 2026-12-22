<?php
// Beranda: pengantar, produk terbaru di label gantung, kategori, brand, produk baru masuk, dan cara memesan.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$terbaru = $db->query("SELECT * FROM produk ORDER BY dibuat_pada DESC, id DESC LIMIT 4")->fetchAll();
$unggulan = $terbaru[0] ?? null;
$warnaProduk = warnaLainUntuk($db, array_column($terbaru, "id"));

// Jumlah produk per kategori untuk kotak kategori.
$jumlahKategori = array_fill_keys(KATEGORI, 0);
foreach ($db->query("SELECT kategori, COUNT(*) AS jumlah FROM produk GROUP BY kategori") as $baris) {
    if (isset($jumlahKategori[$baris["kategori"]])) {
        $jumlahKategori[$baris["kategori"]] = (int) $baris["jumlah"];
    }
}
$daftarBrand = $db->query("SELECT brand, COUNT(*) AS jumlah FROM produk GROUP BY brand ORDER BY brand")->fetchAll();

$judul = "Beranda";
$aktif = "beranda";
require __DIR__ . "/includes/header.php";
?>
<section class="container hero">
  <div class="row g-4 g-lg-5 align-items-center">
    <div class="col-lg-7">
      <h1 class="hero-judul">Pakaian, tas, dan aksesori brand lokal, langsung dari pembuatnya.</h1>
      <p class="hero-teks">Pilih produk dan warna, cek ukuran yang tersedia, lalu kirim pesanan. Brand menghubungi kamu lewat WhatsApp untuk pembayaran dan pengiriman.</p>
      <a class="btn btn-nila btn-lg" href="katalog.php">Lihat katalog</a>
    </div>
    <div class="col-lg-5">
      <?php if ($unggulan): ?>
        <a class="label-gantung" href="detail.php?id=<?= (int) $unggulan["id"] ?>">
          <span class="label-lubang" aria-hidden="true"></span>
          <img src="uploads/<?= e($unggulan["foto"]) ?>" alt="<?= e($unggulan["nama"]) ?>" width="640" height="800">
          <span class="label-brand"><?= e($unggulan["brand"]) ?></span>
          <span class="label-nama"><?= e($unggulan["nama"]) ?></span>
          <span class="label-harga"><?= rupiah((int) $unggulan["harga"]) ?></span>
          <span class="label-warna"><?= e(implode(", ", array_column(daftarWarna($unggulan, $warnaProduk[(int) $unggulan["id"]] ?? []), "nama"))) ?></span>
          <span class="label-ukuran" aria-label="Ukuran tersedia <?= e(teksUkuran($unggulan)) ?>">
            <?php foreach (UKURAN as $u): ?>
              <span<?= ukuranTersedia($unggulan, $u) ? ' class="ada"' : "" ?> aria-hidden="true"><?= $u ?></span>
            <?php endforeach; ?>
          </span>
        </a>
      <?php else: ?>
        <div class="kosong">Belum ada produk di galeri. Koleksi baru segera hadir.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="container blok">
  <h2 class="blok-judul">Belanja per kategori</h2>
  <div class="row g-3">
    <?php foreach ($jumlahKategori as $namaKategori => $jumlah): ?>
      <div class="col-6 col-md-3">
        <a class="kategori-kotak" href="katalog.php?kategori=<?= urlencode($namaKategori) ?>">
          <span class="kategori-nama"><?= e($namaKategori) ?></span>
          <span class="kategori-jumlah"><?= $jumlah ?> produk</span>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($daftarBrand): ?>
<section class="container blok">
  <h2 class="blok-judul">Brand di galeri ini</h2>
  <div class="filter">
    <?php foreach ($daftarBrand as $b): ?>
      <a class="filter-pil" href="katalog.php?brand=<?= urlencode($b["brand"]) ?>"><?= e($b["brand"]) ?> <span class="text-secondary">(<?= (int) $b["jumlah"] ?>)</span></a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($terbaru): ?>
<section class="container blok">
  <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2 mb-3">
    <h2 class="blok-judul mb-0">Baru masuk</h2>
    <a href="katalog.php">Lihat semua produk</a>
  </div>
  <div class="row g-3 g-lg-4">
    <?php foreach ($terbaru as $p): ?>
      <div class="col-6 col-lg-3"><?php include __DIR__ . "/includes/kartu.php"; ?></div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="container blok">
  <h2 class="blok-judul">Cara memesan</h2>
  <ol class="langkah">
    <li><strong>Pilih warna dan ukuran.</strong> Foto berganti sesuai warna yang dipilih, dan hanya ukuran yang tersedia yang bisa masuk keranjang.</li>
    <li><strong>Buka keranjang.</strong> Atur jumlah tiap produk, lalu isi nama dan nomor WhatsApp. Jika sudah masuk ke akun, data ini terisi otomatis.</li>
    <li><strong>Tunggu kabar dari brand.</strong> Brand menghubungi kamu lewat WhatsApp untuk pembayaran dan pengiriman.</li>
  </ol>
</section>
<?php require __DIR__ . "/includes/footer.php"; ?>
