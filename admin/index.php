<?php
// Halaman pengelola: daftar semua produk dengan tombol tambah, ubah, dan hapus.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

$daftar = $db->query("SELECT * FROM produk ORDER BY dibuat_pada DESC, id DESC")->fetchAll();

// Pesan singkat setelah tambah, ubah, atau hapus (dikirim lewat alamat ?pesan=...).
$pesanInfo = [
    "ditambah" => "Produk baru ditambahkan.",
    "diubah" => "Perubahan disimpan.",
    "dihapus" => "Produk dihapus.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Data produk";
$aktif = "pengelola";
$base = "../";
$subAktif = "produk";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="halaman-judul mb-0">Data produk</h1>
    <a class="btn btn-nila" href="form.php">Tambah produk</a>
  </div>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>

  <?php if (!$daftar): ?>
    <div class="kosong">
      <p class="mb-2">Belum ada produk di galeri.</p>
      <a href="form.php">Tambah produk pertama</a>
    </div>
  <?php else: ?>
    <div class="table-responsive tabel-wadah">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th scope="col" class="ps-3">Produk</th>
            <th scope="col">Kategori</th>
            <th scope="col">Ukuran</th>
            <th scope="col" class="text-end">Harga</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end pe-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $p): ?>
            <tr>
              <td class="ps-3">
                <div class="d-flex align-items-center gap-3">
                  <img class="thumb" src="../uploads/<?= e($p["foto"]) ?>" alt="" width="48" height="60">
                  <div>
                    <div class="fw-semibold"><?= e($p["nama"]) ?></div>
                    <div class="small text-secondary"><?= e($p["brand"]) ?></div>
                  </div>
                </div>
              </td>
              <td><?= e($p["kategori"]) ?></td>
              <td><?= e(teksUkuran($p)) ?></td>
              <td class="text-end text-nowrap"><?= rupiah((int) $p["harga"]) ?></td>
              <td><span class="status <?= $p["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($p["status"]) ?></span></td>
              <td class="text-end text-nowrap pe-3">
                <a class="btn btn-sm btn-outline-dark" href="form.php?id=<?= (int) $p["id"] ?>">Ubah</a>
                <form class="d-inline" action="hapus.php" method="post"
                      data-konfirmasi="Hapus <?= e($p["nama"]) ?>? Fotonya ikut terhapus dan tidak bisa dikembalikan.">
                  <input type="hidden" name="id" value="<?= (int) $p["id"] ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
