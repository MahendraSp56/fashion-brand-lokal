<?php
// Daftar pesanan masuk beserta isi tiap pesanan. Pengelola bisa mengubah status atau menghapus pesanan.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

// Pesanan dari akun pembeli ikut membawa alamat dari data diri akunnya.
$daftar = $db->query(
    "SELECT p.*, c.email, c.alamat, c.kota, c.kode_pos
     FROM pesanan p LEFT JOIN pelanggan c ON c.id = p.id_pelanggan
     ORDER BY p.dibuat_pada DESC, p.id DESC"
)->fetchAll();
$nilaiTotal = array_sum(array_map("intval", array_column($daftar, "total")));

// Isi pesanan dikelompokkan per nomor pesanan.
$isi = [];
foreach ($db->query("SELECT * FROM pesanan_item ORDER BY id") as $item) {
    $isi[(int) $item["id_pesanan"]][] = $item;
}

$pesanInfo = [
    "status" => "Status pesanan diperbarui.",
    "dihapus" => "Pesanan dihapus.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Pesanan masuk";
$aktif = "pengaturan";
$base = "../";
$subAktif = "pesanan";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>
  <h1 class="halaman-judul">Pesanan masuk</h1>
  <p class="text-secondary"><?= count($daftar) ?> pesanan, nilai total <?= rupiah($nilaiTotal) ?>.</p>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>

  <?php if (!$daftar): ?>
    <div class="kosong">Belum ada pesanan. Pesanan yang dikirim dari halaman Keranjang akan muncul di sini.</div>
  <?php else: ?>
    <div class="table-responsive tabel-wadah">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th scope="col" class="ps-3">Nomor</th>
            <th scope="col">Waktu</th>
            <th scope="col">Pemesan</th>
            <th scope="col">Isi pesanan</th>
            <th scope="col" class="text-end">Total</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end pe-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($daftar as $p): ?>
            <?php $nomor = nomorPesanan((int) $p["id"]); ?>
            <tr>
              <td class="ps-3 fw-semibold text-nowrap"><?= e($nomor) ?></td>
              <td class="small text-nowrap"><?= e(teksWaktu($p["dibuat_pada"])) ?></td>
              <td>
                <?= e($p["nama_pembeli"]) ?><br>
                <a class="small" href="<?= e(tautanWhatsApp($p["whatsapp"])) ?>" target="_blank" rel="noopener"><?= e($p["whatsapp"]) ?></a>
                <?php if ($p["email"] !== null): ?>
                  <div class="small text-secondary">
                    Akun <?= e($p["email"]) ?>
                    <?php if ($p["alamat"] !== ""): ?><br><?= e($p["alamat"]) ?><?= $p["kota"] !== "" ? ", " . e($p["kota"]) : "" ?> <?= e($p["kode_pos"]) ?><?php endif; ?>
                  </div>
                <?php else: ?>
                  <div class="small text-secondary">Tanpa akun</div>
                <?php endif; ?>
              </td>
              <td>
                <ul class="isi-pesanan">
                  <?php foreach ($isi[(int) $p["id"]] ?? [] as $i): ?>
                    <li>
                      <?php if ($i["id_produk"] !== null): ?>
                        <a href="../detail.php?id=<?= (int) $i["id_produk"] ?>"><?= e($i["nama_produk"]) ?></a>
                      <?php else: ?>
                        <?= e($i["nama_produk"]) ?> <span class="text-secondary">(sudah dihapus)</span>
                      <?php endif; ?>
                      <span class="text-secondary"><?= e($i["brand"]) ?>, warna <?= e($i["warna"]) ?>, ukuran <?= e($i["ukuran"]) ?> × <?= (int) $i["jumlah"] ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td class="text-end text-nowrap"><?= rupiah((int) $p["total"]) ?></td>
              <td>
                <form class="d-flex gap-1" action="pesanan-aksi.php" method="post">
                  <input type="hidden" name="id" value="<?= (int) $p["id"] ?>">
                  <input type="hidden" name="aksi" value="status">
                  <label class="visually-hidden" for="status-<?= (int) $p["id"] ?>">Status <?= e($nomor) ?></label>
                  <select class="form-select form-select-sm" id="status-<?= (int) $p["id"] ?>" name="status">
                    <?php foreach (STATUS_PESANAN as $st): ?>
                      <option value="<?= e($st) ?>"<?= $p["status"] === $st ? " selected" : "" ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn btn-sm btn-outline-dark" type="submit">Simpan</button>
                </form>
              </td>
              <td class="text-end pe-3">
                <form action="pesanan-aksi.php" method="post" data-konfirmasi="Hapus pesanan <?= e($nomor) ?>?">
                  <input type="hidden" name="id" value="<?= (int) $p["id"] ?>">
                  <input type="hidden" name="aksi" value="hapus">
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
