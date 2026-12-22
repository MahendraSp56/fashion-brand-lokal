<?php
// Form masuk pengelola. Halaman ini sekaligus memeriksa kirimannya (POST).
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";

if (sudahMasuk()) {
    header("Location: index.php", true, 303);
    exit;
}

$errors = [];
$username = "";
$info = ($_GET["pesan"] ?? "") === "keluar" ? "Anda sudah keluar dari halaman pengelola." : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    if (!is_string($username) || !is_string($password)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    $username = trim($username);

    if ($username === "" || $password === "") {
        $errors[] = "Isi username dan password.";
        http_response_code(422);
    } else {
        $stmt = $db->prepare("SELECT id, username, password_hash FROM pengguna WHERE username = ?");
        $stmt->execute([$username]);
        $akun = $stmt->fetch();

        // password_verify() mencocokkan password yang diketik dengan hash di database.
        if ($akun && password_verify($password, $akun["password_hash"])) {
            session_regenerate_id(true); // ID sesi diganti setelah berhasil masuk
            $_SESSION["pengelola"] = ["id" => (int) $akun["id"], "username" => $akun["username"]];
            header("Location: index.php", true, 303);
            exit;
        }
        $errors[] = "Username atau password salah.";
        http_response_code(401);
    }
}

$judul = "Masuk pengelola";
$aktif = "pengaturan";
$base = "../";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <div class="form-masuk">
    <h1 class="halaman-judul">Masuk pengelola</h1>
    <p class="text-secondary">Halaman ini khusus pengelola galeri. Pembeli masuk lewat menu <a href="../masuk.php">Masuk</a>.</p>

    <?php if ($info !== ""): ?>
      <div class="alert alert-success" role="status"><?= e($info) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert alert-danger" role="alert"><?= e($errors[0]) ?></div>
    <?php endif; ?>

    <form class="form-produk" action="masuk.php" method="post">
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" type="text" maxlength="30" required
               autocomplete="username" value="<?= e($username) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
      </div>
      <button class="btn btn-nila w-100" type="submit">Masuk</button>
    </form>
  </div>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
