<?php
// Satu kartu produk untuk beranda dan katalog.
// Membutuhkan $p (satu baris tabel produk), $warnaProduk (hasil warnaLainUntuk()), dan $base.
$pilihanWarna = daftarWarna($p, $warnaProduk[(int) $p["id"]] ?? []);
$namaWarna = implode(", ", array_column($pilihanWarna, "nama"));
?>
<article class="kartu-produk">
  <img class="kartu-foto" src="<?= $base ?>uploads/<?= e($p["foto"]) ?>" alt="" width="640" height="800" loading="lazy">
  <div class="kartu-isi">
    <p class="kartu-brand"><?= e($p["brand"]) ?></p>
    <h3 class="kartu-nama">
      <a class="stretched-link" href="<?= $base ?>detail.php?id=<?= (int) $p["id"] ?>"><?= e($p["nama"]) ?></a>
    </h3>
    <p class="kartu-harga"><?= rupiah((int) $p["harga"]) ?></p>
    <p class="kartu-warna">
      <span class="titik-warna" aria-hidden="true">
        <?php foreach ($pilihanWarna as $w): ?>
          <span style="--warna: <?= e($w["kode_hex"]) ?>"></span>
        <?php endforeach; ?>
      </span>
      <span><?= count($pilihanWarna) ?> warna<span class="visually-hidden">: <?= e($namaWarna) ?></span></span>
    </p>
    <div class="kartu-bawah">
      <span class="status <?= $p["status"] === "Tersedia" ? "status-tersedia" : "status-preorder" ?>"><?= e($p["status"]) ?></span>
      <span class="deret-ukuran" aria-label="Ukuran tersedia <?= e(teksUkuran($p)) ?>">
        <?php foreach (UKURAN as $u): ?>
          <span<?= ukuranTersedia($p, $u) ? ' class="ada"' : "" ?> aria-hidden="true"><?= $u ?></span>
        <?php endforeach; ?>
      </span>
    </div>
  </div>
</article>
