<?php
// Pilihan dan batas aturan yang dipakai di banyak halaman.
const KATEGORI = ["Pakaian", "Sepatu", "Tas", "Aksesori"];
const UKURAN = ["S", "M", "L", "XL"];          // urutan dari kecil ke besar
const STATUS_PRODUK = ["Tersedia", "Pre-order"];
const STATUS_PESANAN = ["Baru", "Diproses", "Selesai"];
const HARGA_TERENDAH = 10000;
const HARGA_TERTINGGI = 5000000;
const JUMLAH_MAKS = 5;                          // per ukuran di keranjang
const KERANJANG_MAKS_BARIS = 10;                // produk-ukuran berbeda dalam satu keranjang
const FOTO_MAKS_BYTE = 2 * 1024 * 1024;         // 2 MB

// Panduan ukuran sepatu, karena sepatu di galeri ini memakai ukuran S sampai XL.
const UKURAN_SEPATU = ["S" => "37–38", "M" => "39–40", "L" => "41–42", "XL" => "43–44"];

// Mengamankan teks sebelum dicetak ke HTML.
function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

// 245000 menjadi "Rp245.000".
function rupiah(int $angka): string
{
    return "Rp" . number_format($angka, 0, ",", ".");
}

// Mengubah teks berisi angka menjadi bilangan bulat.
// Hasil false berarti isian bukan angka bulat. Nol tetap sah, jadi hasilnya
// diperiksa dengan is_int(), bukan dengan !$angka.
function angka($teks)
{
    if (!is_string($teks) || preg_match('/^[0-9]{1,9}$/', trim($teks)) !== 1) {
        return false;
    }
    return (int) trim($teks);
}

// Posisi ukuran di urutan S, M, L, XL (0 sampai 3), atau false jika bukan ukuran yang dikenal.
function posisiUkuran($ukuran)
{
    return is_string($ukuran) ? array_search($ukuran, UKURAN, true) : false;
}

// Apakah ukuran ini termasuk rentang ukuran produk, misalnya XL untuk produk S–L bernilai false.
function ukuranTersedia(array $produk, $ukuran): bool
{
    $posisi = posisiUkuran($ukuran);
    return $posisi !== false
        && $posisi >= posisiUkuran($produk["ukuran_min"])
        && $posisi <= posisiUkuran($produk["ukuran_maks"]);
}

// Teks ukuran: "S–L", atau "M" bila produk hanya punya satu ukuran.
function teksUkuran(array $produk): string
{
    if ($produk["ukuran_min"] === $produk["ukuran_maks"]) {
        return $produk["ukuran_min"];
    }
    return $produk["ukuran_min"] . "–" . $produk["ukuran_maks"];
}

// Nomor pesanan yang mudah dibaca: 7 menjadi "GFL-0007".
function nomorPesanan(int $id): string
{
    return sprintf("GFL-%04d", $id);
}

// Waktu dari database "2026-12-21 15:50:00" menjadi "21/12/2026 15.50".
function teksWaktu(string $waktu): string
{
    return date("d/m/Y H.i", strtotime($waktu));
}

// Nomor 081234567890 menjadi tautan https://wa.me/6281234567890.
function tautanWhatsApp(string $nomor): string
{
    return "https://wa.me/" . preg_replace('/^0/', '62', $nomor);
}

// Menghapus berkas foto dari folder uploads.
function hapusFoto(string $namaBerkas): void
{
    $lokasi = __DIR__ . "/../uploads/" . basename($namaBerkas);
    if ($namaBerkas !== "" && is_file($lokasi)) {
        unlink($lokasi);
    }
}
