-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 04:41 PM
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
-- Database: `absen_desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `id_pegawai` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `lat_masuk` varchar(50) DEFAULT NULL,
  `lng_masuk` varchar(50) DEFAULT NULL,
  `lat_pulang` varchar(50) DEFAULT NULL,
  `lng_pulang` varchar(50) DEFAULT NULL,
  `alamat_masuk` text DEFAULT NULL,
  `alamat_pulang` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id`, `id_pegawai`, `tanggal`, `jam_masuk`, `jam_pulang`, `lat_masuk`, `lng_masuk`, `lat_pulang`, `lng_pulang`, `alamat_masuk`, `alamat_pulang`, `created_at`) VALUES
(1, 2, '2026-02-09', '16:13:24', '16:13:30', '-6.9853152458647365', '107.75277977412549', '-6.9853152458647365', '107.75277977412549', NULL, NULL, '2026-02-09 15:13:24'),
(2, 3, '2026-02-10', '09:18:13', NULL, '-6.985270971900954', '107.75275213447954', NULL, NULL, NULL, NULL, '2026-02-10 02:18:13'),
(3, 3, '2026-02-11', '17:43:38', '17:43:44', '-7.001393639181745', '107.62025463773467', '-7.001393639181745', '107.62025463773467', NULL, NULL, '2026-02-11 10:43:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nip`, `nama`, `jabatan`, `username`, `password`, `role`, `created_at`, `foto`) VALUES
(1, 'ADMIN001', 'Administrator', 'IT Admin', 'admin', '$2y$10$Fvl7/Ru1chpjXqkAqXy1tummn5981AWwKMZ3MseWZrO8.HU.ApCjy', 'admin', '2026-02-09 04:18:43', 'default.jpg'),
(2, '0001', 'teddy', 'kepala desa', 'kades', '$2y$10$q3fhZ.vWFfmiCXqP9qpv7efwQLaAJT/ryz0nw3t4dFxjbhf5/BSHi', 'pegawai', '2026-02-09 15:13:00', 'profil_2_1770655649.png'),
(3, '0002', 'uzan', 'sekretaris desa', 'sekdes', '$2y$10$CCTrb2Z7bSTPAIfuzZe6.OBjsoa2CdHiPOy7D.PY.p6zimgIs9G.K', 'pegawai', '2026-02-10 02:06:55', 'default.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
