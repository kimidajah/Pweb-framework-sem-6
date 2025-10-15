-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2025 at 08:29 AM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_mahasiswa;`
--

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(15) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `hobi` text DEFAULT NULL,
  `agama` varchar(20) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `hobi`, `agama`, `keterangan`) VALUES
(3, '220102003', 'Budi Santoso', 'Surabaya', '2000-11-20', 'Laki-laki', 'Memprogram', 'Kristen', 'Mahasiswa Teknik Komputer'),
(5, '220102050', 'Muhamad Hilman Nur Hakim', 'Bandung', '2004-04-08', 'Laki-laki', '', 'Islam', 'Universitas Muhamadyah Bandung , '),
(6, '220102004', 'Adi Maulana', 'Bandung', '2004-07-03', 'Laki-laki', 'Mengarang', 'Islam', 'saint dan teknologi\r\n'),
(7, '220102084', 'Tubagus Daffa Nabil Daifullah', 'Bandung', '2004-06-19', 'Laki-laki', 'Mengarang', 'Islam', 'Teknik Informatika'),
(8, '220102040', 'Indra Darmawan', 'Bandung', '2003-12-10', 'Laki-laki', 'Catur', 'Islam', 'Pweb Framework'),
(9, '220102080', 'Raka Zeniusa Barron', 'Bandung', '2004-01-16', 'Laki-laki', '', 'Islam', 'Muhamadiyah');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
