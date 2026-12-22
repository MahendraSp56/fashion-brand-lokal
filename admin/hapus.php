<?php
// Menghapus satu produk beserta semua warna dan fotonya. Hanya menerima POST dari tombol Hapus.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol Hapus di halaman pengelola.");
}

$id = angka($_POST["id"] ?? "");
if (!is_int($id)) {
    http_response_code(400);
    exit("ID produk tidak valid.");
}

$stmt = $db->prepare("SELECT foto FROM produk WHERE id = ?");
$stmt->execute([$id]);
$produk = $stmt->fetch();
if (!$produk) {
    http_response_code(404);
    exit("Produk tidak ditemukan.");
}

// Foto warna lain dicatat dulu, karena barisnya ikut terhapus bersama produk (ON DELETE CASCADE).
$stmt = $db->prepare("SELECT foto FROM warna_produk WHERE id_produk = ?");
$stmt->execute([$id]);
$fotoWarna = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Pesanan lama tetap tersimpan: id_produk di pesanan_item menjadi NULL, nama, warna, dan harga sudah disalin di nota.
$db->prepare("DELETE FROM produk WHERE id = ?")->execute([$id]);
hapusFoto($produk["foto"]);
foreach ($fotoWarna as $foto) {
    hapusFoto($foto);
}

header("Location: index.php?pesan=dihapus", true, 303);
exit;
