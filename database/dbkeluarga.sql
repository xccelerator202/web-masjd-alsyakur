-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 08:51 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbkeluarga`
--

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
(1, 'Kajian Rutin', 'Kajian rutin yang diikuti jamaah, berupa tafsir Al-Quran, hadits, fiqh, atau topik agama lainnya. Biasanya diadakan malam hari setelah shalat Isya atau pada waktu tertentu.', 'kajian.jpg'),
(2, 'Shalat Berjamaah', 'Masjid menjadi tempat utama shalat berjamaah: shalat lima waktu, shalat Jumat, serta shalat Idul Fitri dan Idul Adha.', 'sholat.jpg'),
(3, 'Tarawih', 'Selama bulan Ramadan, masjid mengadakan shalat Tarawih berjamaah setelah shalat Isya, yaitu shalat sunnah khusus bulan Ramadan.', 'tarawih.jpg'),
(4, 'Ceramah dan Khutbah Jumat', 'Khutbah Jumat adalah khutbah wajib yang dilakukan setiap hari Jumat di masjid. Ceramah lainnya bertujuan memberi pengajaran, nasihat, dan bimbingan agama kepada jamaah.', 'jumatan.jpg'),
(5, 'Program Sosial', 'Bantuan kepada warga yang membutuhkan, pengumpulan dan penyaluran makanan bagi yang kurang mampu, serta program pemberdayaan ekonomi.', 'programsosial.jpeg'),
(6, 'Program Pendidikan Agama', 'Kursus tajwid, kursus membaca Al-Quran, pengajian anak-anak, dan kegiatan belajar agama lainnya.', 'sholat1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kritik_saran`
--

CREATE TABLE `kritik_saran` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kritik_saran` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kritik_saran`
--

INSERT INTO `kritik_saran` (`id`, `nama`, `kritik_saran`) VALUES
(1, 'Jo', 'Perbagus lagi webnya'),
(2, 'Jov', 'tes');

-- --------------------------------------------------------

--
-- Table structure for table `tkeluarga`
--

CREATE TABLE `tkeluarga` (
  `id_keluarga` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `alamat` text DEFAULT NULL,
  `rtrw` varchar(20) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `agama` varchar(50) NOT NULL,
  `statuss` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tkeluarga`
--

INSERT INTO `tkeluarga` (`id_keluarga`, `nik`, `nama`, `tempat`, `tanggal`, `alamat`, `rtrw`, `jenis_kelamin`, `agama`, `statuss`) VALUES
(1, '3275010101900001', 'Budi Santoso', 'Bekasi', '1990-01-01', 'Jl. Melati No. 1', '001/002', 'Laki-laki', 'Islam', 'Sudah Menikah');

-- --------------------------------------------------------

--
-- Table structure for table `user_form`
--

CREATE TABLE `user_form` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_form`
--

INSERT INTO `user_form` (`id`, `email`, `password`, `level`) VALUES
(1, 'admin@masjid.com', '$2y$12$oBwzDfWU7D9YdF37xBLWQulRDsix6ehCrAFBWthZ3CakLg/0ezXa6', 'admin'),
(2, 'jovan@gmail.com', '$2y$12$wx4oTFVc0FptB4aDyo969exNFpl0uzw6ZbqCRct5VP4aUMo4Wzsmq', 'user'),
(3, 'jovan.vikesha@gmail.com', '$2y$12$iPcdLYIE53kV0fOncLC9WOTsIwtMBJ5A8DVzdxbSnUQRNVKjAMhFy', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kritik_saran`
--
ALTER TABLE `kritik_saran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tkeluarga`
--
ALTER TABLE `tkeluarga`
  ADD PRIMARY KEY (`id_keluarga`);

--
-- Indexes for table `user_form`
--
ALTER TABLE `user_form`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kritik_saran`
--
ALTER TABLE `kritik_saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tkeluarga`
--
ALTER TABLE `tkeluarga`
  MODIFY `id_keluarga` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_form`
--
ALTER TABLE `user_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
