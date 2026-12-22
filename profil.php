<?php
// Profil pembeli: ubah data diri, ganti password, dan riwayat pesanan dari akun ini.
// Halaman ini sekaligus memproses form data diri (POST).
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";
wajibMasukPelanggan();

$stmt = $db->prepare("SELECT * FROM pelanggan WHERE id = ?");
$stmt->execute([pelanggan()["id"]]);
$akun = $stmt->fetch();
if (!$akun) {
    // Akun sudah tidak ada di database (misalnya database diimpor ulang): sesi dibersihkan.
    unset($_SESSION["pelanggan"]);
    header("Location: masuk.php", true, 303);
    exit;
}

$errors = [];
$data = $akun;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = array_merge($akun, periksaDataDiri($_POST, $errors));
    $passwordLama = $_POST["password_lama"] ?? "";
    $passwordBaru = $_POST["password_baru"] ?? "";
    $ulangi = $_POST["ulangi_password"] ?? "";
    if (!is_string($passwordLama) || !is_string($passwordBaru) || !is_string($ulangi)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }

    $stmt = $db->prepare("SELECT id FROM pelanggan WHERE email = ? AND id <> ?");
    $stmt->execute([$data["email"], $akun["id"]]);
    if ($stmt->fetch()) {
        $errors[] = "Email ini sudah dipakai akun lain.";
    }

    // Password hanya diganti jika kolom password baru diisi.
    $gantiPassword = $passwordBaru !== "";
    if ($gantiPassword) {
        if (!password_verify($passwordLama, $akun["password_hash"])) {
            $errors[] = "Password lama salah, jadi password belum diganti.";
        } elseif (strlen($passwordBaru) < PASSWORD_MIN || strlen($passwordBaru) > 72) {
            $errors[] = "Password baru harus 8 sampai 72 karakter.";
        } elseif ($passwordBaru !== $ulangi) {
            $errors[] = "Ulangi password baru dengan isi yang sama.";
        }
    }

    if (!$errors) {
        $stmt = $db->prepare(
            "UPDATE pelanggan SET nama = ?, email = ?, whatsapp = ?, jenis_kelamin = ?, tanggal_lahir = ?,
             alamat = ?, kota = ?, kode_pos = ? WHERE id = ?"
        );
        $stmt->execute([
            $data["nama"], $data["email"], $data["whatsapp"], $data["jenis_kelamin"],
            $data["tanggal_lahir"] !== "" ? $data["tanggal_lahir"] : null,
            $data["alamat"], $data["kota"], $data["kode_pos"], $akun["id"],
        ]);
        if ($gantiPassword) {
            $db->prepare("UPDATE pelanggan SET password_hash = ? WHERE id = ?")
               ->execute([password_hash($passwordBaru, PASSWORD_DEFAULT), $akun["id"]]);
        }
        $_SESSION["pelanggan"]["nama"] = $data["nama"];
        unset($_SESSION["pemesan"]); // isian keranjang berikutnya memakai data diri yang baru
        header("Location: profil.php?pesan=" . ($gantiPassword ? "password" : "disimpan"), true, 303);
        exit;
    }
    http_response_code(422);
}

// Riwayat pesanan akun ini beserta isinya.
$stmt = $db->prepare("SELECT * FROM pesanan WHERE id_pelanggan = ? ORDER BY dibuat_pada DESC, id DESC");
$stmt->execute([$akun["id"]]);
$riwayat = $stmt->fetchAll();
$isi = [];
if ($riwayat) {
    $daftarId = array_map("intval", array_column($riwayat, "id"));
    $tanda = implode(", ", array_fill(0, count($daftarId), "?"));
    $stmt = $db->prepare("SELECT * FROM pesanan_item WHERE id_pesanan IN ($tanda) ORDER BY id");
    $stmt->execute($daftarId);
    foreach ($stmt->fetchAll() as $item) {
        $isi[(int) $item["id_pesanan"]][] = $item;
    }
}

$pesanInfo = [
    "terdaftar" => "Akun berhasil dibuat. Selamat datang!",
    "disimpan" => "Data diri disimpan.",
    "password" => "Data diri dan password baru disimpan.",
];
$kode = $_GET["pesan"] ?? "";
$info = is_string($kode) ? ($pesanInfo[$kode] ?? "") : "";

$judul = "Profil";
$aktif = "akun";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div>
      <h1 class="halaman-judul mb-1">Profil</h1>
      <p class="text-secondary mb-0">
        <?= e($akun["nama"]) ?> (<?= e($akun["email"]) ?>). Akun dibuat <?= e(teksTanggal($akun["dibuat_pada"])) ?>.
      </p>
    </div>
    <form action="keluar.php" method="post">
      <button class="btn btn-outline-dark" type="submit">Keluar dari akun</button>
    </form>
  </div>

  <?php if ($info !== ""): ?>
    <div class="alert alert-success" role="status"><?= e($info) ?></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1">Perubahan belum disimpan:</p>
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-5">
      <form class="form-produk" action="profil.php" method="post">
        <h2 class="blok-judul">Data diri</h2>
        <?php require __DIR__ . "/includes/form-data-diri.php"; ?>

        <fieldset class="ganti-password">
          <legend class="form-label">Ganti password <span class="text-secondary fw-normal">(kosongkan jika tidak diganti)</span></legend>
          <div class="mb-3">
            <label class="form-label fw-normal" for="password_lama">Password lama</label>
            <input class="form-control" id="password_lama" name="password_lama" type="password" autocomplete="current-password">
          </div>
          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-normal" for="password_baru">Password baru</label>
              <input class="form-control" id="password_baru" name="password_baru" type="password" minlength="8" maxlength="72"
                     autocomplete="new-password">
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-normal" for="ulangi_password">Ulangi password baru</label>
              <input class="form-control" id="ulangi_password" name="ulangi_password" type="password" minlength="8" maxlength="72"
                     autocomplete="new-password">
            </div>
          </div>
        </fieldset>
        <button class="btn btn-nila w-100" type="submit">Simpan data diri</button>
      </form>
    </div>

    <div class="col-lg-7">
      <h2 class="blok-judul" id="riwayat">Riwayat pesanan</h2>
      <?php if (!$riwayat): ?>
        <div class="kosong">
          <p class="mb-2">Belum ada pesanan dari akun ini.</p>
          <a href="katalog.php">Pilih produk di katalog</a>
        </div>
      <?php else: ?>
        <ul class="daftar-riwayat">
          <?php foreach ($riwayat as $p): ?>
            <li class="riwayat-pesanan">
              <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2">
                <p class="baris-nama mb-0"><?= e(nomorPesanan((int) $p["id"])) ?></p>
                <span class="status status-pesanan"><?= e($p["status"]) ?></span>
              </div>
              <p class="small text-secondary mb-2"><?= e(teksWaktu($p["dibuat_pada"])) ?></p>
              <ul class="isi-pesanan mb-2">
                <?php foreach ($isi[(int) $p["id"]] ?? [] as $i): ?>
                  <li><?= e($i["nama_produk"]) ?> <span class="text-secondary"><?= e($i["brand"]) ?>, warna <?= e($i["warna"]) ?>, ukuran <?= e($i["ukuran"]) ?> × <?= (int) $i["jumlah"] ?></span></li>
                <?php endforeach; ?>
              </ul>
              <p class="riwayat-total mb-0">Total <?= rupiah((int) $p["total"]) ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
