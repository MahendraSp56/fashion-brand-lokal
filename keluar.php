<?php
// Keluar dari akun pembeli. Hanya menerima POST dari tombol Keluar di Profil atau Pengaturan.
// Isi keranjang tetap disimpan.
require __DIR__ . "/includes/sesi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol Keluar di halaman Profil.");
}

unset($_SESSION["pelanggan"], $_SESSION["pemesan"]);
session_regenerate_id(true);
header("Location: masuk.php?pesan=keluar", true, 303);
exit;
