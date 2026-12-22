<?php
// Katalog: semua produk dalam bentuk kartu. Filter kategori dan brand dikirim lewat alamat,
// misalnya katalog.php?kategori=Pakaian&brand=Laras+Rupa. Kedua filter bisa dipakai bersamaan.
// Urutan dan pilihan menyembunyikan Pre-order diambil dari halaman Pengaturan.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$daftarBrand = $db->query("SELECT DISTINCT brand FROM produk ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);

// Nilai filter yang tidak dikenal dianggap "Semua".
$kategori = $_GET["kategori"] ?? "";
if (!is_string($kategori) || !in_array($kategori, KATEGORI, true)) {
    $kategori = "";
}
$brand = $_GET["brand"] ?? "";
if (!is_string($brand) || !in_array($brand, $daftarBrand, true)) {
    $brand = "";
}

$atur = pengaturan();
[$teksUrutan, $sqlUrutan] = URUTAN_KATALOG[$atur["urutan"]];

$syarat = [];
$nilai = [];
if ($kategori !== "") {
    $syarat[] = "kategori = ?";
    $nilai[] = $kategori;
}
if ($brand !== "") {
    $syarat[] = "brand = ?";
    $nilai[] = $brand;
}
if ($atur["sembunyikan_po"]) {
    $syarat[] = "status <> 'Pre-order'";
}
$sql = "SELECT * FROM produk" . ($syarat ? " WHERE " . implode(" AND ", $syarat) : "") . " ORDER BY " . $sqlUrutan;
$stmt = $db->prepare($sql);
$stmt->execute($nilai);
$daftar = $stmt->fetchAll();
$warnaProduk = warnaLainUntuk($db, array_column($daftar, "id"));

// Alamat filter yang mempertahankan filter lainnya.
function alamatFilter(string $kategori, string $brand): string
{
    $q = array_filter(["kategori" => $kategori, "brand" => $brand], fn($v) => $v !== "");
    return "katalog.php" . ($q ? "?" . http_build_query($q) : "");
}

$keterangan = count($daftar) . " produk";
if ($brand !== "") {
    $keterangan .= " dari " . $brand;
}
if ($kategori !== "") {
    $keterangan .= " di kategori " . $kategori;
}

$judul = trim("Katalog " . $kategori . " " . $brand);
$aktif = "katalog";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <h1 class="halaman-judul">Katalog</h1>
  <p class="text-secondary">
    <?= e($keterangan) ?>. Urutan: <?= e($teksUrutan) ?><?= $atur["sembunyikan_po"] ? ", Pre-order disembunyikan" : "" ?>.
    <a href="pengaturan.php#katalog">Ubah di Pengaturan</a>
  </p>

  <nav class="filter mb-2" aria-label="Filter kategori">
    <span class="filter-label">Kategori</span>
    <a class="filter-pil<?= $kategori === "" ? " aktif" : "" ?>" href="<?= e(alamatFilter("", $brand)) ?>"
       <?= $kategori === "" ? 'aria-current="page"' : "" ?>>Semua</a>
    <?php foreach (KATEGORI as $k): ?>
      <a class="filter-pil<?= $kategori === $k ? " aktif" : "" ?>" href="<?= e(alamatFilter($k, $brand)) ?>"
         <?= $kategori === $k ? 'aria-current="page"' : "" ?>><?= e($k) ?></a>
    <?php endforeach; ?>
  </nav>
  <nav class="filter mb-4" aria-label="Filter brand">
    <span class="filter-label">Brand</span>
    <a class="filter-pil<?= $brand === "" ? " aktif" : "" ?>" href="<?= e(alamatFilter($kategori, "")) ?>"
       <?= $brand === "" ? 'aria-current="page"' : "" ?>>Semua</a>
    <?php foreach ($daftarBrand as $b): ?>
      <a class="filter-pil<?= $brand === $b ? " aktif" : "" ?>" href="<?= e(alamatFilter($kategori, $b)) ?>"
         <?= $brand === $b ? 'aria-current="page"' : "" ?>><?= e($b) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if (!$daftar): ?>
    <div class="kosong">
      <p class="mb-2">Belum ada produk untuk pilihan ini<?= $atur["sembunyikan_po"] ? " (produk Pre-order sedang disembunyikan)" : "" ?>.</p>
      <a href="katalog.php">Lihat semua produk</a>
    </div>
  <?php else: ?>
    <div class="row g-3 g-lg-4">
      <?php foreach ($daftar as $p): ?>
        <div class="col-6 col-md-4 col-lg-3"><?php include __DIR__ . "/includes/kartu.php"; ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
