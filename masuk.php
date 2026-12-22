<?php
// Form masuk akun pembeli. Halaman ini sekaligus memeriksa kirimannya (POST).
// ?lanjut=keranjang mengembalikan pembeli ke keranjang setelah berhasil masuk.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

// Tujuan setelah masuk hanya boleh salah satu halaman ini, supaya alamat tujuan tidak bisa diarahkan ke situs lain.
$daftarTujuan = ["profil" => "profil.php", "keranjang" => "keranjang.php"];
$lanjut = $_POST["lanjut"] ?? ($_GET["lanjut"] ?? "profil");
$lanjut = is_string($lanjut) && isset($daftarTujuan[$lanjut]) ? $lanjut : "profil";

if (pelanggan()) {
    header("Location: " . $daftarTujuan[$lanjut], true, 303);
    exit;
}

$errors = [];
$email = "";
$info = ($_GET["pesan"] ?? "") === "keluar" ? "Kamu sudah keluar dari akun." : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";
    if (!is_string($email) || !is_string($password)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    $email = strtolower(trim($email));

    if ($email === "" || $password === "") {
        $errors[] = "Isi email dan password.";
        http_response_code(422);
    } else {
        $stmt = $db->prepare("SELECT id, nama, password_hash FROM pelanggan WHERE email = ?");
        $stmt->execute([$email]);
        $akun = $stmt->fetch();

        if ($akun && password_verify($password, $akun["password_hash"])) {
            masukkanPelanggan((int) $akun["id"], $akun["nama"]);
            header("Location: " . $daftarTujuan[$lanjut], true, 303);
            exit;
        }
        $errors[] = "Email atau password salah.";
        http_response_code(401);
    }
}

$judul = "Masuk";
$aktif = "akun";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="form-masuk">
    <h1 class="halaman-judul">Masuk ke akun</h1>
    <p class="text-secondary">Masuk untuk mengisi data pemesan otomatis dan melihat riwayat pesanan.</p>

    <?php if ($info !== ""): ?>
      <div class="alert alert-success" role="status"><?= e($info) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert"><?= e($errors[0]) ?></div>
    <?php endif; ?>

    <form class="form-produk" action="masuk.php" method="post">
      <input type="hidden" name="lanjut" value="<?= e($lanjut) ?>">
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" id="email" name="email" type="email" maxlength="100" required
               autocomplete="email" value="<?= e($email) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-nila w-100" type="submit">Masuk</button>
    </form>
    <p class="mt-3 mb-0">Belum punya akun? <a href="daftar.php">Daftar</a></p>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
