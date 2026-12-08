-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 05:19 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `borangpermohonan`
--

-- --------------------------------------------------------

--
-- Table structure for table `permohonan`
--

CREATE TABLE `permohonan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `matrik` varchar(30) DEFAULT NULL,
  `kp` varchar(12) DEFAULT NULL,
  `emel` varchar(100) DEFAULT NULL,
  `telefon` varchar(15) DEFAULT NULL,
  `nama_perniagaan` varchar(100) DEFAULT NULL,
  `jenis_perniagaan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `permohonan`
--

INSERT INTO `permohonan` (`id`, `nama`, `matrik`, `kp`, `emel`, `telefon`, `nama_perniagaan`, `jenis_perniagaan`) VALUES
(1, 'AINA NAZIRAH BINTI RAHMAT', '18DIT24F1234', '061012010556', 'ainazirahmat12@gmail.com', '01111273747', 'ayanar', 'pakaian');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `permohonan`
--
ALTER TABLE `permohonan`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
