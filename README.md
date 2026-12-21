# Galeri Fashion Lokal

Topik alternatif proyek akhir Pemrograman Web Dasar (A12.76305). Web ini galeri jual beli produk brand lokal: pakaian, sepatu, tas, dan aksesori. Pembeli menyaring produk per kategori dan brand, memasukkan beberapa produk ke keranjang, lalu mengirim satu pesanan. PHP menolak ukuran yang tidak tersedia, misalnya XL untuk produk yang hanya ada S–L, dan menghitung total dari harga di database. Pengelola masuk dengan username dan password untuk menambah, mengubah, dan menghapus produk.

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

- **Beranda:** produk terbaru tampil sebagai label gantung dengan deret ukuran S–XL, lalu kategori, daftar brand, produk baru masuk, dan cara memesan.
- **Katalog:** kartu produk (foto 4:5, brand, nama, harga, status, ukuran) dengan filter kategori dan filter brand yang bisa dipakai bersamaan, misalnya `katalog.php?kategori=Pakaian&brand=Laras+Rupa`.
- **Detail produk:** pilihan ukuran S, M, L, XL yang hanya membuka ukuran tersedia, panduan ukuran untuk sepatu, jumlah 1–5, pratinjau subtotal, dan tombol **Masukkan keranjang**.
- **Keranjang:** ubah jumlah, hapus, total, lalu form nama dan nomor WhatsApp.
- **Nota pesanan:** satu nota berisi semua produk, tersimpan di tabel `pesanan` dan `pesanan_item`.
- **Pengelola (wajib masuk):** tambah, ubah, dan hapus produk dengan unggah foto, daftar pesanan masuk, dan tombol Keluar.

## Teknologi

HTML5, CSS (Bootstrap 5.3.9 dan `style.css`), JavaScript, PHP 8 dengan PDO dan sesi PHP, serta MySQL atau MariaDB dari XAMPP. Bootstrap dan huruf Bricolage Grotesque (lisensi OFL) ada di folder `assets`, jadi tampilan tetap utuh tanpa internet.

## Cara menjalankan (XAMPP)

1. Di Command Prompt, jalankan `cd C:\xampp\htdocs`, lalu `git clone https://github.com/MahendraSp56/fashion-brand-lokal.git`. Tanpa git, unduh ZIP dari GitHub dan ekstrak ke `C:\xampp\htdocs\fashion-brand-lokal`.
2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Di `http://localhost/phpmyadmin`, buka tab **Import**, pilih `database.sql`, lalu klik **Import**. Database `galeri_fashion` dibuat bersama 8 produk contoh dari 4 brand dan satu akun pengelola.
4. Buka **`http://localhost/fashion-brand-lokal/`**.
5. Untuk halaman Pengelola, masuk dengan username **admin** dan password **galeri123**.
6. Jika user atau password MySQL berbeda dari bawaan XAMPP, ubah `includes/koneksi.php`.

Web ini memakai database sendiri (`galeri_fashion`), jadi bisa berjalan berdampingan dengan Galeri Sepatu Lokal di XAMPP yang sama.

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

1. **Detail produk:** di `detail.php?id=1` pembeli memilih ukuran M dan jumlah 2. JavaScript menampilkan pratinjau subtotal Rp490.000.
2. **Masuk keranjang:** `POST /keranjang-aksi.php` dengan payload `aksi=tambah&id_produk=1&ukuran=M&jumlah=2`. PHP mencocokkan ukuran dengan rentang di database, menyimpan baris `1-M` di `$_SESSION["keranjang"]`, lalu membalas 303 ke `keranjang.php`.
3. **Kirim pesanan:** `POST /pesan.php` dengan payload `nama=Rani&whatsapp=081234567890`. PHP mengambil isi pesanan dari sesi dan harga dari tabel `produk`, lalu memeriksa ulang setiap baris.
4. **Simpan:** dalam satu transaksi, PHP menyimpan satu baris ke `pesanan` dan satu baris per produk ke `pesanan_item`, lalu mengosongkan keranjang.
5. **Respons:** status 200 dan nota GFL-0001 dengan total Rp490.000.

Status lain: **422** jika ada aturan yang dilanggar, **400** jika isian bukan teks, **405** jika `pesan.php` atau `keranjang-aksi.php` dibuka lewat alamat (GET), dan **401** jika password pengelola salah.

## Nama field HTML dan kunci PHP

**Form pilih ukuran** (`detail.php` → `keranjang-aksi.php`, metode POST): `aksi`, `id_produk`, `ukuran` (radio S/M/L/XL, yang di luar rentang dikunci), dan `jumlah` (1–5).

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
| `foto` | `$_FILES['foto']` | JPG atau PNG (dicek dari isi berkas), maksimal 2 MB, wajib saat tambah |

## Hasil uji

Lingkungan uji: PHP 8.3.6 built-in server, MariaDB 10.11, dan Google Chrome headless (Linux), 21 Desember 2026. 32 dari 32 uji antarmuka lolos.

| ID | Masukan atau tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| T-01 Normal | Kemeja Batik Cap, ukuran M, jumlah 2 | Nota Rp490.000 | Keranjang 303, pesan.php 200, Rp490.000 | L |
| T-02 Batas | Kemeja Batik Cap, ukuran XL, jumlah 5 | Rp1.225.000 | 200, Rp1.225.000 | L |
| T-03 Tidak valid | Kaos Katun Organik (S–L), ukuran XL | Ditolak | 422, "Ukuran tidak tersedia. Pilih ukuran S–L." | L |
| T-04 Layar kecil | Lebar 360 px | Katalog 2 kolom, tanpa geser samping | 360 = 360 di katalog, detail, dan keranjang | L |
| F-01 | Filter kategori Aksesori | Hanya aksesori | Syal Rajut, Topi Jerami Pita | L |
| F-02 | Filter brand Laras Rupa | 3 produk | Kemeja Batik Cap, Syal Rajut, Tas Anyam Rotan | L |
| F-03 | Brand Laras Rupa lalu kategori Pakaian | Kedua filter berlaku | Kemeja Batik Cap | L |
| KR-01 | Kemeja M × 2 dan Topi Jerami L × 1 | Satu nota dua baris | Rp569.000, 2 baris | L |
| KR-02 | Kaos M: sudah 4, tambah 2 | Ditolak | 422, maksimal 5 per ukuran | L |
| KR-03 | Ubah jumlah menjadi 1, lalu hapus | Total berubah, lalu kosong | Rp129.000, lalu kosong | L |
| KR-04 | Kirim ulang pesan.php setelah nota | Tidak ada pesanan ganda | 422 | L |
| KR-05 | WhatsApp 0812 dikirim tanpa browser | 422, isian tetap ada | 422, nama dan nomor tetap terisi | L |
| L-01 sampai L-04 | Tanpa login, password salah, login benar, keluar | Login bekerja | 303 ke masuk.php, 401, Data produk, kembali ke masuk.php | L |
| C-01 sampai C-10 | Tambah, ubah, unggah PDF, PDF berganti nama, foto 6,1 MB, ukuran XL–S, isian tetap, hapus, batal, status pesanan | Sesuai aturan | Semua sesuai, galat 422 dengan pesan yang tepat | L |
| JS-01 sampai JS-03 | Pratinjau subtotal, pratinjau foto, JavaScript dimatikan | Berjalan | Rp490.000, foto muncul, nota Rp267.000 tanpa JavaScript | L |
| B-01, UI-01, K-01 | Jumlah 0, ukuran XL dikunci, konsol | Sesuai | Ditahan browser, XL dikunci, konsol bersih | L |

## Struktur folder

```
fashion-brand-lokal/
├── index.php               Beranda dengan label gantung
├── katalog.php             Kartu produk, filter kategori dan brand
├── detail.php              Detail produk dan pilihan ukuran S–XL (POST ke keranjang-aksi.php)
├── keranjang-aksi.php      Tambah, ubah jumlah, dan hapus isi keranjang (POST)
├── keranjang.php           Isi keranjang dan form data pemesan (POST ke pesan.php)
├── pesan.php               Pemeriksaan ulang, hitung total, simpan, nota
├── database.sql            Tabel pengguna, produk, pesanan, pesanan_item, dan data contoh
├── admin/                  masuk, keluar, data produk, form tambah/ubah, hapus, pesanan masuk
├── includes/               koneksi, fungsi (aturan ukuran), sesi, keranjang, header, footer, kartu
├── assets/                 Bootstrap, style.css, script.js, huruf Bricolage Grotesque, ikon
├── uploads/                Foto produk (8 foto contoh dan foto yang diunggah)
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

## Keterbatasan

- Hanya satu akun pengelola, tanpa batas percobaan login dan tanpa token CSRF (cookie sesi memakai `SameSite=Lax`).
- Keranjang tersimpan di sesi, jadi hilang saat sesi browser berakhir.
- Tanpa ongkir dan pembayaran online; brand mengurus pembayaran lewat WhatsApp.
- Nama brand, produk, dan harga adalah contoh. Brand-brand ini fiktif.
- Hanya untuk lingkungan lokal (localhost).
