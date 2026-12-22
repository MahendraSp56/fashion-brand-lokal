<?php
// Isian data diri yang sama untuk form Daftar dan form Profil.
// Membutuhkan $data berisi nama, email, whatsapp, jenis_kelamin, tanggal_lahir, alamat, kota, kode_pos.
?>
<div class="mb-3">
  <label class="form-label" for="nama">Nama lengkap</label>
  <input class="form-control" id="nama" name="nama" type="text" maxlength="60" required autocomplete="name"
         value="<?= e($data["nama"]) ?>">
</div>
<div class="mb-3">
  <label class="form-label" for="email">Email</label>
  <input class="form-control" id="email" name="email" type="email" maxlength="100" required autocomplete="email"
         value="<?= e($data["email"]) ?>">
</div>
<div class="mb-3">
  <label class="form-label" for="whatsapp">Nomor WhatsApp</label>
  <input class="form-control" id="whatsapp" name="whatsapp" type="tel" inputmode="numeric"
         pattern="[0-9]{10,13}" minlength="10" maxlength="13" required autocomplete="tel"
         aria-describedby="bantuan-wa" value="<?= e($data["whatsapp"]) ?>">
  <div id="bantuan-wa" class="form-text">10–13 angka tanpa spasi, misalnya 081234567890.</div>
</div>
<div class="row g-3 mb-3">
  <div class="col-sm-6">
    <label class="form-label" for="jenis_kelamin">Jenis kelamin</label>
    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
      <option value="">Tidak disebutkan</option>
      <?php foreach (JENIS_KELAMIN as $jk): ?>
        <option value="<?= e($jk) ?>"<?= $data["jenis_kelamin"] === $jk ? " selected" : "" ?>><?= e($jk) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-sm-6">
    <label class="form-label" for="tanggal_lahir">Tanggal lahir</label>
    <input class="form-control" id="tanggal_lahir" name="tanggal_lahir" type="date" min="1900-01-01"
           max="<?= date("Y-m-d", strtotime("-1 day")) ?>" autocomplete="bday" aria-describedby="bantuan-lahir"
           value="<?= e($data["tanggal_lahir"] ?? "") ?>">
    <div id="bantuan-lahir" class="form-text">Boleh dikosongkan.</div>
  </div>
</div>
<div class="mb-3">
  <label class="form-label" for="alamat">Alamat <span class="text-secondary fw-normal">(boleh diisi nanti)</span></label>
  <textarea class="form-control" id="alamat" name="alamat" rows="2" maxlength="200" autocomplete="street-address"><?= e($data["alamat"]) ?></textarea>
</div>
<div class="row g-3 mb-3">
  <div class="col-sm-7">
    <label class="form-label" for="kota">Kota</label>
    <input class="form-control" id="kota" name="kota" type="text" maxlength="60" autocomplete="address-level2"
           value="<?= e($data["kota"]) ?>">
  </div>
  <div class="col-sm-5">
    <label class="form-label" for="kode_pos">Kode pos</label>
    <input class="form-control" id="kode_pos" name="kode_pos" type="text" inputmode="numeric" pattern="[0-9]{5}"
           maxlength="5" autocomplete="postal-code" value="<?= e($data["kode_pos"]) ?>">
  </div>
</div>
