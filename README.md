# Galeri Fashion Lokal

Topik alternatif proyek akhir Pemrograman Web Dasar (A12.76305). Web ini galeri jual beli produk brand lokal: pakaian, sepatu, tas, dan aksesori. Pembeli menyaring produk per kategori dan brand, memasukkan beberapa produk ke keranjang, lalu mengirim satu pesanan. PHP menolak ukuran yang tidak tersedia, misalnya XL untuk produk yang hanya ada S–L, dan menghitung total dari harga di database. Pengelola masuk dengan username dan password untuk menambah, mengubah, dan menghapus produk.

Versi 22 Desember 2026 menambahkan pilihan warna dengan foto per warna (setiap foto berisi satu barang), akun pembeli berisi data diri, halaman Pengaturan berikon roda gigi (pintu masuk Pengelola sekarang ada di sini), dan kaki halaman berisi alamat, kontak, serta media sosial. Sneakers Kanvas Hitam kini bernama Sneakers Kanvas karena punya beberapa warna, dan Topi Jerami Pita berganti nama menjadi Topi Fedora Jerami agar sesuai fotonya.

## Identitas

| | |
|---|---|
| Anggota | Mahendra Saputra (A12.2025.07417)<br>Safira Isti Radisya Putri Kusmainda (A12.2025.07324) |
| Kelas | A12.6302 |
| Program studi | S1 Sistem Informasi, Universitas Dian Nuswantoro |
| Pengampu | Lalang Erawan, M.Kom |
| Topik | Galeri Jual Beli Fashion Brand Lokal (alternatif) |

## Masalah dan pengguna

- **Pengguna:** pengelola galeri yang menampung beberapa brand lokal, dan pembeli.
- **Masalah:** produk brand lokal kecil biasanya dijual lewat media sosial masing-masing. Pembeli sulit membandingkan produk, brand, ukuran, dan harga di satu tempat, sedangkan pengelola butuh cara mengubah koleksi tanpa mengedit kode.

## Fitur

- **Beranda:** produk terbaru tampil sebagai label gantung dengan deret ukuran S–XL dan daftar warnanya, lalu kategori, daftar brand, produk baru masuk, dan cara memesan.
- **Katalog:** kartu produk (foto 4:5, brand, nama, harga, bulatan warna, status, ukuran) dengan filter kategori dan filter brand yang bisa dipakai bersamaan, misalnya `katalog.php?kategori=Pakaian&brand=Laras+Rupa`. Urutan katalog mengikuti halaman Pengaturan.
- **Detail produk:** pilihan warna yang langsung mengganti foto produk, pilihan ukuran S, M, L, XL yang hanya membuka ukuran tersedia, panduan ukuran untuk sepatu, jumlah 1–5, pratinjau subtotal, dan tombol **Masukkan keranjang**.
- **Keranjang:** produk lengkap dengan warna dan fotonya, ubah jumlah, hapus, total, lalu form nama dan nomor WhatsApp. Warna yang berbeda menjadi baris yang berbeda.
- **Nota pesanan:** satu nota berisi semua produk beserta brand, warna, dan ukuran, tersimpan di tabel `pesanan` dan `pesanan_item`.
- **Akun pembeli:** daftar akun dengan data diri (nama, email, WhatsApp, jenis kelamin, tanggal lahir, alamat, kota, kode pos), masuk, keluar, dan halaman Profil untuk mengubah data diri, mengganti password, serta melihat riwayat pesanan. Pembeli yang sudah masuk tidak perlu mengetik nama dan nomor lagi di keranjang. Belanja tanpa akun tetap bisa.
- **Pengaturan (ikon roda gigi di menu):** status akun, urutan katalog (terbaru, harga termurah, harga termahal, nama A–Z), sembunyikan produk Pre-order, ukuran favorit (S–XL) yang langsung terpilih di halaman detail, kosongkan keranjang, dan bagian **Pengelola**.
- **Pengelola (wajib masuk, dibuka dari Pengaturan):** tambah, ubah, dan hapus produk dengan unggah foto warna utama, halaman **Warna** untuk menambah atau menghapus warna lain beserta fotonya, daftar pesanan masuk (isi pesanan dengan warna, akun pemesan, ubah status, hapus), dan tombol Keluar.
- **Kaki halaman:** alamat galeri, jam buka, kontak WhatsApp, email, Instagram, dan TikTok dari `includes/kontak.php`.

## Teknologi

HTML5, CSS (Bootstrap 5.3.9 dan `style.css`), JavaScript, PHP 8 dengan PDO dan sesi PHP, serta MySQL atau MariaDB dari XAMPP. Bootstrap dan huruf Bricolage Grotesque (lisensi OFL) ada di folder `assets`, jadi tampilan tetap utuh tanpa internet.

## Cara menjalankan (XAMPP)

1. Di Command Prompt, jalankan `cd C:\xampp\htdocs`, lalu `git clone https://github.com/MahendraSp56/fashion-brand-lokal.git`. Tanpa git, unduh ZIP dari GitHub dan ekstrak ke `C:\xampp\htdocs\fashion-brand-lokal`.
2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Di `http://localhost/phpmyadmin`, buka tab **Import**, pilih `database.sql`, lalu klik **Import**. Database `galeri_fashion` dibuat bersama 8 produk contoh dari 4 brand (28 warna), satu akun pengelola, dan satu akun pembeli contoh.
4. Buka **`http://localhost/fashion-brand-lokal/`**.
5. Untuk halaman Pengelola, klik ikon roda gigi di menu, lalu **Masuk pengelola**. Username **admin**, password **galeri123**.
6. Untuk mencoba akun pembeli, klik **Masuk** di menu. Email **rani@example.com**, password **pembeli123**. Akun baru juga bisa dibuat lewat **Daftar**.
7. Jika user atau password MySQL berbeda dari bawaan XAMPP, ubah `includes/koneksi.php`.

Web ini memakai database sendiri (`galeri_fashion`), nama sesi sendiri, dan cookie pengaturan sendiri, jadi bisa berjalan berdampingan dengan Galeri Sepatu Lokal di XAMPP yang sama. Mengimpor ulang `database.sql` menghapus semua pesanan dan akun pembeli selain akun contoh.

Alamat, nomor WhatsApp, email, dan akun media sosial di kaki halaman masih data contoh. Ganti isinya di `includes/kontak.php`. Selama `"tautan"` bernilai `false`, kontak tampil sebagai teks biasa; ubah menjadi `true` setelah datanya benar-benar milik galeri supaya kontak bisa diklik.

## Aturan ukuran

Ukuran disimpan sebagai huruf dengan urutan S, M, L, XL. Setiap produk punya `ukuran_min` dan `ukuran_maks`, dan `ukuranTersedia()` di `includes/fungsi.php` membandingkan posisi huruf di urutan itu:

| Produk | Tersedia | Ukuran dipesan | Hasil |
|---|---|---|---|
| Kemeja Batik Cap | S–XL | M | Diterima |
| Kaos Katun Organik | S–L | XL | Ditolak 422: "Ukuran tidak tersedia. Pilih ukuran S–L." |
| Tote Bag Kanvas | M | M | Diterima |
| Semua produk | | XXL | Ditolak 422, bukan ukuran yang dikenal |

Sepatu memakai panduan S = 37–38, M = 39–40, L = 41–42, XL = 43–44.

## Alur data: form, sesi, PHP, MySQL, nota

1. **Detail produk:** di `detail.php?id=1` pembeli memilih warna Biru Indigo (warna utama), ukuran M, dan jumlah 2. JavaScript menampilkan pratinjau subtotal Rp490.000. Jika pembeli memilih Cokelat Sogan, foto berganti ke kemeja cokelat dan alamat menjadi `detail.php?id=1&warna=1`.
2. **Masuk keranjang:** `POST /keranjang-aksi.php` dengan payload `aksi=tambah&id_produk=1&id_warna=0&ukuran=M&jumlah=2`. `id_warna=0` berarti warna utama. PHP memeriksa bahwa warna itu milik produk ini dan ukuran ada di rentang database, menyimpan baris `1-0-M` di `$_SESSION["keranjang"]`, lalu membalas 303 ke `keranjang.php`.
3. **Kirim pesanan:** `POST /pesan.php` dengan payload `nama=Rani&whatsapp=081234567890`. PHP mengambil isi pesanan dari sesi dan harga dari tabel `produk`, lalu memeriksa ulang setiap baris.
4. **Simpan:** dalam satu transaksi, PHP menyimpan satu baris ke `pesanan` (`id_pelanggan` terisi jika pembeli sedang masuk) dan satu baris per produk ke `pesanan_item` beserta salinan brand dan nama warnanya, lalu mengosongkan keranjang.
5. **Respons:** status 200 dan nota GFL-0001 dengan total Rp490.000.

Status lain: **422** jika ada aturan yang dilanggar, **400** jika isian bukan teks, **405** jika `pesan.php`, `keranjang-aksi.php`, atau `keluar.php` dibuka lewat alamat (GET), dan **401** jika password pengelola atau password akun pembeli salah.

## Nama field HTML dan kunci PHP

**Form pilih warna dan ukuran** (`detail.php` → `keranjang-aksi.php`, metode POST): `aksi`, `id_produk`, `id_warna` (radio, `0` untuk warna utama atau id warna di `warna_produk` milik produk ini), `ukuran` (radio S/M/L/XL, yang di luar rentang dikunci), dan `jumlah` (1–5). Halaman Pengaturan mengirim `aksi=kosongkan` untuk mengosongkan keranjang.

**Form data pemesan** (`keranjang.php` → `pesan.php`, metode POST): `nama` (wajib, maksimal 60 karakter) dan `whatsapp` (10–13 angka).

**Form produk** (`admin/form.php`, metode POST, `enctype="multipart/form-data"`)

| name | Kunci PHP | Aturan di server |
|---|---|---|
| `nama` | `$_POST['nama']` | Wajib, maksimal 60 karakter |
| `brand` | `$_POST['brand']` | Wajib, maksimal 40 karakter (browser menyarankan brand yang sudah ada) |
| `kategori` | `$_POST['kategori']` | Pakaian, Sepatu, Tas, atau Aksesori |
| `ukuran_min`, `ukuran_maks` | `$_POST['ukuran_min']`, `$_POST['ukuran_maks']` | S, M, L, atau XL; terkecil tidak lebih besar dari terbesar |
| `harga` | `$_POST['harga']` | Rp10.000–Rp5.000.000 |
| `status` | `$_POST['status']` | Tersedia atau Pre-order |
| `warna`, `kode_warna` | `$_POST['warna']`, `$_POST['kode_warna']` | Nama warna utama (wajib, maksimal 30 karakter) dan kode `#RRGGBB` untuk bulatan warna |
| `foto` | `$_FILES['foto']` | Foto warna utama. JPG atau PNG (dicek dari isi berkas), maksimal 2 MB, wajib saat tambah |

**Form warna** (`admin/warna.php`): `aksi=tambah` dengan `nama` (belum dipakai produk itu), `kode_hex`, dan `foto` (wajib), paling banyak 5 warna lain per produk; `aksi=hapus` dengan `id_warna` menghapus warna beserta fotonya.

**Form daftar dan profil** (`daftar.php`, `profil.php`): `nama` (wajib, maksimal 60 karakter), `email` (sah dan belum dipakai akun lain), `whatsapp` (10–13 angka), `jenis_kelamin` (kosong, Laki-laki, atau Perempuan), `tanggal_lahir` (kosong atau tanggal sebelum hari ini), `alamat`, `kota`, `kode_pos` (boleh kosong, kode pos 5 angka), dan password 8–72 karakter. Di profil, password hanya diganti jika password baru diisi dan password lama cocok.

**Form pengaturan** (`pengaturan.php`): `urutan` (terbaru, termurah, termahal, atau nama), `sembunyikan_po`, dan `ukuran_favorit` (kosong atau S–XL), disimpan di cookie `gf_pengaturan` selama satu tahun.

## Hasil uji

Lingkungan uji: PHP 8.3.6 built-in server, MariaDB 10.11, dan Google Chrome headless (Linux), 22 Desember 2026. Semua 32 uji antarmuka, 25 uji fitur baru, dan 7 uji permintaan langsung lolos. Versi ini belum dijalankan di XAMPP laptop, jadi impor ulang `database.sql` sebelum mencoba.

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| T-01 Normal | Kemeja Batik Cap, ukuran M, jumlah 2 | Nota Rp490.000 | Keranjang 303, pesan.php 200, Rp490.000 | L |
| T-02 Batas | Kemeja Batik Cap, ukuran XL, jumlah 5 | Rp1.225.000 | 200, Rp1.225.000 | L |
| T-03 Tidak valid | Kaos Katun Organik (S–L), ukuran XL | Ditolak | 422, "Ukuran tidak tersedia. Pilih ukuran S–L." | L |
| T-04 Layar kecil | Lebar 360 px | Katalog 2 kolom, tanpa geser samping | 360 = 360 di katalog, detail, dan keranjang | L |
| F-01 | Filter kategori Aksesori | Hanya aksesori | Syal Rajut, Topi Fedora Jerami | L |
| F-02 | Filter brand Laras Rupa | 3 produk | Kemeja Batik Cap, Syal Rajut, Tas Anyam Rotan | L |
| F-03 | Brand Laras Rupa lalu kategori Pakaian | Kedua filter berlaku | Kemeja Batik Cap | L |
| KR-01 | Kemeja M × 2 dan Topi Fedora Jerami L × 1 | Satu nota dua baris | Rp569.000, 2 baris | L |
| KR-02 | Kaos Putih M: sudah 4, tambah 2 | Ditolak | 422, maksimal 5 per warna dan ukuran | L |
| KR-03 | Ubah jumlah menjadi 1, lalu hapus | Total berubah, lalu kosong | Rp129.000, lalu kosong | L |
| KR-04 | Kirim ulang pesan.php setelah nota | Tidak ada pesanan ganda | 422 | L |
| KR-05 | WhatsApp 0812 dikirim tanpa browser | 422, isian tetap ada | 422, nama dan nomor tetap terisi | L |
| L-01 sampai L-04 | Tanpa login, password salah, login benar, keluar | Login bekerja | 303 ke masuk.php, 401, Data produk, kembali ke masuk.php | L |
| C-01 sampai C-10 | Tambah, ubah, unggah PDF, PDF berganti nama, foto 6,1 MB, ukuran XL–S, isian tetap, hapus, batal, status pesanan | Sesuai aturan | Semua sesuai, galat 422 dengan pesan yang tepat | L |
| JS-01 sampai JS-03 | Pratinjau subtotal, pratinjau foto, JavaScript dimatikan | Berjalan | Rp490.000, foto muncul, nota Rp267.000 tanpa JavaScript | L |
| B-01, UI-01, K-01 | Jumlah 0, ukuran XL dikunci, konsol | Sesuai | Ditahan browser, XL dikunci, konsol bersih | L |

**Fitur baru: warna, akun, pengaturan, kaki halaman**

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W-01 | Pilih Cokelat Sogan di detail Kemeja Batik Cap | Foto, nama warna, dan alamat berganti | Foto `kemeja-batik-cap-biru-indigo.jpg` menjadi `kemeja-batik-cap-cokelat-sogan.jpg`, alamat `?id=1&warna=1` | L |
| W-02, W-03 | Masukkan Cokelat Sogan M, lalu Biru Indigo M | Warna dan fotonya tampil, dua baris terpisah | "Warna Cokelat Sogan, ukuran M", 2 baris, Rp490.000 | L |
| W-04 | Kirim pesanan dua warna | Nota menulis warna | "Laras Rupa, warna Cokelat Sogan, ukuran M" dan "warna Biru Indigo" | L |
| W-05 | `id_warna` milik produk lain dikirim tanpa browser | Ditolak | 422 | L |
| W-06 | JavaScript mati, buka `detail.php?id=1&warna=1` | Foto dari server | Foto cokelat, Cokelat Sogan terpilih | L |
| W-07 | Pengelola menambah warna Ungu Uji dengan foto, lalu menghapusnya | Muncul di toko, lalu hilang beserta fotonya | Sesuai, berkas foto ikut terhapus | L |
| W-08, W-09 | Kartu katalog dan halaman Pesanan masuk | Bulatan warna, warna dan akun pemesan tampil | 4 bulatan "4 warna"; "warna Cokelat Sogan", "Akun budi@example.com", "Tanpa akun" | L |
| A-01, A-02 | Daftar akun Budi, lalu daftar lagi dengan `BUDI@example.com` | Akun dibuat, email dobel ditolak | `profil.php` "Akun berhasil dibuat", lalu 422 | L |
| A-03 | Pesan saat masuk sebagai Budi | Data terisi otomatis, muncul di riwayat | Nama dan nomor terisi, GFL-0002 di Riwayat pesanan | L |
| A-04 | Ubah kota, sekali dengan password lama salah | Ditolak dulu, lalu tersimpan | 422, lalu "Data diri disimpan." | L |
| A-05, A-06 | Keluar, buka Profil, masuk dengan password salah lalu benar | Ke form masuk, 401, lalu masuk | `masuk.php`, 401, `profil.php` | L |
| P-01 | Menu dan beranda | Ada ikon roda gigi, tidak ada Pengelola | Beranda, Katalog, Keranjang, Masuk, ikon Pengaturan | L |
| P-02, P-03 | Urutan Harga termurah, sembunyikan Pre-order | Harga naik, tanpa Pre-order | Topi Fedora Jerami (Rp79.000) teratas; 5 produk Tersedia | L |
| P-04, P-05 | Ukuran favorit L, lalu kembalikan ke bawaan | L terpilih di detail, urutan kembali Terbaru | Sesuai | L |
| P-06, P-07 | Kosongkan keranjang, lalu Masuk pengelola dari Pengaturan | Keranjang kosong, masuk ke Data produk | Sesuai, ikon Pengaturan aktif di halaman pengelola | L |
| P-08 | Menu di layar 360 px | Roda gigi dengan tulisan Pengaturan | Sesuai, tanpa geser samping | L |
| KH-01, KH-02 | Kaki halaman dan konsol | Alamat, kontak, media sosial; konsol bersih | Sesuai, tanpa teks proyek akhir | L |

## Struktur folder

```
fashion-brand-lokal/
├── index.php               Beranda dengan label gantung
├── katalog.php             Kartu produk, filter kategori dan brand
├── detail.php              Detail produk, pilihan warna, dan ukuran S–XL (POST ke keranjang-aksi.php)
├── keranjang-aksi.php      Tambah, ubah jumlah, hapus, dan kosongkan keranjang (POST)
├── keranjang.php           Isi keranjang dan form data pemesan (POST ke pesan.php)
├── pesan.php               Pemeriksaan ulang, hitung total, simpan, nota
├── daftar.php, masuk.php   Daftar dan masuk akun pembeli
├── profil.php, keluar.php  Data diri, ganti password, riwayat pesanan, keluar (POST)
├── pengaturan.php          Halaman Pengaturan (ikon roda gigi): akun, katalog, keranjang, Pengelola
├── database.sql            Tabel pengguna, pelanggan, produk, warna_produk, pesanan, pesanan_item, dan data contoh
├── admin/                  masuk, keluar, data produk, form tambah/ubah, warna, hapus, pesanan masuk
├── includes/               koneksi, fungsi, sesi, keranjang, kontak (data kaki halaman), form data diri, header, footer, kartu
├── assets/                 Bootstrap, style.css, script.js, huruf Bricolage Grotesque, ikon
├── uploads/                Foto produk per warna (28 foto contoh dan foto yang diunggah)
└── dokumentasi/
    └── tangkapan-layar/    Tangkapan layar hasil uji
```

## Tangkapan layar

| Berkas | Isi |
|---|---|
| `dokumentasi/tangkapan-layar/01-beranda.png` | Beranda dengan label gantung |
| `02-katalog.png` | Katalog semua produk |
| `03-katalog-filter.png` | Filter brand Laras Rupa dan kategori Pakaian |
| `04-detail.png` | Detail Kemeja Batik Cap, ukuran M, pratinjau Rp490.000 |
| `05-nota.png` | Nota GFL-0001 |
| `06-tolak-ukuran-xl.png` | Penolakan ukuran XL untuk Kaos Katun Organik (422) |
| `07-keranjang.png` | Keranjang berisi dua produk |
| `08-nota-banyak.png` | Nota dua produk, Rp569.000 |
| `09-masuk-pengelola.png` | Form masuk pengelola |
| `10-form-tambah.png` | Form tambah produk dengan pratinjau foto |
| `11-pengelola-produk.png` | Data produk di halaman pengelola |
| `12-pesanan-masuk.png` | Pesanan masuk beserta isinya |
| `13-katalog-360px.png`, `14-detail-360px.png`, `15-keranjang-360px.png` | Tampilan layar 360 px |
| `16-pilih-warna.png` | Detail Kemeja Batik Cap setelah memilih Cokelat Sogan |
| `17-warna-pengelola.png` | Halaman Warna di Pengelola |
| `18-daftar-akun.png` | Form daftar akun pembeli |
| `19-profil.png` | Profil: data diri dan riwayat pesanan |
| `20-pengaturan.png` | Halaman Pengaturan |
| `21-menu-360px.png` | Menu di layar 360 px dengan ikon roda gigi |

## Keterbatasan

- Hanya satu akun pengelola, tanpa batas percobaan login dan tanpa token CSRF (cookie sesi memakai `SameSite=Lax`). Akun pembeli belum punya fitur lupa password.
- Keranjang tersimpan di sesi, jadi hilang saat sesi browser berakhir. Pengaturan katalog tersimpan di cookie browser masing-masing, bukan di akun.
- Semua warna satu produk memakai harga dan rentang ukuran yang sama, dan belum ada stok per warna.
- Tanpa ongkir dan pembayaran online; brand mengurus pembayaran lewat WhatsApp.
- Nama brand, produk, dan harga adalah contoh. Brand-brand ini fiktif. Foto warna lain dibuat dengan mewarnai ulang foto warna utama, dan alamat serta kontak di kaki halaman juga data contoh.
- Hanya untuk lingkungan lokal (localhost).
