<?php
// Form tambah dan ubah produk. Halaman ini sekaligus memproses kirimannya (POST).
// Tanpa ?id= berarti tambah; dengan ?id= berarti ubah.
// Form ini mengatur warna utama dan fotonya. Warna lain diatur di halaman warna.php.
require __DIR__ . "/../includes/koneksi.php";
require __DIR__ . "/../includes/fungsi.php";
require __DIR__ . "/../includes/sesi.php";
wajibMasuk();

$errors = [];
$produkLama = null;

// Saat form dibuka (GET) id diambil dari alamat, saat dikirim (POST) dari input hidden.
$idTeks = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["id"] ?? "") : ($_GET["id"] ?? "");
if ($idTeks !== "") {
    $id = angka($idTeks);
    if (is_int($id)) {
        $stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->execute([$id]);
        $produkLama = $stmt->fetch() ?: null;
    }
    if ($produkLama === null) {
        http_response_code(404);
        exit("Produk tidak ditemukan.");
    }
}
$modeUbah = $produkLama !== null;

// Brand yang sudah ada, untuk saran di kolom brand.
$daftarBrand = $db->query("SELECT DISTINCT brand FROM produk ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);

// Isian awal form: data lama saat mengubah, atau kosong saat menambah.
$data = $produkLama ?? [
    "nama" => "", "brand" => "", "kategori" => "", "ukuran_min" => "S",
    "ukuran_maks" => "XL", "harga" => "", "status" => "Tersedia",
    "warna" => "", "kode_warna" => "#262626", "foto" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? "";
    $brand = $_POST["brand"] ?? "";
    $kategori = $_POST["kategori"] ?? "";
    $ukuranMin = $_POST["ukuran_min"] ?? "";
    $ukuranMaks = $_POST["ukuran_maks"] ?? "";
    $harga = $_POST["harga"] ?? "";
    $status = $_POST["status"] ?? "";
    $warna = $_POST["warna"] ?? "";
    $kodeWarnaTeks = $_POST["kode_warna"] ?? "";

    foreach ([$nama, $brand, $kategori, $ukuranMin, $ukuranMaks, $harga, $status, $warna, $kodeWarnaTeks] as $isian) {
        if (!is_string($isian)) {
            http_response_code(400);
            exit("Semua isian harus berupa teks.");
        }
    }

    $nama = trim($nama);
    $brand = trim($brand);
    $warna = trim($warna);
    // Isian disimpan supaya form tampil lagi dengan nilai yang sama jika ada kesalahan.
    $data = array_merge($data, [
        "nama" => $nama, "brand" => $brand, "kategori" => $kategori, "ukuran_min" => $ukuranMin,
        "ukuran_maks" => $ukuranMaks, "harga" => $harga, "status" => $status,
        "warna" => $warna, "kode_warna" => $kodeWarnaTeks,
    ]);

    if ($nama === "" || mb_strlen($nama, "UTF-8") > 60) {
        $errors[] = "Nama produk wajib diisi, maksimal 60 karakter.";
    }
    if ($brand === "" || mb_strlen($brand, "UTF-8") > 40) {
        $errors[] = "Nama brand wajib diisi, maksimal 40 karakter.";
    }
    if (!in_array($kategori, KATEGORI, true)) {
        $errors[] = "Pilih kategori dari daftar.";
    }
    $posMin = posisiUkuran($ukuranMin);
    $posMaks = posisiUkuran($ukuranMaks);
    if ($posMin === false || $posMaks === false) {
        $errors[] = "Ukuran harus S, M, L, atau XL.";
    } elseif ($posMin > $posMaks) {
        $errors[] = "Ukuran terkecil tidak boleh lebih besar dari ukuran terbesar.";
    }
    $hargaAngka = angka($harga);
    if (!is_int($hargaAngka) || $hargaAngka < HARGA_TERENDAH || $hargaAngka > HARGA_TERTINGGI) {
        $errors[] = "Harga harus Rp10.000 sampai Rp5.000.000, ditulis tanpa titik.";
    }
    if (!in_array($status, STATUS_PRODUK, true)) {
        $errors[] = "Pilih status Tersedia atau Pre-order.";
    }
    if ($warna === "" || mb_strlen($warna, "UTF-8") > 30) {
        $errors[] = "Nama warna utama wajib diisi, maksimal 30 karakter.";
    } elseif ($modeUbah) {
        // Nama warna utama tidak boleh sama dengan nama warna lain milik produk ini.
        $stmt = $db->prepare("SELECT id FROM warna_produk WHERE id_produk = ? AND nama = ?");
        $stmt->execute([$produkLama["id"], $warna]);
        if ($stmt->fetch()) {
            $errors[] = "Warna " . $warna . " sudah ada di daftar warna lain produk ini.";
        }
    }
    $kodeWarna = kodeWarna($kodeWarnaTeks);
    if ($kodeWarna === false) {
        $errors[] = "Kode warna harus berbentuk #RRGGBB, misalnya #262626.";
    }

    // Pemeriksaan foto warna utama. Saat mengubah, foto boleh dikosongkan agar foto lama tetap dipakai.
    $foto = $_FILES["foto"] ?? null;
    $ekstensi = periksaFoto($foto, !$modeUbah, "Foto produk wajib diunggah.", $errors);
    $adaFotoBaru = $ekstensi !== "";

    if (!$errors) {
        $namaFoto = $data["foto"]; // foto lama saat mengubah
        if ($adaFotoBaru) {
            $namaFoto = simpanFoto($foto, $ekstensi);
            if ($namaFoto === "") {
                $errors[] = "Foto tidak bisa disimpan. Pastikan folder uploads ada.";
            }
        }
    }

    if (!$errors) {
        $nilai = [$nama, $brand, $kategori, $ukuranMin, $ukuranMaks, $hargaAngka, $status, $warna, $kodeWarna, $namaFoto];
        if ($modeUbah) {
            $stmt = $db->prepare(
                "UPDATE produk SET nama = ?, brand = ?, kategori = ?, ukuran_min = ?, ukuran_maks = ?,
                 harga = ?, status = ?, warna = ?, kode_warna = ?, foto = ? WHERE id = ?"
            );
            $stmt->execute(array_merge($nilai, [$produkLama["id"]]));
            if ($adaFotoBaru) {
                hapusFoto($produkLama["foto"]);
            }
            $kode = "diubah";
        } else {
            $stmt = $db->prepare(
                "INSERT INTO produk (nama, brand, kategori, ukuran_min, ukuran_maks, harga, status, warna, kode_warna, foto)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute($nilai);
            $kode = "ditambah";
        }
        header("Location: index.php?pesan=" . $kode, true, 303);
        exit;
    }
    http_response_code(422);
}

$judul = $modeUbah ? "Ubah produk" : "Tambah produk";
$aktif = "pengaturan";
$base = "../";
$subAktif = "produk";
require __DIR__ . "/../includes/header.php";
?>
<div class="container">
  <?php require __DIR__ . "/../includes/nav-pengelola.php"; ?>
  <h1 class="halaman-judul"><?= $modeUbah ? "Ubah produk" : "Tambah produk" ?></h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1">Periksa kembali isian:</p>
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if ($_FILES["foto"]["name"] ?? false): ?>
        <p class="mb-0 mt-1 small">Pilih ulang fotonya sebelum mengirim lagi.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form class="form-produk" action="form.php" method="post" enctype="multipart/form-data">
    <?php if ($modeUbah): ?>
      <input type="hidden" name="id" value="<?= (int) $produkLama["id"] ?>">
    <?php endif; ?>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="nama">Nama produk</label>
        <input class="form-control" id="nama" name="nama" type="text" maxlength="60" required value="<?= e($data["nama"]) ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="brand">Brand</label>
        <input class="form-control" id="brand" name="brand" type="text" maxlength="40" required list="daftar-brand"
               placeholder="Contoh: Laras Rupa" value="<?= e($data["brand"]) ?>">
        <datalist id="daftar-brand">
          <?php foreach ($daftarBrand as $b): ?>
            <option value="<?= e($b) ?>">
          <?php endforeach; ?>
        </datalist>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="kategori">Kategori</label>
        <select class="form-select" id="kategori" name="kategori" required>
          <option value="">Pilih kategori</option>
          <?php foreach (KATEGORI as $k): ?>
            <option value="<?= e($k) ?>"<?= $data["kategori"] === $k ? " selected" : "" ?>><?= e($k) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
          <?php foreach (STATUS_PRODUK as $st): ?>
            <option value="<?= e($st) ?>"<?= $data["status"] === $st ? " selected" : "" ?>><?= e($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="harga">Harga (rupiah)</label>
        <input class="form-control" id="harga" name="harga" type="number" min="10000" max="5000000" step="1"
               required aria-describedby="bantuan-harga" value="<?= e($data["harga"]) ?>">
        <div id="bantuan-harga" class="form-text">Angka saja, misalnya 245000.</div>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="ukuran_min">Ukuran terkecil</label>
        <select class="form-select" id="ukuran_min" name="ukuran_min" required>
          <?php foreach (UKURAN as $u): ?>
            <option value="<?= $u ?>"<?= $data["ukuran_min"] === $u ? " selected" : "" ?>><?= $u ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label" for="ukuran_maks">Ukuran terbesar</label>
        <select class="form-select" id="ukuran_maks" name="ukuran_maks" required>
          <?php foreach (UKURAN as $u): ?>
            <option value="<?= $u ?>"<?= $data["ukuran_maks"] === $u ? " selected" : "" ?>><?= $u ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-8 col-md-4">
        <label class="form-label" for="warna">Warna utama</label>
        <input class="form-control" id="warna" name="warna" type="text" maxlength="30" required
               placeholder="Contoh: Hitam" value="<?= e($data["warna"]) ?>">
      </div>
      <div class="col-4 col-md-2">
        <label class="form-label" for="kode_warna">Kode warna</label>
        <input class="form-control form-control-color w-100" id="kode_warna" name="kode_warna" type="color"
               value="<?= e(kodeWarna($data["kode_warna"]) ?: "#262626") ?>" title="Pilih warna yang paling mirip">
      </div>
      <div class="col-md-6">
        <label class="form-label" for="foto">Foto produk warna utama</label>
        <input class="form-control" id="foto" name="foto" type="file" accept="image/jpeg,image/png"
               aria-describedby="bantuan-foto"<?= $modeUbah ? "" : " required" ?>>
        <div id="bantuan-foto" class="form-text">
          JPG atau PNG, maksimal 2 MB, sebaiknya tegak 4:5.<?= $modeUbah ? " Kosongkan jika foto tidak diganti." : "" ?>
        </div>
        <img id="pratinjau-foto" class="pratinjau-foto" alt="Pratinjau foto produk"
             src="<?= $modeUbah ? "../uploads/" . e($data["foto"]) : "" ?>"<?= $modeUbah ? "" : " hidden" ?>>
      </div>
    </div>
    <?php if ($modeUbah): ?>
      <p class="small text-secondary mt-3 mb-0">Warna lain beserta fotonya diatur di <a href="warna.php?id=<?= (int) $produkLama["id"] ?>">halaman warna</a>.</p>
    <?php else: ?>
      <p class="small text-secondary mt-3 mb-0">Setelah produk tersimpan, kamu bisa menambah warna lain beserta fotonya.</p>
    <?php endif; ?>
    <div class="d-flex flex-wrap gap-2 mt-4">
      <button class="btn btn-nila" type="submit"><?= $modeUbah ? "Simpan perubahan" : "Tambah produk" ?></button>
      <a class="btn btn-outline-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . "/../includes/footer.php"; ?>
