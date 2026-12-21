<?php
// Keluar dari halaman pengelola. Hanya menerima POST dari tombol Keluar.
require __DIR__ . "/../includes/sesi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol Keluar di halaman pengelola.");
}

unset($_SESSION["pengelola"]);
session_regenerate_id(true);
header("Location: masuk.php?pesan=keluar", true, 303);
exit;
