-- Database Galeri Fashion Lokal
-- Cara pakai di XAMPP: buka http://localhost/phpmyadmin, pilih tab Import,
-- pilih berkas ini, lalu klik Import (atau Go).
-- Mengimpor ulang berkas ini akan mengembalikan data contoh, akun admin, dan menghapus semua pesanan.

CREATE DATABASE IF NOT EXISTS galeri_fashion
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE galeri_fashion;

DROP TABLE IF EXISTS pesanan_item;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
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

-- Satu baris = satu produk dari satu brand lokal.
CREATE TABLE produk (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(60)  NOT NULL,
  brand       VARCHAR(40)  NOT NULL,
  kategori    VARCHAR(20)  NOT NULL,                     -- Pakaian, Sepatu, Tas, Aksesori
  ukuran_min  VARCHAR(2)   NOT NULL,                     -- S, M, L, atau XL
  ukuran_maks VARCHAR(2)   NOT NULL,                     -- S, M, L, atau XL, tidak lebih kecil dari ukuran_min
  harga       INT UNSIGNED NOT NULL,                     -- rupiah, 10.000 sampai 5.000.000
  status      VARCHAR(10)  NOT NULL DEFAULT 'Tersedia',  -- Tersedia atau Pre-order
  foto        VARCHAR(100) NOT NULL,                     -- nama berkas di folder uploads
  dibuat_pada DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_produk_brand (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu pesanan (satu nota) dari pembeli.
CREATE TABLE pesanan (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_pembeli VARCHAR(60)  NOT NULL,
  whatsapp     VARCHAR(13)  NOT NULL,
  total        INT UNSIGNED NOT NULL,                    -- jumlah semua subtotal
  status       VARCHAR(10)  NOT NULL DEFAULT 'Baru',     -- Baru, Diproses, Selesai
  dibuat_pada  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Satu baris = satu produk dengan satu ukuran di dalam pesanan.
-- nama_produk, brand, dan harga_satuan disalin saat memesan, jadi nota tetap utuh
-- walaupun produknya kemudian diubah atau dihapus pengelola.
CREATE TABLE pesanan_item (
  id           INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  id_pesanan   INT UNSIGNED     NOT NULL,
  id_produk    INT UNSIGNED     NULL,
  nama_produk  VARCHAR(60)      NOT NULL,
  brand        VARCHAR(40)      NOT NULL,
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
INSERT INTO produk (nama, brand, kategori, ukuran_min, ukuran_maks, harga, status, foto, dibuat_pada) VALUES
('Kemeja Batik Cap',        'Laras Rupa',  'Pakaian',  'S', 'XL', 245000, 'Tersedia',  'kemeja-batik-cap.jpg',     '2026-12-15 09:00:00'),
('Kaos Katun Organik',      'Tapak Lokal', 'Pakaian',  'S', 'L',  129000, 'Tersedia',  'kaos-katun-organik.jpg',   '2026-12-14 09:00:00'),
('Sneakers Kanvas Hitam',   'Tapak Lokal', 'Sepatu',   'M', 'XL', 289000, 'Tersedia',  'sneakers-kanvas-hitam.jpg','2026-12-13 09:00:00'),
('Slip-on Rajut',           'Anyam Raya',  'Sepatu',   'S', 'L',  215000, 'Pre-order', 'slip-on-rajut.jpg',        '2026-12-12 09:00:00'),
('Tote Bag Kanvas',         'Anyam Raya',  'Tas',      'M', 'M',   89000, 'Tersedia',  'tote-bag-kanvas.jpg',      '2026-12-11 09:00:00'),
('Tas Anyam Rotan',         'Laras Rupa',  'Tas',      'S', 'M',  175000, 'Pre-order', 'tas-anyam-rotan.jpg',      '2026-12-10 09:00:00'),
('Topi Jerami Pita',        'Kota Lama',   'Aksesori', 'M', 'L',   79000, 'Tersedia',  'topi-jerami-pita.jpg',     '2026-12-09 09:00:00'),
('Syal Rajut',              'Laras Rupa',  'Aksesori', 'M', 'M',  150000, 'Pre-order', 'syal-rajut.jpg',           '2026-12-08 09:00:00');
