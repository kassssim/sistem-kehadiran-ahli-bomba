-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 22, 2026 at 04:23 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kehadiran_ahli`
--

-- --------------------------------------------------------

--
-- Table structure for table `ahli`
--

DROP TABLE IF EXISTS `ahli`;
CREATE TABLE IF NOT EXISTS `ahli` (
  `nama` varchar(60) DEFAULT NULL,
  `nokp` varchar(12) NOT NULL,
  `id_kelas` int DEFAULT NULL,
  `tahap` varchar(20) DEFAULT NULL,
  `katalaluan` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`nokp`),
  KEY `id_kelas` (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ahli`
--

INSERT INTO `ahli` (`nama`, `nokp`, `id_kelas`, `tahap`, `katalaluan`) VALUES
('Kassim', '070114145123', 6, 'AHLI BIASA', '123'),
('Abu Semad', '070622016107', 6, 'ADMIN', '123');

-- --------------------------------------------------------

--
-- Table structure for table `aktiviti`
--

DROP TABLE IF EXISTS `aktiviti`;
CREATE TABLE IF NOT EXISTS `aktiviti` (
  `id_aktiviti` int NOT NULL AUTO_INCREMENT,
  `nama_aktiviti` text,
  `tarikh_aktiviti` date DEFAULT NULL,
  `masa_mula` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_aktiviti`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `aktiviti`
--

INSERT INTO `aktiviti` (`id_aktiviti`, `nama_aktiviti`, `tarikh_aktiviti`, `masa_mula`) VALUES
(1, 'Mesyuarat Agung', '2024-07-12', '00:18'),
(2, 'Latihan Kebakaran', '2024-07-12', '21:29'),
(3, 'Latihan Kawad Kaki', '2024-06-22', '21:27');

-- --------------------------------------------------------

--
-- Table structure for table `kehadiran`
--

DROP TABLE IF EXISTS `kehadiran`;
CREATE TABLE IF NOT EXISTS `kehadiran` (
  `id_aktiviti` int NOT NULL,
  `nokp` varchar(12) NOT NULL,
  `masa_hadir` time DEFAULT NULL,
  PRIMARY KEY (`id_aktiviti`,`nokp`),
  KEY `nokp` (`nokp`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kehadiran`
--

INSERT INTO `kehadiran` (`id_aktiviti`, `nokp`, `masa_hadir`) VALUES
(1, '070622016107', '12:00:34'),
(2, '070114145123', '11:15:11'),
(3, '070114145123', '11:15:33'),
(3, '070622016107', '11:16:21');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
CREATE TABLE IF NOT EXISTS `kelas` (
  `id_kelas` int NOT NULL AUTO_INCREMENT,
  `ting` varchar(2) DEFAULT NULL,
  `nama_kelas` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id_kelas`, `ting`, `nama_kelas`) VALUES
(1, '4', 'Bestari'),
(2, '4', 'Cekal'),
(3, '4', 'Dinamik'),
(4, '5', 'Bestari'),
(5, '5', 'Cekal'),
(6, '5', 'Dinamik');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ahli`
--
ALTER TABLE `ahli`
  ADD CONSTRAINT `ahli_ibfk_1` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `kehadiran`
--
ALTER TABLE `kehadiran`
  ADD CONSTRAINT `kehadiran_ibfk_1` FOREIGN KEY (`nokp`) REFERENCES `ahli` (`nokp`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kehadiran_ibfk_2` FOREIGN KEY (`id_aktiviti`) REFERENCES `aktiviti` (`id_aktiviti`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
