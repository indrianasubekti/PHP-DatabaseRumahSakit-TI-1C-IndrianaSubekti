-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 08:01 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `dokter`
--

CREATE TABLE `dokter` (
  `id_dokter` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dokter`
--

INSERT INTO `dokter` (`id_dokter`, `nama`, `spesialisasi`) VALUES
('DK001', 'dr. Andi Wijaya, Sp.A', 'Anak'),
('DK002', 'dr. Citra Dewi, Sp.PD', 'Penyakit Dalam'),
('DK003', 'dr. Budi Santoso, Sp.B', 'Bedah Umum'),
('DK004', 'dr. Elia Fitriani, Sp.OG', 'Kandungan & Kebidanan'),
('DK005', 'dr. Gede Arya, Sp.M', 'Mata'),
('DK006', 'dr. Hana Lestari, Sp.KK', 'Kulit & Kelamin'),
('DK007', 'dr. Irfan Hakim, Sp.THT', 'THT'),
('DK008', 'dr. Kartika Putri, Sp.KJ', 'Kejiwaan / Psikiater'),
('DK009', 'dr. Lukman Nugroho, Sp.JP', 'Jantung & Pembuluh Darah'),
('DK010', 'dr. Narasati Utama, Sp.S', 'Saraf');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `no_rm` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text,
  `nohp` varchar(15) DEFAULT NULL,
  `jeniskel` enum('L','P') DEFAULT NULL,
  `jenis_layanan` varchar(50) DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`no_rm`, `nama`, `alamat`, `nohp`, `jeniskel`, `jenis_layanan`, `tgl_lahir`) VALUES
('RM001', 'Budi Santoso', 'Jl. Merdeka No. 12, Jakarta', '081234567890', 'L', 'BPJS', '1985-04-12'),
('RM002', 'Siti Aminah', 'Jl. Mawar No. 5, Bandung', '081398765432', 'P', 'Umum', '1990-11-23'),
('RM003', 'Ahmad Hidayat', 'Jl. Melati No. 8, Surabaya', '085612345678', 'L', 'Asuransi Swasta', '1978-01-15'),
('RM004', 'Dewi Lestari', 'Jl. Kenanga No. 21, Yogyakarta', '087811223344', 'P', 'BPJS', '1995-08-30'),
('RM005', 'Eko Prasetyo', 'Jl. Dahlia No. 14, Semarang', '081955667788', 'L', 'Umum', '1988-06-05'),
('RM006', 'Fitriani', 'Jl. Anggrek No. 3, Medan', '081222333444', 'P', 'BPJS', '2000-02-17'),
('RM007', 'Hendra Wijaya', 'Jl. Teratai No. 9, Makassar', '081344556677', 'L', 'Umum', '1973-10-10'),
('RM008', 'Indah Permatasari', 'Jl. Kamboja No. 11, Palembang', '085788990011', 'P', 'Asuransi Swasta', '1992-12-01'),
('RM009', 'Joko Susilo', 'Jl. Flamboyan No. 7, Malang', '081122334455', 'L', 'BPJS', '1965-07-25'),
('RM010', 'Kartika Putri', 'Jl. Tulip No. 18, Denpasar', '081355667788', 'P', 'Umum', '1998-05-14'),
('RM011', 'Lukman Hakim', 'Jl. Sakura No. 4, Solo', '085299887766', 'L', 'BPJS', '1982-03-22'),
('RM012', 'Mega Utami', 'Jl. Lili No. 25, Bogor', '087744332211', 'P', 'Umum', '1994-09-09'),
('RM013', 'Nugroho Adi', 'Jl. Cempaka No. 10, Balikpapan', '081266778899', 'L', 'Asuransi Swasta', '1980-11-03'),
('RM014', 'Olivia Amanda', 'Jl. Jasmine No. 2, Tangerang', '081311112222', 'P', 'BPJS', '2002-01-28'),
('RM015', 'Prasetyo Utomo', 'Jl. Bougenville No. 16, Bekasi', '085644445555', 'L', 'Umum', '1975-06-19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dokter`
--
ALTER TABLE `dokter`
  ADD PRIMARY KEY (`id_dokter`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`no_rm`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
