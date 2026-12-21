<?php
// Sesi PHP menyimpan dua hal: isi keranjang pembeli dan status masuk pengelola.
// Cookie sesi tidak bisa dibaca JavaScript (httponly) dan tidak ikut terkirim
// saat situs lain mengirim form ke web ini (SameSite=Lax).
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name("galeri_fashion");
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
    session_start();
}

function sudahMasuk(): bool
{
    return isset($_SESSION["pengelola"]);
}

// Dipanggil di awal setiap halaman folder admin.
// Pengunjung yang belum masuk diarahkan ke form masuk.
function wajibMasuk(): void
{
    if (!sudahMasuk()) {
        header("Location: masuk.php", true, 303);
        exit;
    }
}

// Jumlah barang di keranjang, untuk angka di menu.
function jumlahKeranjang(): int
{
    $total = 0;
    foreach ($_SESSION["keranjang"] ?? [] as $baris) {
        $total += (int) $baris["jumlah"];
    }
    return $total;
}
