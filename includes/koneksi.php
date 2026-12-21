<?php
// Koneksi ke database MySQL (XAMPP) memakai PDO.
// Sesuaikan empat nilai ini jika pengaturan MySQL di laptop berbeda.
$dbHost = "localhost";
$dbNama = "galeri_fashion";
$dbUser = "root";
$dbPass = "";

try {
    $db = new PDO(
        "mysql:host=$dbHost;dbname=$dbNama;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,      // kesalahan database dilempar sebagai exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // hasil query berupa array berkunci nama kolom
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database belum siap. Nyalakan MySQL di XAMPP dan impor database.sql lebih dulu.");
}
