--
-- Database: `toko`
--

CREATE TABLE `barang` (
  `kdbrg` varchar(5) NOT NULL,
  `nmbrg` varchar(50) DEFAULT NULL,
  `hargasat` decimal(10,2) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `barang`
  ADD PRIMARY KEY (`kdbrg`);

INSERT INTO `barang` (`kdbrg`, `nmbrg`, `hargasat`, `jumlah`) VALUES
('AT001', 'Pulpen', 3000.00, 92),
('AT002', 'Buku Tulis', 5000.00, 95);

CREATE TABLE `mpenjualan` (
  `nonota` varchar(5) NOT NULL,
  `tanggal` date NOT NULL,
  `pelanggan` varchar(30) DEFAULT NULL,
  `totalitem` int(11) DEFAULT NULL,
  `totalharga` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `mpenjualan`
  ADD PRIMARY KEY (`nonota`);

INSERT INTO `mpenjualan` (`nonota`, `tanggal`, `pelanggan`, `totalitem`, `totalharga`) VALUES
('NP001', '2025-04-22', 'Pelanggan-1', 5, 19000.00),
('NP002', '2025-04-22', 'Pelanggan-2', 8, 30000.00);

CREATE TABLE `dpenjualan` (
  `nonota` varchar(5) NOT NULL,
  `kdbrg` varchar(5) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `dpenjualan`
  ADD PRIMARY KEY (`nonota`,`kdbrg`);

INSERT INTO `dpenjualan` (`nonota`, `kdbrg`, `jumlah`) VALUES
('NP001', 'AT001', 3),
('NP001', 'AT002', 2),
('NP002', 'AT001', 5),
('NP002', 'AT002', 3);


