-- Database LaundryKu (MySQL / MariaDB di Laragon)
CREATE DATABASE IF NOT EXISTS laundry_app
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundry_app;

-- Akun kasir (password disimpan sebagai hash, bukan teks asli)
CREATE TABLE IF NOT EXISTS kasir (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(20)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama          VARCHAR(60)  NOT NULL,
  dibuat_pada   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Daftar layanan dan harga per kg
CREATE TABLE IF NOT EXISTS layanan (
  id           TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode         VARCHAR(30) NOT NULL UNIQUE,
  nama         VARCHAR(80) NOT NULL,
  harga_per_kg INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

-- Transaksi laundry
-- harga_per_kg disalin saat transaksi dibuat, jadi struk lama tidak berubah
-- walaupun harga layanan diubah di kemudian hari.
CREATE TABLE IF NOT EXISTS transaksi (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode           VARCHAR(20)  NOT NULL UNIQUE,
  nama_pelanggan VARCHAR(80)  NOT NULL,
  berat          DECIMAL(5,1) NOT NULL,
  layanan_id     TINYINT UNSIGNED NOT NULL,
  harga_per_kg   INT UNSIGNED NOT NULL,
  total          INT UNSIGNED NOT NULL,
  tanggal_masuk  DATE NOT NULL,
  status         ENUM('Menunggu','Diproses','Selesai','Sudah Diambil') NOT NULL DEFAULT 'Menunggu',
  kasir_id       INT UNSIGNED NOT NULL,
  dibuat_pada    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_trx_layanan FOREIGN KEY (layanan_id) REFERENCES layanan(id),
  CONSTRAINT fk_trx_kasir   FOREIGN KEY (kasir_id)   REFERENCES kasir(id),
  INDEX idx_status (status),
  INDEX idx_tanggal (tanggal_masuk)
) ENGINE=InnoDB;

INSERT IGNORE INTO layanan (kode, nama, harga_per_kg) VALUES
  ('cuci_lipat',   'Wash, Dry & Fold (Cuci Lipat)',   6000),
  ('cuci_setrika', 'Wash, Dry & Iron (Cuci Setrika)', 7500),
  ('express',      'Express / Same-Day Service',      8000);
