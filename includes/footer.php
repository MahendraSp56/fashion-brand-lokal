<?php
// Kaki halaman berisi alamat, kontak, dan media sosial toko dari includes/kontak.php.
$toko = require __DIR__ . "/kontak.php";
$pakaiTautan = ($toko["tautan"] ?? false) === true;
?>
</main>
<footer class="kaki">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <p class="kaki-merek">Galeri Fashion Lokal</p>
        <p class="mb-0">Pakaian, sepatu, tas, dan aksesori dari brand lokal. Pesan lewat web, lalu brand mengonfirmasi lewat WhatsApp.</p>
      </div>
      <div class="col-sm-6 col-lg-3">
        <h2 class="kaki-judul">Alamat</h2>
        <address class="mb-1"><?= e($toko["alamat"]) ?></address>
        <p class="mb-0"><?= e($toko["jam"]) ?></p>
      </div>
      <div class="col-sm-6 col-lg-3">
        <h2 class="kaki-judul">Kontak</h2>
        <ul class="kaki-daftar">
          <?php foreach ($toko["kontak"] as $orang): ?>
            <li><span class="kaki-label"><?= e($orang["nama"]) ?></span>
              <?php if ($pakaiTautan): ?>
                <a class="text-nowrap" href="<?= e(tautanWhatsApp($orang["whatsapp"])) ?>" target="_blank" rel="noopener">WhatsApp <?= e(teksNomor($orang["whatsapp"])) ?></a>
              <?php else: ?>
                <span class="text-nowrap">WhatsApp <?= e(teksNomor($orang["whatsapp"])) ?></span>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
          <li><span class="kaki-label">Email</span>
            <?php if ($pakaiTautan): ?>
              <a href="mailto:<?= e($toko["email"]) ?>"><?= e($toko["email"]) ?></a>
            <?php else: ?>
              <?= e($toko["email"]) ?>
            <?php endif; ?>
          </li>
        </ul>
      </div>
      <div class="col-sm-6 col-lg-2">
        <h2 class="kaki-judul">Media sosial</h2>
        <ul class="kaki-daftar">
          <li><span class="kaki-label">Instagram</span>
            <?php if ($pakaiTautan): ?>
              <a href="https://www.instagram.com/<?= e(rawurlencode($toko["instagram"])) ?>/" target="_blank" rel="noopener">@<?= e($toko["instagram"]) ?></a>
            <?php else: ?>
              @<?= e($toko["instagram"]) ?>
            <?php endif; ?>
          </li>
          <li><span class="kaki-label">TikTok</span>
            <?php if ($pakaiTautan): ?>
              <a href="https://www.tiktok.com/@<?= e(rawurlencode($toko["tiktok"])) ?>" target="_blank" rel="noopener">@<?= e($toko["tiktok"]) ?></a>
            <?php else: ?>
              @<?= e($toko["tiktok"]) ?>
            <?php endif; ?>
          </li>
        </ul>
      </div>
    </div>
    <p class="kaki-bawah">© <?= date("Y") ?> Galeri Fashion Lokal</p>
  </div>
</footer>
<script src="<?= $base ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>assets/js/script.js?v=<?= filemtime(__DIR__ . "/../assets/js/script.js") ?>"></script>
</body>
</html>
