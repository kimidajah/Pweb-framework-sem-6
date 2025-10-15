-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2025 at 09:37 AM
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
-- Database: `toko`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `kdbrg` varchar(5) NOT NULL,
  `nmbrg` varchar(50) DEFAULT NULL,
  `hargasat` decimal(10,2) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`kdbrg`, `nmbrg`, `hargasat`, `jumlah`) VALUES
('AT001', 'Pulpen Biru', '3000.00', 92),
('AT002', 'Buku Tulis', '5000.00', 95),
('AT003', 'Tempat Pensil helo kity', '15000.00', NULL),
('AT009', 'Teh Pucuk ', '4000.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dpenjualan`
--

CREATE TABLE `dpenjualan` (
  `nonota` varchar(5) NOT NULL,
  `kdbrg` varchar(5) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dpenjualan`
--

INSERT INTO `dpenjualan` (`nonota`, `kdbrg`, `jumlah`) VALUES
('NP001', 'AT009', 60),
('NP003', 'AT001', 2);

-- --------------------------------------------------------

--
-- Table structure for table `mpenjualan`
--

CREATE TABLE `mpenjualan` (
  `nonota` varchar(5) NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(30) DEFAULT NULL,
  `totalitem` int(11) DEFAULT NULL,
  `totalharga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `mpenjualan`
--

INSERT INTO `mpenjualan` (`nonota`, `tanggal`, `pelanggan`, `totalitem`, `totalharga`) VALUES
('NP001', '2025-04-29', '9', 60, '240000.00'),
('NP003', '2025-04-11', '2', 2, '6000.00');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `nopel` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `telp` varchar(15) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`nopel`, `nama`, `telp`, `alamat`) VALUES
('2', 'akbar', '12345678', 'majalaya'),
('9', 'Indra Ganteng', '1922', 'Jeger Bumhar');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kdbrg`);

--
-- Indexes for table `dpenjualan`
--
ALTER TABLE `dpenjualan`
  ADD PRIMARY KEY (`nonota`,`kdbrg`);

--
-- Indexes for table `mpenjualan`
--
ALTER TABLE `mpenjualan`
  ADD PRIMARY KEY (`nonota`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`nopel`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
