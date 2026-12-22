// Interaksi kecil di browser. Semua aturan tetap diperiksa ulang oleh PHP di server,
// jadi aplikasi tetap berjalan walaupun JavaScript dimatikan.

// 1. Pratinjau subtotal di halaman detail: harga × jumlah.
const formPesan = document.querySelector("form[data-harga]");
if (formPesan) {
  const harga = Number(formPesan.dataset.harga);
  const inputJumlah = formPesan.querySelector("#jumlah");
  const keluaran = formPesan.querySelector("#pratinjau-total");

  const perbaruiTotal = () => {
    const jumlah = Number(inputJumlah.value);
    if (Number.isInteger(jumlah) && jumlah >= 1 && jumlah <= 5) {
      keluaran.textContent = "Rp" + (harga * jumlah).toLocaleString("id-ID");
    } else {
      keluaran.textContent = "Isi jumlah 1–5";
    }
  };

  inputJumlah.addEventListener("input", perbaruiTotal);
  perbaruiTotal();
}

// 2. Pilihan warna di halaman detail: foto, teks alt, dan nama warna ikut berganti.
//    Alamat di browser juga diganti (?warna=...) supaya warna yang sama tetap terpilih saat halaman dimuat ulang.
const fotoProduk = document.querySelector("#foto-produk");
const namaWarna = document.querySelector("#nama-warna");
const pilihanWarna = document.querySelectorAll('input[name="id_warna"]');
if (fotoProduk && pilihanWarna.length) {
  const namaProduk = document.querySelector(".detail-nama").textContent.trim();
  const gantiWarna = (input) => {
    fotoProduk.src = input.dataset.foto;
    fotoProduk.alt = namaProduk + " warna " + input.dataset.nama;
    namaWarna.textContent = input.dataset.nama;
    const alamat = new URL(window.location.href);
    alamat.searchParams.set("warna", input.value);
    window.history.replaceState(null, "", alamat);
  };
  pilihanWarna.forEach((input) => {
    input.addEventListener("change", () => gantiWarna(input));
    new Image().src = input.dataset.foto; // foto warna lain dimuat lebih dulu agar langsung muncul saat dipilih
  });
}

// 3. Pratinjau foto sebelum diunggah (halaman tambah produk, ubah produk, dan tambah warna).
const inputFoto = document.querySelector("#foto");
const gambarPratinjau = document.querySelector("#pratinjau-foto");
if (inputFoto && gambarPratinjau) {
  inputFoto.addEventListener("change", () => {
    const berkas = inputFoto.files[0];
    if (!berkas) {
      return;
    }
    gambarPratinjau.src = URL.createObjectURL(berkas);
    gambarPratinjau.hidden = false;
  });
}

// 4. Konfirmasi sebelum menghapus atau mengosongkan keranjang. Form yang punya atribut data-konfirmasi akan bertanya dulu.
document.querySelectorAll("form[data-konfirmasi]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!window.confirm(form.dataset.konfirmasi)) {
      event.preventDefault();
    }
  });
});
