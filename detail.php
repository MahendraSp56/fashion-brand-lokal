<?php
// Detail satu produk dan form pilih warna serta ukuran. Isian form dikirim ke keranjang-aksi.php dengan metode POST.
// Warna awal bisa dipilih lewat alamat, misalnya detail.php?id=1&warna=2. Tanpa ?warna= yang tampil warna utama.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$id = angka($_GET["id"] ?? "");
$produk = false;
if (is_int($id)) {
    $stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
    $stmt->execute([$id]);
    $produk = $stmt->fetch();
}

$aktif = "katalog";
if (!$produk) {
    http_response_code(404);
    $judul = "Produk tidak ditemukan";
    require __DIR__ . "/includes/header.php";
    ?>
    <div class="container">
      <h1 class="halaman-judul">Produk tidak ditemukan</h1>
      <p>Produk ini mungkin sudah tidak dijual.</p>
      <a class="btn btn-nila" href="katalog.php">Kembali ke katalog</a>
    </div>
    <?php
    require __DIR__ . "/includes/footer.php";
    exit;
}

$pilihanWarna = daftarWarna($produk, warnaLainUntuk($db, [$produk["id"]])[(int) $produk["id"]] ?? []);
$warnaDipilih = $pilihanWarna[0];
$idWarnaAlamat = angka($_GET["warna"] ?? "");
foreach ($pilihanWarna as $w) {
    if ($w["id"] === $idWarnaAlamat) {
        $warnaDipilih = $w;
    }
}

$harga = (int) $produk["harga"];
// Ukuran favorit dari halaman Pengaturan langsung terpilih jika tersedia untuk produk ini.
$ukuranFavorit = pengaturan()["ukuran_favorit"];
$judul = $produk["nama"];
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <nav aria-label="Lokasi halaman">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="katalog.php">Katalog</a></li>
      <li class="breadcrumb-item"><a href="katalog.php?kategori=<?= urlencode($produk["kategori"]) ?>"><?= e($produk["kategori"]) ?></a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($produk["nama"]) ?></li>
    </ol>
  </nav>

  <div class="row g-4 g-lg-5">
    <div class="col-md-6 col-lg-5">
      <img id="foto-produk" class="detail-foto" src="uploads/<?= e($warnaDipilih["foto"]) ?>"
           alt="<?= e($produk["nama"] . " warna " . $warnaDipilih["nama"]) ?>" width="640" height="800">
    </div>

    <div class="col-md-6 col-lg-7">
      <p class="kartu-brand mb-1"><a href="katalog.php?brand=<?= urlencode($produk["brand"]) ?>"><?= e($produk["brand"]) ?></a></p>
      <h1 class="detail-nama"><?= e($produk["nama"]) ?></h1>
      <p class="detail-harga"><?= rupiah($harga) ?></p>
      <p class="mb-2">
        <span class="status <?= $produk["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($produk["status"]) ?></span>
        <span class="text-secondary ms-2">Kategori <?= e($produk["kategori"]) ?></span>
      </p>
      <?php if ($produk["status"] === "Pre-order"): ?>
        <p class="small text-secondary">Pre-order: produk dibuat setelah pesanan dikonfirmasi brand.</p>
      <?php endif; ?>

      <form class="form-pesan" action="keranjang-aksi.php" method="post" data-harga="<?= $harga ?>">
        <input type="hidden" name="aksi" value="tambah">
        <input type="hidden" name="id_produk" value="<?= (int) $produk["id"] ?>">

        <fieldset class="mb-3">
          <legend class="form-label">Warna: <span id="nama-warna" class="fw-normal"><?= e($warnaDipilih["nama"]) ?></span></legend>
          <div class="pilihan-warna">
            <?php foreach ($pilihanWarna as $w): ?>
              <input class="btn-check" type="radio" name="id_warna" id="warna-<?= $w["id"] ?>" value="<?= $w["id"] ?>"
                     data-foto="uploads/<?= e($w["foto"]) ?>" data-nama="<?= e($w["nama"]) ?>"
                     <?= $w["id"] === $warnaDipilih["id"] ? "checked" : "" ?> required>
              <label class="warna-chip" for="warna-<?= $w["id"] ?>">
                <span class="warna-bulat" style="--warna: <?= e($w["kode_hex"]) ?>" aria-hidden="true"></span><?= e($w["nama"]) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </fieldset>

        <fieldset class="mb-3">
          <legend class="form-label">Ukuran <span class="text-secondary fw-normal">(tersedia <?= e(teksUkuran($produk)) ?>)</span></legend>
          <div class="pilih-ukuran">
            <?php foreach (UKURAN as $u): ?>
              <?php $ada = ukuranTersedia($produk, $u); ?>
              <input class="btn-check" type="radio" name="ukuran" id="ukuran-<?= $u ?>" value="<?= $u ?>"
                     <?= $ada ? "required" : "disabled" ?><?= $ada && $u === $ukuranFavorit ? " checked" : "" ?>>
              <label class="ukuran-chip" for="ukuran-<?= $u ?>"><?= $u ?></label>
            <?php endforeach; ?>
          </div>
          <?php if ($ukuranFavorit !== "" && ukuranTersedia($produk, $ukuranFavorit)): ?>
            <p class="small text-secondary mt-2 mb-0">Ukuran <?= e($ukuranFavorit) ?> terpilih dari ukuran favorit di Pengaturan.</p>
          <?php endif; ?>
          <?php if ($produk["kategori"] === "Sepatu"): ?>
            <p class="form-text mb-0">Panduan sepatu:
              <?php foreach (UKURAN_SEPATU as $u => $nomor): ?>
                <?= $u ?> = <?= $nomor ?><?= $u !== "XL" ? "," : "." ?>
              <?php endforeach; ?>
            </p>
          <?php endif; ?>
        </fieldset>

        <div class="row g-3">
          <div class="col-sm-4">
            <label class="form-label" for="jumlah">Jumlah</label>
            <input class="form-control" id="jumlah" name="jumlah" type="number" min="1" max="<?= JUMLAH_MAKS ?>" value="1" required>
          </div>
        </div>

        <div class="pratinjau">
          <span>Perkiraan subtotal</span>
          <output id="pratinjau-total" for="jumlah" aria-live="polite"><?= rupiah($harga) ?></output>
        </div>
        <button class="btn btn-nila btn-lg w-100" type="submit">Masukkan keranjang</button>
        <p class="small text-secondary mt-2 mb-0">Nama dan nomor WhatsApp diisi di halaman Keranjang. Server menghitung ulang total saat pesanan dikirim.</p>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
