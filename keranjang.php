<?php
// Keranjang belanja: daftar produk yang dipilih, ubah jumlah, hapus, lalu kirim pesanan.
// Form data pemesan dikirim ke pesan.php dengan metode POST.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";
require __DIR__ . "/includes/keranjang.php";

$barang = isiKeranjang($db);
$total = array_sum(array_column($barang, "subtotal"));
$adaMasalah = array_filter(array_column($barang, "masalah")) !== [];

// Nama dan nomor yang pernah diketik tetap muncul jika pesanan sempat ditolak.
// Pembeli yang sudah masuk mendapat isian awal dari data diri di akunnya.
$akun = pelanggan();
$pemesan = $_SESSION["pemesan"] ?? null;
if ($pemesan === null && $akun) {
    $stmt = $db->prepare("SELECT nama, whatsapp FROM pelanggan WHERE id = ?");
    $stmt->execute([$akun["id"]]);
    $pemesan = $stmt->fetch() ?: null;
}
$pemesan = $pemesan ?? ["nama" => "", "whatsapp" => ""];

$pesanInfo = [
    "ditambah" => "Produk masuk keranjang.",
    "diubah" => "Jumlah diperbarui.",
    "dihapus" => "Produk dihapus dari keranjang.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Keranjang";
$aktif = "keranjang";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <h1 class="halaman-judul">Keranjang</h1>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>

  <?php if (!$barang): ?>
    <div class="kosong">
      <p class="mb-2">Keranjang masih kosong.</p>
      <a class="btn btn-nila" href="katalog.php">Pilih produk di katalog</a>
    </div>
  <?php else: ?>
    <p class="text-secondary"><?= jumlahKeranjang() ?> barang dari <?= count($barang) ?> pilihan.</p>
    <div class="row g-4">
      <div class="col-lg-7">
        <ul class="daftar-keranjang">
          <?php foreach ($barang as $b): ?>
            <?php $p = $b["produk"]; $w = $b["warna"]; $idBaris = "jumlah-" . e($b["kunci"]); ?>
            <li class="baris-keranjang">
              <?php if ($p): ?>
                <img class="thumb-keranjang" src="uploads/<?= e($w ? $w["foto"] : $p["foto"]) ?>" alt="" width="72" height="90">
              <?php else: ?>
                <span class="thumb-keranjang thumb-kosong" aria-hidden="true"></span>
              <?php endif; ?>
              <div class="baris-info">
                <?php if ($p): ?>
                  <p class="kartu-brand"><?= e($p["brand"]) ?></p>
                  <p class="baris-nama"><a href="detail.php?id=<?= (int) $p["id"] ?><?= $w ? "&amp;warna=" . $w["id"] : "" ?>"><?= e($p["nama"]) ?></a></p>
                  <p class="baris-rinci">
                    <?php if ($w): ?><span class="warna-bulat warna-kecil" style="--warna: <?= e($w["kode_hex"]) ?>" aria-hidden="true"></span>Warna <?= e($w["nama"]) ?>, <?php endif; ?>ukuran <?= e($b["ukuran"]) ?>, <?= rupiah((int) $p["harga"]) ?> per barang
                  </p>
                <?php else: ?>
                  <p class="baris-nama">Produk sudah tidak dijual</p>
                <?php endif; ?>
                <?php if ($b["masalah"] !== ""): ?>
                  <p class="baris-masalah"><?= e($b["masalah"]) ?></p>
                <?php endif; ?>
              </div>
              <div class="baris-aksi">
                <?php if ($p): ?>
                  <form class="d-flex gap-2" action="keranjang-aksi.php" method="post">
                    <input type="hidden" name="aksi" value="ubah">
                    <input type="hidden" name="kunci" value="<?= e($b["kunci"]) ?>">
                    <label class="visually-hidden" for="<?= $idBaris ?>">Jumlah <?= e($p["nama"]) ?><?= $w ? " warna " . e($w["nama"]) : "" ?> ukuran <?= e($b["ukuran"]) ?></label>
                    <input class="form-control form-control-sm input-jumlah" id="<?= $idBaris ?>" name="jumlah" type="number"
                           min="1" max="<?= JUMLAH_MAKS ?>" value="<?= (int) $b["jumlah"] ?>" required>
                    <button class="btn btn-sm btn-outline-dark" type="submit">Ubah</button>
                  </form>
                <?php endif; ?>
                <form action="keranjang-aksi.php" method="post">
                  <input type="hidden" name="aksi" value="hapus">
                  <input type="hidden" name="kunci" value="<?= e($b["kunci"]) ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </div>
              <p class="baris-subtotal"><?= rupiah((int) $b["subtotal"]) ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
        <a href="katalog.php">Tambah produk lain</a>
      </div>

      <div class="col-lg-5">
        <form class="form-pesan mt-0" action="pesan.php" method="post">
          <h2 class="blok-judul">Data pemesan</h2>
          <?php if ($akun): ?>
            <p class="small text-secondary">Masuk sebagai <?= e($akun["nama"]) ?>. Pesanan ini akan tercatat di <a href="profil.php">profil</a> kamu.</p>
          <?php else: ?>
            <p class="small text-secondary"><a href="masuk.php?lanjut=keranjang">Masuk</a> atau <a href="daftar.php">buat akun</a> agar data terisi otomatis dan pesanan tercatat di profil. Tanpa akun juga bisa.</p>
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label" for="nama">Nama pemesan</label>
            <input class="form-control" id="nama" name="nama" type="text" maxlength="60" required autocomplete="name"
                   value="<?= e($pemesan["nama"]) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
            <input class="form-control" id="whatsapp" name="whatsapp" type="tel" inputmode="numeric"
                   pattern="[0-9]{10,13}" minlength="10" maxlength="13" required autocomplete="tel"
                   aria-describedby="bantuan-wa" value="<?= e($pemesan["whatsapp"]) ?>">
            <div id="bantuan-wa" class="form-text">10–13 angka tanpa spasi, misalnya 081234567890.</div>
          </div>
          <div class="pratinjau">
            <span>Total <?= jumlahKeranjang() ?> barang</span>
            <output id="total-keranjang"><?= rupiah($total) ?></output>
          </div>
          <?php if ($adaMasalah): ?>
            <p class="baris-masalah">Perbaiki atau hapus produk yang ditandai sebelum mengirim pesanan.</p>
          <?php endif; ?>
          <button class="btn btn-nila btn-lg w-100" type="submit">Kirim pesanan</button>
          <p class="small text-secondary mt-2 mb-0">Server menghitung ulang total dari harga di database saat pesanan dikirim.</p>
        </form>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
