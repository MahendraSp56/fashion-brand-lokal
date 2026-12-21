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

// 2. Pratinjau foto sebelum diunggah (halaman tambah dan ubah sepatu).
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

// 3. Konfirmasi sebelum menghapus. Form yang punya atribut data-konfirmasi akan bertanya dulu.
document.querySelectorAll("form[data-konfirmasi]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (!window.confirm(form.dataset.konfirmasi)) {
      event.preventDefault();
    }
  });
});
