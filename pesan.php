<?php
// Menerima data pemesan dari halaman keranjang, memeriksa ulang setiap produk di keranjang,
// menghitung total, menyimpan ke tabel pesanan dan pesanan_item, lalu membalas dengan nota.
require __DIR__ . "/includes/koneksi.php";
require __DIR__ . "/includes/fungsi.php";
require __DIR__ . "/includes/sesi.php";
require __DIR__ . "/includes/keranjang.php";

// 1. Hanya menerima kiriman form (POST).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form di halaman keranjang.");
}

// 2. Ambil isian berdasarkan atribut name di form keranjang.php.
$nama = $_POST["nama"] ?? "";
$whatsapp = $_POST["whatsapp"] ?? "";
if (!is_string($nama) || !is_string($whatsapp)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// 3. Rapikan dan periksa. Isi pesanan diambil dari keranjang di sesi, harganya dari database,
// jadi pembeli tidak bisa mengubah harga lewat browser.
$nama = trim($nama);
$whatsapp = trim($whatsapp);
$barang = isiKeranjang($db);
$errors = [];

if (!$barang) {
    $errors[] = "Keranjang masih kosong. Pilih produk di katalog dulu.";
}
foreach ($barang as $b) {
    if ($b["masalah"] !== "") {
        $errors[] = $b["masalah"];
    }
}
if ($nama === "" || mb_strlen($nama, "UTF-8") > 60) {
    $errors[] = "Nama wajib diisi, maksimal 60 karakter.";
}
if (preg_match('/^[0-9]{10,13}$/', $whatsapp) !== 1) {
    $errors[] = "Nomor WhatsApp harus 10–13 angka.";
}

// 4. Gagal: status 422. Lolos: simpan dalam satu transaksi, kosongkan keranjang, tampilkan nota.
if ($errors) {
    http_response_code(422);
    $_SESSION["pemesan"] = ["nama" => $nama, "whatsapp" => $whatsapp];
} else {
    $total = 0;
    foreach ($barang as $b) {
        $total += $b["subtotal"]; // aturan utama: subtotal = harga × jumlah, total = jumlah semua subtotal
    }

    // Pesanan dari pembeli yang sedang masuk dicatat dengan id akunnya, supaya muncul di Profil.
    $akun = pelanggan();
    $db->beginTransaction();
    $stmt = $db->prepare("INSERT INTO pesanan (id_pelanggan, nama_pembeli, whatsapp, total) VALUES (?, ?, ?, ?)");
    $stmt->execute([$akun ? $akun["id"] : null, $nama, $whatsapp, $total]);
    $idPesanan = (int) $db->lastInsertId();

    $stmt = $db->prepare(
        "INSERT INTO pesanan_item (id_pesanan, id_produk, nama_produk, brand, warna, ukuran, jumlah, harga_satuan, subtotal)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    foreach ($barang as $b) {
        $p = $b["produk"];
        $stmt->execute([
            $idPesanan, $p["id"], $p["nama"], $p["brand"], $b["warna"]["nama"], $b["ukuran"], $b["jumlah"], $p["harga"], $b["subtotal"],
        ]);
    }
    $db->commit();

    unset($_SESSION["keranjang"], $_SESSION["pemesan"]);

    $stmt = $db->prepare("SELECT * FROM pesanan WHERE id = ?");
    $stmt->execute([$idPesanan]);
    $pesanan = $stmt->fetch();
    $stmt = $db->prepare("SELECT * FROM pesanan_item WHERE id_pesanan = ? ORDER BY id");
    $stmt->execute([$idPesanan]);
    $item = $stmt->fetchAll();
}

$judul = $errors ? "Periksa pesanan" : "Nota " . nomorPesanan((int) $pesanan["id"]);
$aktif = "keranjang";
require __DIR__ . "/includes/header.php";
?>
<div class="container">
  <div class="nota">
    <?php if ($errors): ?>
      <h1 class="halaman-judul">Periksa kembali pesanan</h1>
      <p>Pesanan belum dikirim karena ada isian yang perlu diperbaiki:</p>
      <ul class="daftar-galat">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($barang): ?>
        <a class="btn btn-nila" href="keranjang.php">Kembali ke keranjang</a>
      <?php else: ?>
        <a class="btn btn-nila" href="katalog.php">Buka katalog</a>
      <?php endif; ?>
    <?php else: ?>
      <p class="nota-status">Pesanan diterima</p>
      <h1 class="halaman-judul">Nota <?= e(nomorPesanan((int) $pesanan["id"])) ?></h1>
      <p>Terima kasih, <?= e($pesanan["nama_pembeli"]) ?>. Brand akan menghubungi <?= e($pesanan["whatsapp"]) ?> lewat WhatsApp untuk konfirmasi dan pembayaran.</p>
      <table class="table nota-tabel">
        <thead>
          <tr>
            <th scope="col">Produk</th>
            <th scope="col" class="text-end">Jumlah × harga</th>
            <th scope="col" class="text-end">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($item as $i): ?>
            <tr class="nota-baris">
              <td><?= e($i["nama_produk"]) ?><br><span class="small text-secondary"><?= e($i["brand"]) ?>, warna <?= e($i["warna"]) ?>, ukuran <?= e($i["ukuran"]) ?></span></td>
              <td class="text-end text-nowrap"><?= (int) $i["jumlah"] ?> × <?= rupiah((int) $i["harga_satuan"]) ?></td>
              <td class="text-end text-nowrap"><?= rupiah((int) $i["subtotal"]) ?></td>
            </tr>
          <?php endforeach; ?>
          <tr class="nota-total">
            <th scope="row" colspan="2">Total</th>
            <td class="text-end text-nowrap"><?= rupiah((int) $pesanan["total"]) ?></td>
          </tr>
        </tbody>
      </table>
      <p class="small text-secondary">Dicatat <?= e(teksWaktu($pesanan["dibuat_pada"])) ?>, status <?= e($pesanan["status"]) ?>.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-nila" href="katalog.php">Lihat produk lain</a>
        <?php if ($pesanan["id_pelanggan"] !== null): ?>
          <a class="btn btn-outline-dark" href="profil.php#riwayat">Lihat di profil</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . "/includes/footer.php"; ?>
