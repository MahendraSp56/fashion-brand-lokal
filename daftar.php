<?php
// Form daftar akun pembeli. Halaman ini sekaligus memproses kirimannya (POST).
// Akun menyimpan data diri pembeli, dan pesanan yang dikirim saat masuk tercatat di Profil.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

if (pelanggan()) {
    header("Location: profil.php", true, 303);
    exit;
}

$errors = [];
$data = [
    "nama" => "", "email" => "", "whatsapp" => "", "jenis_kelamin" => "",
    "tanggal_lahir" => "", "alamat" => "", "kota" => "", "kode_pos" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = periksaDataDiri($_POST, $errors);
    $password = $_POST["password"] ?? "";
    $ulangi = $_POST["ulangi_password"] ?? "";
    if (!is_string($password) || !is_string($ulangi)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    // password_hash() hanya memakai 72 byte pertama, jadi password dibatasi 8 sampai 72 karakter.
    if (strlen($password) < PASSWORD_MIN || strlen($password) > 72) {
        $errors[] = "Password harus 8 sampai 72 karakter.";
    } elseif ($password !== $ulangi) {
        $errors[] = "Ulangi password dengan isi yang sama.";
    }

    if (!$errors) {
        $stmt = $db->prepare("SELECT id FROM pelanggan WHERE email = ?");
        $stmt->execute([$data["email"]]);
        if ($stmt->fetch()) {
            $errors[] = "Email ini sudah terdaftar. Masuk dengan email tersebut atau pakai email lain.";
        }
    }

    if (!$errors) {
        $stmt = $db->prepare(
            "INSERT INTO pelanggan (nama, email, whatsapp, jenis_kelamin, tanggal_lahir, alamat, kota, kode_pos, password_hash)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data["nama"], $data["email"], $data["whatsapp"], $data["jenis_kelamin"],
            $data["tanggal_lahir"] !== "" ? $data["tanggal_lahir"] : null,
            $data["alamat"], $data["kota"], $data["kode_pos"], password_hash($password, PASSWORD_DEFAULT),
        ]);
        masukkanPelanggan((int) $db->lastInsertId(), $data["nama"]);
        header("Location: profil.php?pesan=terdaftar", true, 303);
        exit;
    }
    http_response_code(422);
}

$judul = "Daftar akun";
$aktif = "akun";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="form-akun">
    <h1 class="halaman-judul">Buat akun pembeli</h1>
    <p class="text-secondary">Dengan akun, nama dan nomor WhatsApp terisi otomatis di keranjang, dan semua pesanan tercatat di Profil.</p>

    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert">
        <p class="fw-semibold mb-1">Periksa kembali isian:</p>
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form class="form-produk" action="daftar.php" method="post">
      <?php require __DIR__ . "/includes/form-data-diri.php"; ?>
      <div class="row g-3 mb-3">
        <div class="col-sm-6">
          <label class="form-label" for="password">Password</label>
          <input class="form-control" id="password" name="password" type="password" minlength="8" maxlength="72"
                 required autocomplete="new-password" aria-describedby="bantuan-password">
          <div id="bantuan-password" class="form-text">Minimal 8 karakter.</div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="ulangi_password">Ulangi password</label>
          <input class="form-control" id="ulangi_password" name="ulangi_password" type="password" minlength="8" maxlength="72"
                 required autocomplete="new-password">
        </div>
      </div>
      <button class="btn btn-nila w-100" type="submit">Buat akun</button>
    </form>
    <p class="mt-3 mb-0">Sudah punya akun? <a href="masuk.php">Masuk</a></p>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
