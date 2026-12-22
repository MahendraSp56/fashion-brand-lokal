<?php
// Pengaturan (ikon roda gigi di menu): akun, tampilan katalog, keranjang, dan pintu masuk Pengelola.
// Pengaturan katalog disimpan di cookie browser selama satu tahun. Halaman ini sekaligus memproses form-nya (POST).
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

$errors = [];
$atur = pengaturan();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $urutan = $_POST["urutan"] ?? "terbaru";
    $sembunyikan = $_POST["sembunyikan_po"] ?? "";
    $ukuran = $_POST["ukuran_favorit"] ?? "";
    if (!is_string($aksi) || !is_string($urutan) || !is_string($sembunyikan) || !is_string($ukuran)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    $opsiCookie = ["path" => folderWeb(), "httponly" => true, "samesite" => "Lax"];

    if ($aksi === "bawaan") {
        setcookie(COOKIE_PENGATURAN, "", ["expires" => time() - 3600] + $opsiCookie);
        header("Location: pengaturan.php?pesan=bawaan", true, 303);
        exit;
    }
    if ($aksi !== "simpan") {
        http_response_code(400);
        exit("Aksi tidak dikenal.");
    }

    if (!isset(URUTAN_KATALOG[$urutan])) {
        $errors[] = "Pilih urutan katalog dari daftar.";
    }
    if ($ukuran !== "" && posisiUkuran($ukuran) === false) {
        $errors[] = "Ukuran favorit harus S, M, L, atau XL, atau pilih Tidak ada.";
    }

    if (!$errors) {
        $nilai = json_encode([
            "urutan" => $urutan, "sembunyikan_po" => $sembunyikan === "1", "ukuran_favorit" => $ukuran,
        ]);
        setcookie(COOKIE_PENGATURAN, $nilai, ["expires" => time() + 365 * 24 * 60 * 60] + $opsiCookie);
        header("Location: pengaturan.php?pesan=disimpan", true, 303);
        exit;
    }
    http_response_code(422);
    $atur = ["urutan" => $urutan, "sembunyikan_po" => $sembunyikan === "1", "ukuran_favorit" => posisiUkuran($ukuran) !== false ? $ukuran : ""];
}

$akun = pelanggan();
$pesanInfo = [
    "disimpan" => "Pengaturan disimpan. Katalog memakai pengaturan baru.",
    "bawaan" => "Pengaturan dikembalikan ke bawaan.",
    "dikosongkan" => "Keranjang dikosongkan.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Pengaturan";
$aktif = "pengaturan";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <h1 class="halaman-judul">Pengaturan</h1>
  <p class="text-secondary">Atur akun, tampilan katalog, dan keranjang. Halaman Pengelola untuk pengelola galeri juga ada di sini.</p>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1">Pengaturan belum disimpan:</p>
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-7">
      <section class="panel-atur" id="katalog" aria-labelledby="judul-katalog">
        <h2 class="blok-judul" id="judul-katalog">Tampilan katalog</h2>
        <form action="pengaturan.php" method="post">
          <fieldset class="mb-3">
            <legend class="form-label">Urutkan produk</legend>
            <?php foreach (URUTAN_KATALOG as $kunci => [$teks]): ?>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="urutan" id="urutan-<?= e($kunci) ?>" value="<?= e($kunci) ?>"
                       <?= $atur["urutan"] === $kunci ? "checked" : "" ?>>
                <label class="form-check-label" for="urutan-<?= e($kunci) ?>"><?= e($teks) ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="sembunyikan_po" id="sembunyikan_po" value="1"
                   <?= $atur["sembunyikan_po"] ? "checked" : "" ?>>
            <label class="form-check-label" for="sembunyikan_po">Sembunyikan produk Pre-order di katalog</label>
          </div>
          <div class="mb-3">
            <label class="form-label" for="ukuran_favorit">Ukuran favorit</label>
            <select class="form-select pilih-favorit" id="ukuran_favorit" name="ukuran_favorit" aria-describedby="bantuan-ukuran">
              <option value="">Tidak ada</option>
              <?php foreach (UKURAN as $u): ?>
                <option value="<?= $u ?>"<?= $atur["ukuran_favorit"] === $u ? " selected" : "" ?>><?= $u ?></option>
              <?php endforeach; ?>
            </select>
            <div id="bantuan-ukuran" class="form-text">Langsung terpilih di halaman detail jika produknya tersedia di ukuran ini.</div>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-nila" type="submit" name="aksi" value="simpan">Simpan pengaturan</button>
            <button class="btn btn-outline-secondary" type="submit" name="aksi" value="bawaan" formnovalidate>Kembalikan ke bawaan</button>
          </div>
        </form>
      </section>

      <section class="panel-atur" id="keranjang" aria-labelledby="judul-keranjang">
        <h2 class="blok-judul" id="judul-keranjang">Keranjang</h2>
        <?php if (jumlahKeranjang() > 0): ?>
          <p>Keranjang berisi <?= jumlahKeranjang() ?> barang. <a href="keranjang.php">Buka keranjang</a></p>
          <form action="keranjang-aksi.php" method="post" data-konfirmasi="Kosongkan keranjang? Semua produk di keranjang akan dihapus.">
            <input type="hidden" name="aksi" value="kosongkan">
            <button class="btn btn-outline-danger" type="submit">Kosongkan keranjang</button>
          </form>
        <?php else: ?>
          <p class="mb-0">Keranjang kosong. <a href="katalog.php">Pilih produk di katalog</a></p>
        <?php endif; ?>
      </section>
    </div>

    <div class="col-lg-5">
      <section class="panel-atur" id="akun" aria-labelledby="judul-akun">
        <h2 class="blok-judul" id="judul-akun">Akun</h2>
        <?php if ($akun): ?>
          <p>Masuk sebagai <strong><?= e($akun["nama"]) ?></strong>.</p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-nila" href="profil.php">Buka profil</a>
            <form action="keluar.php" method="post">
              <button class="btn btn-outline-dark" type="submit">Keluar dari akun</button>
            </form>
          </div>
        <?php else: ?>
          <p>Belum masuk. Akun menyimpan data diri dan riwayat pesanan.</p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-nila" href="masuk.php">Masuk</a>
            <a class="btn btn-outline-dark" href="daftar.php">Daftar akun baru</a>
          </div>
        <?php endif; ?>
      </section>

      <section class="panel-atur panel-pengelola" id="pengelola" aria-labelledby="judul-pengelola">
        <h2 class="blok-judul" id="judul-pengelola">Pengelola</h2>
        <p>Khusus pengelola galeri: menambah, mengubah, dan menghapus produk beserta warnanya, serta memproses pesanan.</p>
        <?php if (sudahMasuk()): ?>
          <p class="small text-secondary">Masuk sebagai pengelola <strong><?= e($_SESSION["pengelola"]["username"]) ?></strong>.</p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-nila" href="admin/index.php">Data produk</a>
            <a class="btn btn-outline-dark" href="admin/pesanan.php">Pesanan masuk</a>
            <form action="admin/keluar.php" method="post">
              <button class="btn btn-outline-secondary" type="submit">Keluar pengelola</button>
            </form>
          </div>
        <?php else: ?>
          <a class="btn btn-outline-dark" href="admin/masuk.php">Masuk pengelola</a>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
