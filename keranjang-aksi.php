<?php
// Menambah, mengubah jumlah, menghapus produk, atau mengosongkan keranjang.
// Hanya menerima POST dari form di halaman detail, keranjang, dan pengaturan.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";

// 1. Hanya menerima kiriman form (POST).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan tombol di halaman detail produk atau halaman keranjang.");
}

$aksi = $_POST["aksi"] ?? "";
if (!is_string($aksi)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$keranjang = $_SESSION["keranjang"] ?? [];
$errors = [];
$kembali = "keranjang.php";

if ($aksi === "tambah") {
    // 2. Ambil isian berdasarkan atribut name di form detail.php.
    $idProduk = $_POST["id_produk"] ?? "";
    $idWarna = $_POST["id_warna"] ?? "";
    $ukuran = $_POST["ukuran"] ?? "";
    $jumlah = $_POST["jumlah"] ?? "";
    if (!is_string($idProduk) || !is_string($idWarna) || !is_string($ukuran) || !is_string($jumlah)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }

    // 3. Periksa isian. Pilihan warna dan rentang ukuran diambil dari database.
    $idProduk = angka($idProduk);
    $idWarna = angka($idWarna);
    $ukuran = trim($ukuran);
    $jumlah = angka($jumlah);
    $produk = false;
    if (is_int($idProduk)) {
        $stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->execute([$idProduk]);
        $produk = $stmt->fetch();
    }

    $warna = null;
    if (!$produk) {
        $errors[] = "Produk yang dipilih tidak ditemukan.";
    } else {
        $kembali = "detail.php?id=" . (int) $produk["id"];
        // Warna harus salah satu warna milik produk ini (warna utama atau warna di tabel warna_produk).
        foreach (daftarWarna($produk, warnaLainUntuk($db, [$produk["id"]])[(int) $produk["id"]] ?? []) as $w) {
            if ($w["id"] === $idWarna) {
                $warna = $w;
            }
        }
        if ($warna === null) {
            $errors[] = "Warna tidak tersedia untuk produk ini. Pilih salah satu warna di halaman detail.";
        } else {
            $kembali .= "&warna=" . $warna["id"];
        }
        if (!ukuranTersedia($produk, $ukuran)) {
            $errors[] = "Ukuran tidak tersedia. Pilih ukuran " . teksUkuran($produk) . ".";
        }
    }
    if (!is_int($jumlah) || $jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        $errors[] = "Jumlah harus 1 sampai " . JUMLAH_MAKS . ".";
    }

    if (!$errors) {
        $kunci = $produk["id"] . "-" . $warna["id"] . "-" . $ukuran;
        $sudahAda = (int) ($keranjang[$kunci]["jumlah"] ?? 0);
        if ($sudahAda + $jumlah > JUMLAH_MAKS) {
            $errors[] = "Maksimal " . JUMLAH_MAKS . " per warna dan ukuran. Keranjang sudah berisi "
                . $sudahAda . " " . $produk["nama"] . " " . $warna["nama"] . " ukuran " . $ukuran . ".";
        } elseif ($sudahAda === 0 && count($keranjang) >= KERANJANG_MAKS_BARIS) {
            $errors[] = "Keranjang paling banyak berisi " . KERANJANG_MAKS_BARIS . " pilihan. Kirim pesanan ini dulu.";
        } else {
            $keranjang[$kunci] = [
                "id_produk" => (int) $produk["id"], "id_warna" => $warna["id"],
                "ukuran" => $ukuran, "jumlah" => $sudahAda + $jumlah,
            ];
            $_SESSION["keranjang"] = $keranjang;
            header("Location: keranjang.php?pesan=ditambah", true, 303);
            exit;
        }
    }
} elseif ($aksi === "kosongkan") {
    unset($_SESSION["keranjang"]);
    header("Location: pengaturan.php?pesan=dikosongkan", true, 303);
    exit;
} elseif ($aksi === "ubah" || $aksi === "hapus") {
    $kunci = $_POST["kunci"] ?? "";
    if (!is_string($kunci)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }
    if (!isset($keranjang[$kunci])) {
        http_response_code(404);
        exit("Produk ini sudah tidak ada di keranjang.");
    }

    if ($aksi === "hapus") {
        unset($keranjang[$kunci]);
        $_SESSION["keranjang"] = $keranjang;
        header("Location: keranjang.php?pesan=dihapus", true, 303);
        exit;
    }

    $jumlah = $_POST["jumlah"] ?? "";
    $jumlah = is_string($jumlah) ? angka($jumlah) : false;
    if (!is_int($jumlah) || $jumlah < 1 || $jumlah > JUMLAH_MAKS) {
        $errors[] = "Jumlah harus 1 sampai " . JUMLAH_MAKS . ". Untuk membatalkan, pakai tombol Hapus.";
    } else {
        $keranjang[$kunci]["jumlah"] = $jumlah;
        $_SESSION["keranjang"] = $keranjang;
        header("Location: keranjang.php?pesan=diubah", true, 303);
        exit;
    }
} else {
    http_response_code(400);
    exit("Aksi tidak dikenal.");
}

// 4. Ada isian yang salah: status 422 dan daftar perbaikan.
http_response_code(422);
$judul = "Periksa pilihan";
$aktif = "keranjang";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="nota">
    <h1 class="halaman-judul">Periksa kembali pilihan</h1>
    <p><?= $aksi === "tambah" ? "Produk belum masuk keranjang" : "Jumlah belum diubah" ?> karena ada isian yang perlu diperbaiki:</p>
    <ul class="daftar-galat">
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
    <a class="btn btn-nila" href="<?= e($kembali) ?>">Kembali</a>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
