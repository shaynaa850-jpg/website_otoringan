-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2026 at 02:20 PM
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
-- Database: `bengkel_tefa`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `password`) VALUES
(1, 'Admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `layanan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_user`
--

CREATE TABLE `booking_user` (
  `id_booking` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nomor` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `service` varchar(100) DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_user`
--

INSERT INTO `booking_user` (`id_booking`, `nama`, `nomor`, `tanggal`, `service`, `detail`, `status`, `tanggal_input`) VALUES
(11, 'rizky', '085689586', '2026-09-23', 'AC Tidak Dingin', 'ac saya tidak dingin', 'pending', '2026-05-09 10:58:54'),
(12, 'rahmad', '08598495', '2026-09-23', 'Ganti Oli', 'saya mau ganti oli', 'pending', '2026-05-09 10:59:27');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id_fasilitas` int(11) NOT NULL,
  `nama_fasilitas` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id_fasilitas`, `nama_fasilitas`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'fasilitas 1', '', 'fasilitas2.png', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(4, 'fasilitas 2', '', 'fas_69ff1275511191.57769592.png', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id_prestasi` int(11) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `tahun` year(4) NOT NULL,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id_prestasi`, `nama_siswa`, `jurusan`, `tahun`, `deskripsi`, `foto`, `tanggal_input`) VALUES
(2, 'ahmad ', 'teknik kendaraan ringan', '2025', 'juara 1 Lomba modifikasi mobil', 'logotkr.png', '2026-05-07 13:51:50'),
(3, 'putra', 'teknik kendaraan ringan', '2025', 'juara 3 Bongkar pasang engine', 'logotkr.png', '2026-05-07 13:56:58'),
(4, 'iky', 'teknik kendaraan ringan', '2022', 'juara 2 Eco driving competition', 'logotkr.png', '2026-05-08 11:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `tentang_kami`
--

CREATE TABLE `tentang_kami` (
  `id` int(11) NOT NULL,
  `sejarah` text NOT NULL,
  `keunggulan` text NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tentang_kami`
--

INSERT INTO `tentang_kami` (`id`, `sejarah`, `keunggulan`, `foto`) VALUES
(6, 'millennium auto service adlaah sebuah bengkel mobil yg di kelola oleh konsentrasi keahlian teknik \r\n          kendaraan ringan dengan kepala konsentrasi keahlian bapak gusma gumarang s.pd, millennium auto service beroperasi \r\n          melalui kerja sama strategis  dengan auto2000 cibinong kerja sama ini meliputi sinkronisasi \r\n          kurikulum, toyota auto2000 membantu menyelaraskan kurikulum smk negeri 1 cibinong dengan \r\n          standar industri terkini, memastikan siswa mempelajari keterampilan yang relevan. praktis\r\n          dari toyota auto2000 rutin memberikan pelajaran langsung di kelas untuk membekali siswa \r\n          dengan pengetahuan dan pengalaman praktis,pelatihan, dan diklat. toyota auto2000 memberikan \r\n          pelatihan teknis kepada siswa dan guru mencakup teknologi otomotif modern hingga menejemen\r\n          bengkel, toyota auto2000 juga memberikan berbagai bentuk support seperti peralatan praktik \r\n          teknologi terbaru serta materi pelatihan.', 'Bengkel kami didukung penuh  oleh auto2000 member of astra. kendaraan anda akan \r\n        di tangani dengan produser standar industri oleh teknisi profesional toyota, dengan\r\n        asisten dari murid-murid terbaik kami.\r\n', 'bg.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indexes for table `booking_user`
--
ALTER TABLE `booking_user`
  ADD PRIMARY KEY (`id_booking`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id_prestasi`);

--
-- Indexes for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `booking_user`
--
ALTER TABLE `booking_user`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id_fasilitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id_prestasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tentang_kami`
--
ALTER TABLE `tentang_kami`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
