-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for db_chofeeshop
CREATE DATABASE IF NOT EXISTS `db_chofeeshop` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_chofeeshop`;

-- Dumping structure for table db_chofeeshop.tb_item_pesanan
CREATE TABLE IF NOT EXISTS `tb_item_pesanan` (
  `Id_item_pesanan` int NOT NULL AUTO_INCREMENT,
  `Id_pesanan` int DEFAULT NULL,
  `Id_produk` int DEFAULT NULL,
  `Jumlah` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Subtotal` decimal(20,6) DEFAULT NULL,
  PRIMARY KEY (`Id_item_pesanan`),
  KEY `FK_tb_item_pesanan_tb_pesanan` (`Id_pesanan`),
  KEY `FK_tb_item_pesanan_tb_produk` (`Id_produk`),
  CONSTRAINT `FK_tb_item_pesanan_tb_pesanan` FOREIGN KEY (`Id_pesanan`) REFERENCES `tb_pesanan` (`Id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_tb_item_pesanan_tb_produk` FOREIGN KEY (`Id_produk`) REFERENCES `tb_produk` (`Id_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_kasir
CREATE TABLE IF NOT EXISTS `tb_kasir` (
  `Id_kasir` int NOT NULL AUTO_INCREMENT,
  `Nama_kasir` text,
  PRIMARY KEY (`Id_kasir`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_keranjang
CREATE TABLE IF NOT EXISTS `tb_keranjang` (
  `id_keranjang` int NOT NULL AUTO_INCREMENT,
  `Id_produk` int NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT (now()) ON UPDATE CURRENT_TIMESTAMP,
  `session_id` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id_keranjang`),
  KEY `Index 2` (`Id_produk`),
  CONSTRAINT `FK__tb_produk` FOREIGN KEY (`Id_produk`) REFERENCES `tb_produk` (`Id_produk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_member
CREATE TABLE IF NOT EXISTS `tb_member` (
  `Id_member` int NOT NULL AUTO_INCREMENT,
  `Nama_Lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL,
  `Nomor_telepon` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `Tanggal_daftar` timestamp NULL DEFAULT NULL,
  `Status` enum('active','inactive') DEFAULT NULL,
  PRIMARY KEY (`Id_member`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_pelanggan
CREATE TABLE IF NOT EXISTS `tb_pelanggan` (
  `Id_pelanggan` int NOT NULL AUTO_INCREMENT,
  `Nama_pelanggan` varchar(50) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL,
  `Nomor_telepon` varchar(50) DEFAULT NULL,
  `Alamat` text,
  PRIMARY KEY (`Id_pelanggan`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_pembayaran
CREATE TABLE IF NOT EXISTS `tb_pembayaran` (
  `Id_pembayaran` int NOT NULL AUTO_INCREMENT,
  `Id_pesanan` int NOT NULL,
  `Tanggal_pembayaran` datetime NOT NULL,
  `Metode_pembayaran` enum('Y','N') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Jumlah_yang_dibayarkan` decimal(20,6) NOT NULL,
  PRIMARY KEY (`Id_pembayaran`),
  KEY `FK_tb_pembayaran_tb_pesanan` (`Id_pesanan`),
  CONSTRAINT `FK_tb_pembayaran_tb_pesanan` FOREIGN KEY (`Id_pesanan`) REFERENCES `tb_pesanan` (`Id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_pesanan
CREATE TABLE IF NOT EXISTS `tb_pesanan` (
  `Id_pesanan` int NOT NULL AUTO_INCREMENT,
  `Id_pelanggan` int DEFAULT NULL,
  `Id_member` int DEFAULT NULL,
  `Tanggal_pemesanan` datetime DEFAULT NULL,
  `Total_jumlah_pembayaran` decimal(20,6) DEFAULT NULL,
  `Status` text,
  PRIMARY KEY (`Id_pesanan`),
  KEY `FK_tb_pesanan_tb_pelanggan` (`Id_pelanggan`),
  KEY `FK_tb_pesanan_tb_member` (`Id_member`),
  CONSTRAINT `FK_tb_pesanan_tb_member` FOREIGN KEY (`Id_member`) REFERENCES `tb_member` (`Id_member`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_tb_pesanan_tb_pelanggan` FOREIGN KEY (`Id_pelanggan`) REFERENCES `tb_pelanggan` (`Id_pelanggan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table db_chofeeshop.tb_produk
CREATE TABLE IF NOT EXISTS `tb_produk` (
  `Id_produk` int NOT NULL AUTO_INCREMENT,
  `Nama_produk` varchar(50) DEFAULT NULL,
  `Deskripsi` text,
  `Harga` decimal(11,0) DEFAULT NULL,
  `Kategori` text,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`Id_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
