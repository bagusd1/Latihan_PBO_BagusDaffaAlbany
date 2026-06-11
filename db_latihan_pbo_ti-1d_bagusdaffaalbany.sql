-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 11, 2026 at 07:15 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_latihan_pbo_ti-1d_bagusdaffaalbany`
--

-- --------------------------------------------------------

--
-- Table structure for table `tiket`
--

CREATE TABLE `tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(255) NOT NULL,
  `jadwal_tayang` datetime NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` decimal(10,2) NOT NULL,
  `jenis_studio` enum('regular','imax','velvet') NOT NULL,
  `tipe_audio` varchar(100) DEFAULT NULL,
  `lokasi_baris` varchar(100) DEFAULT NULL,
  `kacamata_3d_id` varchar(50) DEFAULT NULL,
  `efek_gerak_fitur` tinyint(1) DEFAULT NULL,
  `bantal_selimut_pack` tinyint(1) DEFAULT NULL,
  `layanan_butler` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tiket`
--

INSERT INTO `tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(25, 'The Avengers: Secret Wars', '2026-06-15 13:00:00', 2, '50000.00', 'regular', 'Dolby Digital 5.1', 'F10, F11', NULL, NULL, NULL, NULL),
(26, 'The Avengers: Secret Wars', '2026-06-15 16:15:00', 1, '50000.00', 'regular', 'Dolby Digital 5.1', 'G05', NULL, NULL, NULL, NULL),
(27, 'Ngeri-Ngeri Sedap 2', '2026-06-15 14:00:00', 4, '45000.00', 'regular', 'Stereo', 'D1, D2, D3, D4', NULL, NULL, NULL, NULL),
(28, 'Ngeri-Ngeri Sedap 2', '2026-06-15 19:00:00', 2, '55000.00', 'regular', 'Stereo', 'C12, C13', NULL, NULL, NULL, NULL),
(29, 'Detective Conan: Movie 29', '2026-06-16 11:00:00', 1, '40000.00', 'regular', 'Dolby Digital 5.1', 'H08', NULL, NULL, NULL, NULL),
(30, 'Detective Conan: Movie 29', '2026-06-16 14:30:00', 3, '50000.00', 'regular', 'Dolby Digital 5.1', 'E03, E04, E05', NULL, NULL, NULL, NULL),
(31, 'KKN di Desa Penari 2', '2026-06-16 17:00:00', 2, '50000.00', 'regular', 'Dolby Digital 7.1', 'F01, F02', NULL, NULL, NULL, NULL),
(32, 'KKN di Desa Penari 2', '2026-06-16 21:30:00', 2, '55000.00', 'regular', 'Dolby Digital 7.1', 'E10, E11', NULL, NULL, NULL, NULL),
(33, 'Avatar 3: The Seed Bearer', '2026-06-15 12:00:00', 2, '95000.00', 'imax', 'IMAX 12-Channel', 'D08, D09', 'KM3D-001', 0, NULL, NULL),
(34, 'Avatar 3: The Seed Bearer', '2026-06-15 15:30:00', 1, '95000.00', 'imax', 'IMAX 12-Channel', 'C05', 'KM3D-002', 0, NULL, NULL),
(35, 'Avatar 3: The Seed Bearer', '2026-06-15 19:00:00', 2, '110000.00', 'imax', 'IMAX 12-Channel', 'E11, E12', 'KM3D-003', 1, NULL, NULL),
(36, 'Interstellar (Re-issue)', '2026-06-16 13:00:00', 2, '85000.00', 'imax', 'IMAX 6-Channel', 'B03, B04', NULL, 0, NULL, NULL),
(37, 'Interstellar (Re-issue)', '2026-06-16 16:45:00', 1, '85000.00', 'imax', 'IMAX 6-Channel', 'D12', NULL, 0, NULL, NULL),
(38, 'Star Wars: New Jedi Order', '2026-06-17 14:00:00', 3, '95000.00', 'imax', 'IMAX 12-Channel', 'E01, E02, E03', 'KM3D-055', 1, NULL, NULL),
(39, 'Star Wars: New Jedi Order', '2026-06-17 18:00:00', 2, '110000.00', 'imax', 'IMAX 12-Channel', 'D15, D16', 'KM3D-056', 1, NULL, NULL),
(40, 'Star Wars: New Jedi Order', '2026-06-17 21:30:00', 1, '110000.00', 'imax', 'IMAX 12-Channel', 'C07', 'KM3D-057', 0, NULL, NULL),
(41, 'La La Land 2', '2026-06-15 14:30:00', 2, '150000.00', 'velvet', 'Dolby Atmos', 'A01', NULL, 0, 1, 1),
(42, 'La La Land 2', '2026-06-15 17:30:00', 2, '150000.00', 'velvet', 'Dolby Atmos', 'A03', NULL, 0, 1, 0),
(43, 'La La Land 2', '2026-06-15 20:30:00', 2, '180000.00', 'velvet', 'Dolby Atmos', 'B02', NULL, 0, 1, 1),
(44, 'The Notebook (Special)', '2026-06-16 13:00:00', 2, '130000.00', 'velvet', 'Dolby Digital 5.1', 'A02', NULL, 0, 1, 0),
(45, 'The Notebook (Special)', '2026-06-16 16:00:00', 2, '130000.00', 'velvet', 'Dolby Digital 5.1', 'B01', NULL, 0, 1, 1),
(46, 'Dune: Part Three', '2026-06-17 13:15:00', 2, '160000.00', 'velvet', 'Dolby Atmos', 'C01', NULL, 1, 1, 1),
(47, 'Dune: Part Three', '2026-06-17 17:00:00', 2, '160000.00', 'velvet', 'Dolby Atmos', 'C02', NULL, 1, 1, 1),
(48, 'Dune: Part Three', '2026-06-17 20:45:00', 2, '200000.00', 'velvet', 'Dolby Atmos', 'B03', NULL, 1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
