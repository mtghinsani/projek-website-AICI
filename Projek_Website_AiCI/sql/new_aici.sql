-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 04:08 PM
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
-- Database: `new_aici`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id_artikel` int(11) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `ulasan` text NOT NULL,
  `poin_1` text NOT NULL,
  `poin_2` text NOT NULL,
  `poin_3` text NOT NULL,
  `judul_1` varchar(200) NOT NULL,
  `sub_judul_1.1` varchar(200) NOT NULL,
  `isi_1.1` text NOT NULL,
  `sub_judul_1.2` varchar(200) NOT NULL,
  `isi_1.2` text NOT NULL,
  `sub_judul_1.3` varchar(200) NOT NULL,
  `isi_1.3` text NOT NULL,
  `sub_judul_1.4` varchar(200) NOT NULL,
  `isi_1.4` text NOT NULL,
  `sub_judul_1.5` varchar(200) NOT NULL,
  `isi_1.5` text NOT NULL,
  `judul_2` varchar(200) NOT NULL,
  `sub_judul_2.1` varchar(200) NOT NULL,
  `isi_2.1` text NOT NULL,
  `sub_judul_2.2` varchar(200) NOT NULL,
  `isi_2.2` text NOT NULL,
  `sub_judul_2.3` varchar(200) NOT NULL,
  `isi_2.3` text NOT NULL,
  `sub_judul_2.4` varchar(200) NOT NULL,
  `isi_2.4` text NOT NULL,
  `sub_judul_2.5` varchar(200) NOT NULL,
  `isi_2.5` text NOT NULL,
  `judul_3` varchar(200) NOT NULL,
  `sub_judul_3.1` varchar(200) NOT NULL,
  `isi_3.1` text NOT NULL,
  `sub_judul_3.2` varchar(200) NOT NULL,
  `isi_3.2` text NOT NULL,
  `sub_judul_3.3` varchar(200) NOT NULL,
  `isi_3.3` text NOT NULL,
  `sub_judul_3.4` varchar(200) NOT NULL,
  `isi_3.4` text NOT NULL,
  `sub_judul_3.5` varchar(200) NOT NULL,
  `isi_3.5` text NOT NULL,
  `judul_4` varchar(200) NOT NULL,
  `sub_judul_4.1` varchar(200) NOT NULL,
  `isi_4.1` text NOT NULL,
  `sub_judul_4.2` varchar(200) NOT NULL,
  `isi_4.2` text NOT NULL,
  `sub_judul_4.3` varchar(200) NOT NULL,
  `isi_4.3` text NOT NULL,
  `sub_judul_4.4` varchar(200) NOT NULL,
  `isi_4.4` text NOT NULL,
  `sub_judul_4.5` varchar(200) NOT NULL,
  `isi_4.5` text NOT NULL,
  `kesimpulan` text NOT NULL,
  `tgl` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id_galeri`, `foto`, `judul`, `deskripsi`) VALUES
(1, 'Grand-Launching-AiCI-3.jpg', 'Grand Launching AiCI', 'Grand launching AiCI dilakukan oleh dekan Fakultas MIPA Universitas Indonesia pada hari Kamis, 23 September 2021'),
(2, 'AI-Class-2.jpg', 'AI Class', 'Pelatihan yang diselenggarakan secara regular untuk siswa-siswi SD / MI, SMP / MTs, SMA / MA / SMK'),
(3, 'Kerjasama-dengan-SIT-Nurul-Fikri-3.png', 'Kerjasama dengan SIT Nurul Fikri', 'Penandatanganan naskah Kerjasama pengembangan pembelajaran AI dengan Yayasan SIT Nurul Fikri pada Senin, 29 November 2021'),
(4, 'Workshop-Kemendikbud-3.jpg', 'Workshop Kemendikbud', 'Workshop yang diselenggarakan atas kerjasama AiCI dengan Direktorat Kemitraan dan Penyelarasan Dunia Usaha dan Dunia Industri'),
(5, 'Workshop-Epson-1.jpg', 'Workshop Epson', 'Workshop yang diselenggarakan atas Kerjasama AiCI dengan PT Epson Indonesia yang bertujuan untuk memperkenalkan pembelajaran AI'),
(6, 'Kegiatan-Pembukaan-MBKM.png', 'Kegiatan Pembukaan MBKM', 'Pembukaan Program Studi Independen Bersertifikat &quot;Internship Program For Indonesian Artificial Intellegence (AI) Talents&quot;');

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id_mitra` int(11) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id_mitra`, `foto`) VALUES
(1, '400-kominfo.png'),
(2, '400-kemendikbud.png'),
(3, '400-bahasa_kita.png'),
(4, '400-emliku.png'),
(5, '400-helber.png'),
(6, '400-imajin.png'),
(7, '400-jarvis.png'),
(8, '400-nusa-aksara-teknologi.png'),
(9, '400-pgri.png'),
(10, '400-primeskills.png'),
(11, '400-starchain.png'),
(12, '400-tunas-muda-school.png'),
(13, '400-ubtech.png'),
(14, '400-uin-bandung.png'),
(15, '400-widya.png');

-- --------------------------------------------------------

--
-- Table structure for table `tim`
--

CREATE TABLE `tim` (
  `id_tim` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tim`
--

INSERT INTO `tim` (`id_tim`, `nama`, `jabatan`, `foto`) VALUES
(1, 'Kiwi Aliwarga', 'Founder', 'kiwi.png'),
(2, 'Baiq Hana Susanti', 'Direktur', 'Baiq Hana Susanti.jpg'),
(3, 'Djati Handoko', 'Wakil Direktur', 'Djati Handoko.JPG'),
(4, 'Citra Chairunnisa', 'Staff', 'Citra Chairunnisa.jpg'),
(5, 'dery', 'Staff', 'dery.jpg'),
(6, 'faisal', 'Staff', 'faisal.jpg'),
(7, 'Rayfan', 'Staff', 'Rayfan.jpg'),
(8, 'Hazmii', 'Staff', 'Hazmii.jpg'),
(9, 'salma', 'Staff', 'salma.jpg'),
(10, 'Ilu', 'Staff', 'Ilu.jpg'),
(11, 'Prawito Prajitno', 'Tutor', 'Prawito Prajitno.jpg'),
(12, 'Santoso Soekirno', 'Tutor', 'Santoso Soekirno.jpg'),
(13, 'Surya Darma', 'Tutor', 'Surya Darma.jpg'),
(14, 'Sastra Kusuma Wijaya', 'Tutor', 'Sastra Kusuma Wijaya.jpg'),
(15, 'Mohammad Zdit Taqwa', 'Tutor', 'Mohammad Zdit Taqwa.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id_artikel`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id_mitra`);

--
-- Indexes for table `tim`
--
ALTER TABLE `tim`
  ADD PRIMARY KEY (`id_tim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id_artikel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tim`
--
ALTER TABLE `tim`
  MODIFY `id_tim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
