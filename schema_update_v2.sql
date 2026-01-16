-- 1. Create Settings Table
CREATE TABLE IF NOT EXISTS `tb_pengaturan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_aplikasi` varchar(100) NOT NULL DEFAULT 'Laundry Pro',
  `alamat` text,
  `no_telp` varchar(20),
  `info_bank` text,
  `logo` varchar(255) DEFAULT 'default_logo.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Insert Default Settings
INSERT INTO `tb_pengaturan` (`id`, `nama_aplikasi`, `alamat`, `no_telp`, `info_bank`) 
VALUES (1, 'Berkah Laundry', 'Jl. Merdeka No. 45, Jakarta', '0812-3456-7890', 'BCA: 1234567890 a/n Owner');

-- 3. Update Transaction Table (Payment Method)
ALTER TABLE `tb_transaksi` 
ADD COLUMN `metode_bayar` ENUM('tunai', 'qris') DEFAULT 'tunai' AFTER `biaya_tambahan`;

-- 4. Update User Table (Profile Picture)
ALTER TABLE `tb_user` 
ADD COLUMN `foto` VARCHAR(255) DEFAULT 'default.jpg' AFTER `role`;

-- 5. Cleanup Customer Table (Remove NIK)
ALTER TABLE `tb_pelanggan` 
DROP COLUMN `no_ktp`;
