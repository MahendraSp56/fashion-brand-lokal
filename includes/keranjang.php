<?php
// Keranjang disimpan di sesi sebagai daftar baris berkunci "idProduk-ukuran",
// misalnya "1-M" => ["id_produk" => 1, "ukuran" => "M", "jumlah" => 2].
// Harga tidak disimpan di sesi: setiap kali dibaca, harga diambil lagi dari database.

// Mengembalikan isi keranjang lengkap dengan data produk, subtotal, dan masalah tiap baris.
function isiKeranjang(PDO $db): array
{
    $keranjang = $_SESSION["keranjang"] ?? [];
    if (!$keranjang) {
        return [];
    }

    $daftarId = array_values(array_unique(array_map(fn($b) => (int) $b["id_produk"], $keranjang)));
    $tanda = implode(", ", array_fill(0, count($daftarId), "?"));
    $stmt = $db->prepare("SELECT * FROM produk WHERE id IN ($tanda)");
    $stmt->execute($daftarId);
    $produk = [];
    foreach ($stmt->fetchAll() as $p) {
        $produk[(int) $p["id"]] = $p;
    }

    $hasil = [];
    foreach ($keranjang as $kunci => $b) {
        $p = $produk[(int) $b["id_produk"]] ?? null; // null jika produk sudah dihapus pengelola
        $jumlah = (int) $b["jumlah"];
        $hasil[] = [
            "kunci" => (string) $kunci,
            "produk" => $p,
            "ukuran" => (string) $b["ukuran"],
            "jumlah" => $jumlah,
            "subtotal" => $p ? (int) $p["harga"] * $jumlah : 0,
            "masalah" => masalahBaris($p, (string) $b["ukuran"], $jumlah),
        ];
    }
    return $hasil;
}

// Teks masalah satu baris keranjang, atau "" jika baris itu boleh dipesan.
// Pengelola bisa mengubah ukuran atau menghapus produk setelah pembeli memasukkannya ke keranjang.
function masalahBaris(?array $produk, string $ukuran, int $jumlah): string
{
    if ($produk === null) {
        return "Salah satu produk di keranjang sudah tidak dijual. Hapus dari keranjang.";
    }
    if (!ukuranTersedia($produk, $ukuran)) {
        return $produk["nama"] . " ukuran " . $ukuran . " tidak tersedia lagi. Pilih ukuran " . teksUkuran($produk) . ".";
    }
    if ($jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        return "Jumlah " . $produk["nama"] . " harus 1 sampai " . JUMLAH_MAKS . ".";
    }
    return "";
}
