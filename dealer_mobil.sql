-- ============================================================
-- Basis data: dealer_mobil (Sistem Informasi Dealer Mobil)
-- Impor melalui phpMyAdmin atau: mysql -u root < dealer_mobil.sql
-- Akun awal (admin, sales, owner) memakai kata sandi yang tertulis pada README.md.
-- Segera ganti kata sandi setelah login pertama.
-- ============================================================
CREATE DATABASE IF NOT EXISTS `dealer_mobil` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dealer_mobil`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `detail_servis`;
DROP TABLE IF EXISTS `servis`;
DROP TABLE IF EXISTS `penjualan`;
DROP TABLE IF EXISTS `mekanik`;
DROP TABLE IF EXISTS `sparepart`;
DROP TABLE IF EXISTS `mobil`;
DROP TABLE IF EXISTS `pelanggan`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','sales','owner') NOT NULL DEFAULT 'sales',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `alamat` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mobil` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_mobil` VARCHAR(30) NOT NULL,
  `model` VARCHAR(100) NOT NULL,
  `tipe` ENUM('mpv','suv','hatchback','sedan','pickup') NOT NULL DEFAULT 'mpv',
  `warna` VARCHAR(40) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stok` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_mobil_kode` (`kode_mobil`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `sparepart` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_sparepart` VARCHAR(30) NOT NULL,
  `nama_sparepart` VARCHAR(100) NOT NULL,
  `kategori` ENUM('oli','filter','rem','transmisi','kelistrikan','ban','lainnya') NOT NULL DEFAULT 'lainnya',
  `satuan` VARCHAR(20) NOT NULL DEFAULT 'pcs',
  `stok` INT(11) NOT NULL DEFAULT 0,
  `harga_beli` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `harga_jual` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_sparepart_kode` (`kode_sparepart`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mekanik` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `spesialisasi` VARCHAR(100) NOT NULL,
  `status` ENUM('tersedia','sibuk') NOT NULL DEFAULT 'tersedia',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `penjualan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_faktur` VARCHAR(30) NOT NULL,
  `pelanggan_id` INT(11) UNSIGNED NOT NULL,
  `mobil_id` INT(11) UNSIGNED NOT NULL,
  `user_id` INT(11) UNSIGNED NULL,
  `metode` ENUM('tunai','kredit') NOT NULL DEFAULT 'tunai',
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `uang_muka` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `tenor` INT(11) NOT NULL DEFAULT 0,
  `bunga_persen` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `cicilan` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_bayar` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('lunas','kredit') NOT NULL DEFAULT 'lunas',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_penjualan_faktur` (`no_faktur`),
  KEY `idx_penjualan_pelanggan` (`pelanggan_id`),
  KEY `idx_penjualan_mobil` (`mobil_id`),
  CONSTRAINT `fk_penjualan_pelanggan`
    FOREIGN KEY (`pelanggan_id`)
    REFERENCES `pelanggan` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_penjualan_mobil`
    FOREIGN KEY (`mobil_id`)
    REFERENCES `mobil` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_penjualan_user`
    FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `servis` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_servis` VARCHAR(30) NOT NULL,
  `pelanggan_id` INT(11) UNSIGNED NOT NULL,
  `mekanik_id` INT(11) UNSIGNED NOT NULL,
  `plat_nomor` VARCHAR(15) NOT NULL,
  `model_mobil` VARCHAR(60) NOT NULL,
  `jenis` ENUM('berkala','ringan','berat') NOT NULL DEFAULT 'berkala',
  `keluhan` TEXT NOT NULL,
  `biaya_jasa` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_sparepart` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `total_biaya` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('proses','selesai') NOT NULL DEFAULT 'proses',
  `status_bayar` ENUM('belum','lunas') NOT NULL DEFAULT 'belum',
  `metode_bayar` ENUM('cash','qris','debit') NULL,
  `jumlah_bayar` DECIMAL(12,2) NULL,
  `kembalian` DECIMAL(12,2) NULL,
  `dibayar_pada` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_servis_kode` (`kode_servis`),
  KEY `idx_servis_pelanggan` (`pelanggan_id`),
  KEY `idx_servis_mekanik` (`mekanik_id`),
  CONSTRAINT `fk_servis_pelanggan`
    FOREIGN KEY (`pelanggan_id`)
    REFERENCES `pelanggan` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_servis_mekanik`
    FOREIGN KEY (`mekanik_id`)
    REFERENCES `mekanik` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `detail_servis` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `servis_id` INT(11) UNSIGNED NOT NULL,
  `sparepart_id` INT(11) UNSIGNED NOT NULL,
  `jumlah` INT(11) NOT NULL DEFAULT 1,
  `harga_satuan` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_detail_servis` (`servis_id`),
  KEY `idx_detail_sparepart` (`sparepart_id`),
  CONSTRAINT `fk_detail_servis`
    FOREIGN KEY (`servis_id`)
    REFERENCES `servis` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_sparepart`
    FOREIGN KEY (`sparepart_id`)
    REFERENCES `sparepart` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data awal
-- ------------------------------------------------------------
INSERT INTO `users` (`id`,`username`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
(1,'admin','admin@mutiaraauto.test','$2y$10$D/LqKerjr9YBfT6KulZiD.vbNPHiPTI17uEFMSat6Jtku3L0INFT2','admin',NOW(),NOW()),
(2,'sales','sales@mutiaraauto.test','$2y$10$D/LqKerjr9YBfT6KulZiD.vbNPHiPTI17uEFMSat6Jtku3L0INFT2','sales',NOW(),NOW()),
(3,'owner','owner@mutiaraauto.test','$2y$10$D/LqKerjr9YBfT6KulZiD.vbNPHiPTI17uEFMSat6Jtku3L0INFT2','owner',NOW(),NOW());

INSERT INTO `pelanggan` (`id`,`nama`,`telepon`,`alamat`,`created_at`,`updated_at`) VALUES
(1,'Andi Pratama','081311110001','Jl. Raya Abepura No. 12, Jayapura',NOW(),NOW()),
(2,'Siti Rahma','081311110002','Jl. Percetakan No. 5, Jayapura',NOW(),NOW()),
(3,'Yohanes Wally','081311110003','Jl. Sentani Kota No. 21, Jayapura',NOW(),NOW()),
(4,'Maria Kogoya','081311110004','Jl. Waena Indah No. 7, Jayapura',NOW(),NOW()),
(5,'Budi Hartono','081311110005','Perumahan Kotaraja Blok C-9, Jayapura',NOW(),NOW()),
(6,'Dewi Lestari','081311110006','Jl. Ahmad Yani No. 30, Jayapura',NOW(),NOW());

INSERT INTO `mobil` (`id`,`kode_mobil`,`model`,`tipe`,`warna`,`harga`,`stok`,`created_at`,`updated_at`) VALUES
(1,'MBL-001','Toyota Avanza 1.3 G','mpv','Putih',255000000,6,NOW(),NOW()),
(2,'MBL-002','Daihatsu Xenia 1.3 R','mpv','Silver',238000000,5,NOW(),NOW()),
(3,'MBL-003','Suzuki Ertiga GX','mpv','Abu-abu',268000000,4,NOW(),NOW()),
(4,'MBL-004','Honda Brio RS','hatchback','Merah',232000000,7,NOW(),NOW()),
(5,'MBL-005','Toyota Agya 1.2 G','hatchback','Putih',175000000,8,NOW(),NOW()),
(6,'MBL-006','Toyota Raize 1.0 Turbo','suv','Hitam',258000000,4,NOW(),NOW()),
(7,'MBL-007','Honda HR-V 1.5 S','suv','Abu-abu',395000000,3,NOW(),NOW()),
(8,'MBL-008','Mitsubishi Pajero Sport Dakar','suv','Hitam',575000000,2,NOW(),NOW()),
(9,'MBL-009','Toyota Vios 1.5 G','sedan','Putih',310000000,3,NOW(),NOW()),
(10,'MBL-010','Mitsubishi L300 Pick-up','pickup','Hitam',265000000,5,NOW(),NOW());

INSERT INTO `sparepart` (`id`,`kode_sparepart`,`nama_sparepart`,`kategori`,`satuan`,`stok`,`harga_beli`,`harga_jual`,`created_at`,`updated_at`) VALUES
(1,'SP-001','Oli Mesin 10W-40 4 L','oli','botol',40,210000,285000,NOW(),NOW()),
(2,'SP-002','Oli Mesin 5W-30 Full Synthetic 4 L','oli','botol',30,380000,485000,NOW(),NOW()),
(3,'SP-003','Filter Oli','filter','pcs',35,38000,55000,NOW(),NOW()),
(4,'SP-004','Filter Udara','filter','pcs',22,75000,110000,NOW(),NOW()),
(5,'SP-005','Kampas Rem Depan','rem','set',14,320000,450000,NOW(),NOW()),
(6,'SP-006','Kampas Rem Belakang','rem','set',12,260000,365000,NOW(),NOW()),
(7,'SP-007','Busi Iridium','kelistrikan','pcs',40,65000,95000,NOW(),NOW()),
(8,'SP-008','Aki 12V 45Ah','kelistrikan','pcs',8,750000,950000,NOW(),NOW()),
(9,'SP-009','Kopling Set','transmisi','set',4,1200000,1650000,NOW(),NOW()),
(10,'SP-010','Minyak Rem DOT 3','lainnya','botol',25,28000,42000,NOW(),NOW()),
(11,'SP-011','Wiper Blade Set','lainnya','set',18,60000,95000,NOW(),NOW()),
(12,'SP-012','Ban Luar 185/65 R15','ban','pcs',20,700000,890000,NOW(),NOW());

INSERT INTO `mekanik` (`id`,`nama`,`telepon`,`spesialisasi`,`status`,`created_at`,`updated_at`) VALUES
(1,'Rudi Hermawan','081322220001','Servis berkala dan tune up','tersedia',NOW(),NOW()),
(2,'Agus Salim','081322220002','Sistem rem dan kaki-kaki','tersedia',NOW(),NOW()),
(3,'Frans Mote','081322220003','Mesin dan transmisi','sibuk',NOW(),NOW()),
(4,'Hasan Basri','081322220004','Kelistrikan dan AC','tersedia',NOW(),NOW());

INSERT INTO `penjualan` (`id`,`no_faktur`,`pelanggan_id`,`mobil_id`,`user_id`,`metode`,`harga`,`uang_muka`,`tenor`,`bunga_persen`,`cicilan`,`total_bayar`,`status`,`created_at`,`updated_at`) VALUES
(1,CONCAT('FJ-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '01'),4,4,2,'tunai',232000000,0,0,0,0,232000000,'lunas',NOW(),NOW()),
(2,CONCAT('FJ-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '02'),5,6,2,'kredit',258000000,60000000,36,8,6820000,305520000,'kredit',NOW(),NOW());

INSERT INTO `servis` (`id`,`kode_servis`,`pelanggan_id`,`mekanik_id`,`plat_nomor`,`model_mobil`,`jenis`,`keluhan`,`biaya_jasa`,`total_sparepart`,`total_biaya`,`status`,`status_bayar`,`metode_bayar`,`jumlah_bayar`,`kembalian`,`dibayar_pada`,`created_at`,`updated_at`) VALUES
(1,CONCAT('SRV-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '01'),1,1,'PA 1234 AB','Toyota Avanza 1.3 G','berkala','Servis berkala 10.000 km',150000,340000,490000,'selesai','lunas','cash',500000,10000,NOW(),NOW(),NOW()),
(2,CONCAT('SRV-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '02'),2,2,'PA 5678 CD','Daihatsu Xenia 1.3 R','ringan','Rem depan berdecit',100000,450000,550000,'selesai','belum',NULL,NULL,NULL,NULL,NOW(),NOW()),
(3,CONCAT('SRV-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '03'),3,3,'PA 9012 EF','Honda Brio RS','berat','Mesin brebet dan tarikan terasa berat',300000,490000,790000,'proses','belum',NULL,NULL,NULL,NULL,NOW(),NOW());

INSERT INTO `detail_servis` (`id`,`servis_id`,`sparepart_id`,`jumlah`,`harga_satuan`,`subtotal`) VALUES
(1,1,1,1,285000,285000),
(2,1,3,1,55000,55000),
(3,2,5,1,450000,450000),
(4,3,7,4,95000,380000),
(5,3,4,1,110000,110000);
