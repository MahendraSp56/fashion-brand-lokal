<?php
// Keranjang disimpan di sesi sebagai daftar baris berkunci "idProduk-idWarna-ukuran",
// misalnya "1-2-M" => ["id_produk" => 1, "id_warna" => 2, "ukuran" => "M", "jumlah" => 2].
// id_warna 0 berarti warna utama produk. Harga tidak disimpan di sesi:
// setiap kali dibaca, harga diambil lagi dari database.

// Mengembalikan isi keranjang lengkap dengan data produk, warna, subtotal, dan masalah tiap baris.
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
    $warnaLain = warnaLainUntuk($db, $daftarId);

    $hasil = [];
    foreach ($keranjang as $kunci => $b) {
        $p = $produk[(int) $b["id_produk"]] ?? null; // null jika produk sudah dihapus pengelola
        $warna = null;                               // null jika warnanya sudah dihapus pengelola
        if ($p) {
            foreach (daftarWarna($p, $warnaLain[(int) $p["id"]] ?? []) as $w) {
                if ($w["id"] === (int) ($b["id_warna"] ?? -1)) {
                    $warna = $w;
                }
            }
        }
        $jumlah = (int) $b["jumlah"];
        $hasil[] = [
            "kunci" => (string) $kunci,
            "produk" => $p,
            "warna" => $warna,
            "ukuran" => (string) $b["ukuran"],
            "jumlah" => $jumlah,
            "subtotal" => $p ? (int) $p["harga"] * $jumlah : 0,
            "masalah" => masalahBaris($p, $warna, (string) $b["ukuran"], $jumlah),
        ];
    }
    return $hasil;
}

// Teks masalah satu baris keranjang, atau "" jika baris itu boleh dipesan.
// Pengelola bisa mengubah ukuran, menghapus warna, atau menghapus produk setelah pembeli memasukkannya ke keranjang.
function masalahBaris(?array $produk, ?array $warna, string $ukuran, int $jumlah): string
{
    if ($produk === null) {
        return "Salah satu produk di keranjang sudah tidak dijual. Hapus dari keranjang.";
    }
    if ($warna === null) {
        return "Warna " . $produk["nama"] . " yang dipilih sudah tidak tersedia. Hapus, lalu pilih warna lain.";
    }
    if (!ukuranTersedia($produk, $ukuran)) {
        return $produk["nama"] . " ukuran " . $ukuran . " tidak tersedia lagi. Pilih ukuran " . teksUkuran($produk) . ".";
    }
    if ($jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        return "Jumlah " . $produk["nama"] . " harus 1 sampai " . JUMLAH_MAKS . ".";
    }
    return "";
}
