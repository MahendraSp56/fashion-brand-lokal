-- Database Galeri Fashion Lokal
-- Cara pakai di XAMPP: buka http://localhost/phpmyadmin, pilih tab Import,
-- pilih berkas ini, lalu klik Import (atau Go).
-- Mengimpor ulang berkas ini akan mengembalikan data contoh, akun admin, dan akun pembeli contoh,
-- lalu menghapus semua pesanan dan akun pembeli lain.

CREATE DATABASE IF NOT EXISTS galeri_fashion
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE galeri_fashion;

DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS warna_produk;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS pengguna;

-- Akun pengelola. Password disimpan sebagai hash dari password_hash(), bukan teks aslinya.
CREATE TABLE pengguna (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(30)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pengguna_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun bawaan untuk demo: username admin, password galeri123.
INSERT INTO pengguna (username, password_hash) VALUES
('admin', '$2y$10$X7TxrJf1Pcm7hsbSC/.mm.uzzpWOg/8615fiU/QnixCECAZ2dmJ8a');

-- Akun pembeli yang dibuat lewat halaman Daftar. Satu email hanya untuk satu akun.
CREATE TABLE pelanggan (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama          VARCHAR(60)  NOT NULL,
  email         VARCHAR(100) NOT NULL,
  whatsapp      VARCHAR(13)  NOT NULL,
  jenis_kelamin VARCHAR(10)  NOT NULL DEFAULT '',   -- Laki-laki, Perempuan, atau kosong
  tanggal_lahir DATE         NULL,                  -- boleh kosong
  alamat        VARCHAR(200) NOT NULL DEFAULT '',
  kota          VARCHAR(60)  NOT NULL DEFAULT '',
  kode_pos      VARCHAR(5)   NOT NULL DEFAULT '',
  password_hash VARCHAR(255) NOT NULL,
  dibuat_pada   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pelanggan_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun pembeli contoh untuk demo: email rani@example.com, password pembeli123.
INSERT INTO pelanggan (nama, email, whatsapp, jenis_kelamin, tanggal_lahir, alamat, kota, kode_pos, password_hash) VALUES
('Rani Pratiwi', 'rani@example.com', '081234567890', 'Perempuan', '2004-05-17',
 'Jl. Kenanga Raya No. 17', 'Semarang', '50132', '$2y$10$v66.yQTknh.y40oR7qzcIO4nr4nvr5VZTywZbYOS8I0.lXGmlaQia');

-- Satu baris = satu produk dari satu brand lokal.
-- warna, kode_warna, dan foto adalah warna utama; fotonya menjadi sampul di kartu katalog.
CREATE TABLE produk (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(60)  NOT NULL,
  brand       VARCHAR(40)  NOT NULL,
  kategori    VARCHAR(20)  NOT NULL,                     -- Pakaian, Sepatu, Tas, Aksesori
  ukuran_min  VARCHAR(2)   NOT NULL,                     -- S, M, L, atau XL
  ukuran_maks VARCHAR(2)   NOT NULL,                     -- S, M, L, atau XL, tidak lebih kecil dari ukuran_min
  harga       INT UNSIGNED NOT NULL,                     -- rupiah, 10.000 sampai 5.000.000
  status      VARCHAR(10)  NOT NULL DEFAULT 'Tersedia',  -- Tersedia atau Pre-order
  warna       VARCHAR(30)  NOT NULL,                     -- nama warna utama, misalnya Hitam
  kode_warna  CHAR(7)      NOT NULL,                     -- kode warna utama untuk bulatan warna, misalnya #262626
  foto        VARCHAR(100) NOT NULL,                     -- foto warna utama, nama berkas di folder uploads
  dibuat_pada DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_produk_brand (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Warna lain dari satu produk, masing-masing dengan fotonya sendiri.
-- Jika produknya dihapus, warnanya ikut terhapus (ON DELETE CASCADE).
CREATE TABLE warna_produk (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_produk INT UNSIGNED NOT NULL,
  nama      VARCHAR(30)  NOT NULL,
  kode_hex  CHAR(7)      NOT NULL,
  foto      VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_warna_nama (id_produk, nama),
  CONSTRAINT fk_warna_produk FOREIGN KEY (id_produk)
    REFERENCES produk (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu pesanan (satu nota) dari pembeli.
-- id_pelanggan terisi jika pembeli sedang masuk ke akunnya saat memesan.
CREATE TABLE pesanan (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pelanggan INT UNSIGNED NULL,
  nama_pembeli VARCHAR(60)  NOT NULL,
  whatsapp     VARCHAR(13)  NOT NULL,
  total        INT UNSIGNED NOT NULL,                    -- jumlah semua subtotal
  status       VARCHAR(10)  NOT NULL DEFAULT 'Baru',     -- Baru, Diproses, Selesai
  dibuat_pada  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pesanan_pelanggan (id_pelanggan),
  CONSTRAINT fk_pesanan_pelanggan FOREIGN KEY (id_pelanggan)
    REFERENCES pelanggan (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu produk dengan satu warna dan satu ukuran di dalam pesanan.
-- nama_produk, brand, warna, dan harga_satuan disalin saat memesan, jadi nota tetap utuh
-- walaupun produknya kemudian diubah atau dihapus pengelola.
CREATE TABLE pesanan_item (
  id           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_pesanan   INT UNSIGNED     NOT NULL,
  id_produk    INT UNSIGNED     NULL,
  nama_produk  VARCHAR(60)      NOT NULL,
  brand        VARCHAR(40)      NOT NULL,
  warna        VARCHAR(30)      NOT NULL,
  ukuran       VARCHAR(2)       NOT NULL,
  jumlah       TINYINT UNSIGNED NOT NULL,                -- 1 sampai 5
  harga_satuan INT UNSIGNED     NOT NULL,
  subtotal     INT UNSIGNED     NOT NULL,                -- harga_satuan x jumlah
  PRIMARY KEY (id),
  KEY idx_item_pesanan (id_pesanan),
  KEY idx_item_produk (id_produk),
  CONSTRAINT fk_item_pesanan FOREIGN KEY (id_pesanan)
    REFERENCES pesanan (id) ON DELETE CASCADE,
  CONSTRAINT fk_item_produk FOREIGN KEY (id_produk)
    REFERENCES produk (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh. Nama brand dan harga adalah contoh untuk tugas.
INSERT INTO produk (nama, brand, kategori, ukuran_min, ukuran_maks, harga, status, warna, kode_warna, foto, dibuat_pada) VALUES
('Kemeja Batik Cap',   'Laras Rupa',  'Pakaian',  'S', 'XL', 245000, 'Tersedia',  'Biru Indigo', '#2B3550', 'kemeja-batik-cap-biru-indigo.jpg', '2026-12-15 09:00:00'),
('Kaos Katun Organik', 'Tapak Lokal', 'Pakaian',  'S', 'L',  129000, 'Tersedia',  'Putih',       '#EEEBEB', 'kaos-katun-organik-putih.jpg',     '2026-12-14 09:00:00'),
('Sneakers Kanvas',    'Tapak Lokal', 'Sepatu',   'M', 'XL', 289000, 'Tersedia',  'Hitam',       '#222224', 'sneakers-kanvas-hitam.jpg',        '2026-12-13 09:00:00'),
('Slip-on Rajut',      'Anyam Raya',  'Sepatu',   'S', 'L',  215000, 'Pre-order', 'Krem',        '#B9AE9C', 'slip-on-rajut-krem.jpg',           '2026-12-12 09:00:00'),
('Tote Bag Kanvas',    'Anyam Raya',  'Tas',      'M', 'M',   89000, 'Tersedia',  'Natural',     '#D5B698', 'tote-bag-kanvas-natural.jpg',      '2026-12-11 09:00:00'),
('Tas Anyam Rotan',    'Laras Rupa',  'Tas',      'S', 'M',  175000, 'Pre-order', 'Natural',     '#D8BFA0', 'tas-anyam-rotan-natural.jpg',      '2026-12-10 09:00:00'),
('Topi Fedora Jerami', 'Kota Lama',   'Aksesori', 'M', 'L',   79000, 'Tersedia',  'Natural',     '#C49666', 'topi-fedora-jerami-natural.jpg',   '2026-12-09 09:00:00'),
('Syal Rajut',         'Laras Rupa',  'Aksesori', 'M', 'M',  150000, 'Pre-order', 'Krem',        '#C9BCA2', 'syal-rajut-krem.jpg',              '2026-12-08 09:00:00');

INSERT INTO warna_produk (id_produk, nama, kode_hex, foto) VALUES
((SELECT id FROM produk WHERE nama = 'Kemeja Batik Cap'),   'Cokelat Sogan', '#6B4A2E', 'kemeja-batik-cap-cokelat-sogan.jpg'),
((SELECT id FROM produk WHERE nama = 'Kemeja Batik Cap'),   'Hijau Botol',   '#2F4F3A', 'kemeja-batik-cap-hijau-botol.jpg'),
((SELECT id FROM produk WHERE nama = 'Kemeja Batik Cap'),   'Merah Marun',   '#6E2232', 'kemeja-batik-cap-merah-marun.jpg'),
((SELECT id FROM produk WHERE nama = 'Kaos Katun Organik'), 'Hitam',         '#262626', 'kaos-katun-organik-hitam.jpg'),
((SELECT id FROM produk WHERE nama = 'Kaos Katun Organik'), 'Hijau Sage',    '#9CAF88', 'kaos-katun-organik-hijau-sage.jpg'),
((SELECT id FROM produk WHERE nama = 'Kaos Katun Organik'), 'Abu-abu',       '#8C8F93', 'kaos-katun-organik-abu-abu.jpg'),
((SELECT id FROM produk WHERE nama = 'Sneakers Kanvas'),    'Biru Navy',     '#2E3B55', 'sneakers-kanvas-biru-navy.jpg'),
((SELECT id FROM produk WHERE nama = 'Sneakers Kanvas'),    'Merah Marun',   '#6E2232', 'sneakers-kanvas-merah-marun.jpg'),
((SELECT id FROM produk WHERE nama = 'Slip-on Rajut'),      'Abu-abu',       '#8C8F93', 'slip-on-rajut-abu-abu.jpg'),
((SELECT id FROM produk WHERE nama = 'Slip-on Rajut'),      'Hijau Sage',    '#9CAF88', 'slip-on-rajut-hijau-sage.jpg'),
((SELECT id FROM produk WHERE nama = 'Tote Bag Kanvas'),    'Hitam',         '#262626', 'tote-bag-kanvas-hitam.jpg'),
((SELECT id FROM produk WHERE nama = 'Tote Bag Kanvas'),    'Hijau Army',    '#4B5320', 'tote-bag-kanvas-hijau-army.jpg'),
((SELECT id FROM produk WHERE nama = 'Tote Bag Kanvas'),    'Biru Navy',     '#2E3B55', 'tote-bag-kanvas-biru-navy.jpg'),
((SELECT id FROM produk WHERE nama = 'Tas Anyam Rotan'),    'Cokelat Tua',   '#4A3226', 'tas-anyam-rotan-cokelat-tua.jpg'),
((SELECT id FROM produk WHERE nama = 'Tas Anyam Rotan'),    'Cokelat Madu',  '#9C6E45', 'tas-anyam-rotan-cokelat-madu.jpg'),
((SELECT id FROM produk WHERE nama = 'Topi Fedora Jerami'), 'Hitam',         '#262626', 'topi-fedora-jerami-hitam.jpg'),
((SELECT id FROM produk WHERE nama = 'Topi Fedora Jerami'), 'Cokelat',       '#7A5236', 'topi-fedora-jerami-cokelat.jpg'),
((SELECT id FROM produk WHERE nama = 'Syal Rajut'),         'Abu Tua',       '#5E6166', 'syal-rajut-abu-tua.jpg'),
((SELECT id FROM produk WHERE nama = 'Syal Rajut'),         'Merah Bata',    '#A0472E', 'syal-rajut-merah-bata.jpg'),
((SELECT id FROM produk WHERE nama = 'Syal Rajut'),         'Hijau Botol',   '#2F4F3A', 'syal-rajut-hijau-botol.jpg');
