<?php
// Sesi PHP menyimpan isi keranjang, akun pembeli yang sedang masuk, dan status masuk pengelola.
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

// Akun pembeli yang sedang masuk: ["id" => 1, "nama" => "Rani Pratiwi"], atau null.
function pelanggan(): ?array
{
    return $_SESSION["pelanggan"] ?? null;
}

// Dipanggil di awal halaman Profil. Pembeli yang belum masuk diarahkan ke form masuk.
function wajibMasukPelanggan(): void
{
    if (pelanggan() === null) {
        header("Location: masuk.php", true, 303);
        exit;
    }
}

// Mencatat pembeli sebagai sudah masuk. ID sesi diganti supaya ID lama tidak bisa dipakai lagi.
function masukkanPelanggan(int $id, string $nama): void
{
    session_regenerate_id(true);
    $_SESSION["pelanggan"] = ["id" => $id, "nama" => $nama];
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
