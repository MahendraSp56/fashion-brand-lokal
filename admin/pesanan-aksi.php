<?php
// Mengubah status atau menghapus satu pesanan. Hanya menerima POST dari halaman pesanan.php.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol di halaman pesanan.");
}

$id = angka($_POST["id"] ?? "");
$aksi = $_POST["aksi"] ?? "";
if (!is_int($id) || !is_string($aksi)) {
    http_response_code(400);
    exit("Data pesanan tidak valid.");
}

if ($aksi === "hapus") {
    $db->prepare("DELETE FROM pesanan WHERE id = ?")->execute([$id]);
    header("Location: pesanan.php?pesan=dihapus", true, 303);
    exit;
}

if ($aksi === "status") {
    $status = $_POST["status"] ?? "";
    if (!is_string($status) || !in_array($status, STATUS_PESANAN, true)) {
        http_response_code(422);
        exit("Status harus Baru, Diproses, atau Selesai.");
    }
    $db->prepare("UPDATE pesanan SET status = ? WHERE id = ?")->execute([$status, $id]);
    header("Location: pesanan.php?pesan=status", true, 303);
    exit;
}

http_response_code(400);
exit("Aksi tidak dikenal.");
