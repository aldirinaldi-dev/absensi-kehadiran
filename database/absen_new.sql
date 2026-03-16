-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2026 at 11:23 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `absen_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `absen_masuk`
--

CREATE TABLE `absen_masuk` (
  `id` int(11) NOT NULL,
  `nama` text NOT NULL,
  `nip` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `absen_masuk`
--

INSERT INTO `absen_masuk` (`id`, `nama`, `nip`, `tanggal`, `waktu`) VALUES
(44, 'AHMAD SYAFEI', '19591207 199311 1 001', '2026-03-12', '12:22:07'),
(45, 'MAD SOLEH', '19850904 201411 1 001', '2026-03-12', '12:22:15'),
(47, 'PIPIT RIDWAN', '00000000 000000 0 0002', '2026-03-12', '12:22:33'),
(48, 'ASEP SUPRIYADI', '00000000 000000 0 0003', '2026-03-12', '12:22:43'),
(50, 'YUKI KUSDIAN', '00000000 000000 0 0005', '2026-03-12', '12:23:04'),
(51, 'NAZAR', '00000000 000000 0 0006', '2026-03-12', '12:23:25'),
(52, 'M. YUSUF', '00000000 000000 0 0007', '2026-03-12', '12:23:36'),
(53, 'JAIMIN', '00000000 000000 0 0008', '2026-03-12', '12:23:47'),
(54, 'MUHAMAD ALLWAN', '00000000 000000 0 0009', '2026-03-12', '12:23:58'),
(55, 'HADI PUJI HARTONO', '00000000 000000 0 0010', '2026-03-12', '12:24:07'),
(56, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', '2026-03-13', '02:55:56'),
(57, 'FIRMANSYAH', '19640709 200701 1 005', '2026-03-13', '02:56:04'),
(58, 'WARDI', '19590413 199103 1 008', '2026-03-13', '02:56:13'),
(59, 'AHMAD SYAFEI', '19591207 199311 1 001', '2026-03-13', '05:37:07'),
(60, 'YUKI KUSDIAN', '00000000 000000 0 0005', '2026-03-13', '05:38:57'),
(61, 'ASEP SUPRIYADI', '00000000 000000 0 0003', '2026-03-13', '05:40:13'),
(65, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', '2026-03-13', '21:17:56'),
(68, 'AHMAD SYAFEI', '19591207 199311 1 001', '2026-03-13', '22:13:57'),
(69, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', '2026-03-14', '11:42:44'),
(70, 'M. YUSUF', '00000000 000000 0 0007', '2026-03-14', '12:23:35'),
(71, 'ANDY SETIADY', '00000000 000000 0 0021', '2026-03-14', '12:24:19'),
(73, 'TAJUDIN', '00000000 000000 0 0020', '2026-03-14', '12:38:56'),
(74, 'WARDI', '19590413 199103 1 008', '2026-03-14', '12:39:43'),
(75, 'ABDUL BASIR', '19650410 200801 1 002', '2026-03-14', '12:44:59'),
(76, 'JULYANI', '00000000 000000 0 0013', '2026-03-14', '12:46:26'),
(77, 'HASANUDIN', '00000000 000000 0 0014', '2026-03-14', '12:48:58'),
(78, 'RIKI', '00000000 000000 0 0019', '2026-03-14', '22:37:51'),
(79, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', '2026-03-15', '03:18:36'),
(80, 'FIRMANSYAH', '19640709 200701 1 005', '2026-03-15', '03:18:55'),
(82, 'ABDUL BASIR', '19650410 200801 1 002', '2026-03-15', '03:23:01'),
(83, 'ABDUL BASIR', '19650410 200801 1 002', '2026-03-15', '03:23:16'),
(84, 'AHMAD SYAFEI', '19591207 199311 1 001', '2026-03-15', '03:26:40'),
(85, 'MAD SOLEH', '19850904 201411 1 001', '2026-03-15', '03:27:03'),
(86, 'HENDRIYANA, ST', '00000000 000000 0 0001', '2026-03-15', '03:30:05'),
(87, 'PIPIT RIDWAN', '00000000 000000 0 0002', '2026-03-15', '03:31:03'),
(88, 'ASEP SUPRIYADI', '00000000 000000 0 0003', '2026-03-15', '03:32:27'),
(89, 'ACHMAD AWALLUDIN', '00000000 000000 0 0004', '2026-03-15', '03:35:31'),
(90, 'YUKI KUSDIAN', '00000000 000000 0 0005', '2026-03-15', '03:57:03'),
(92, 'ARIFIN', '00000000 000000 0 0025', '2026-03-15', '21:26:19'),
(101, 'RIZALDI', '00000000 000000 0 0022', '2026-03-15', '21:33:02'),
(107, 'ADRI RUSDIN', '00000000 000000 0 0024', '2026-03-15', '21:39:45'),
(108, 'JAIMIN', '00000000 000000 0 0008', '2026-03-15', '21:40:47'),
(109, 'BADRI', '00000000 000000 0 0016', '2026-03-15', '21:41:18'),
(111, 'M. SYAHRI', '00000000 000000 0 0023', '2026-03-15', '21:53:18'),
(112, 'MAD SOLEH', '19850904 201411 1 001', '2026-03-15', '21:54:14'),
(114, 'HASANUDIN', '00000000 000000 0 0014', '2026-03-15', '22:00:09'),
(118, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', '2026-03-17', '04:28:41'),
(119, 'FIRMANSYAH', '19640709 200701 1 005', '2026-03-17', '04:29:14'),
(120, 'WARDI', '19590413 199103 1 008', '2026-03-17', '04:29:24'),
(121, 'ABDUL BASIR', '19650410 200801 1 002', '2026-03-17', '04:29:34'),
(122, 'AHMAD SYAFEI', '19591207 199311 1 001', '2026-03-17', '04:30:01'),
(123, 'MAD SOLEH', '19850904 201411 1 001', '2026-03-17', '04:30:20'),
(124, 'HENDRIYANA, ST', '00000000 000000 0 0001', '2026-03-17', '04:30:39'),
(125, 'PIPIT RIDWAN', '00000000 000000 0 0002', '2026-03-17', '04:30:54'),
(126, 'ASEP SUPRIYADI', '00000000 000000 0 0003', '2026-03-17', '04:31:17');

-- --------------------------------------------------------

--
-- Table structure for table `absen_pulang`
--

CREATE TABLE `absen_pulang` (
  `id` int(11) NOT NULL,
  `nama` text NOT NULL,
  `nip` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `absen_pulang`
--

INSERT INTO `absen_pulang` (`id`, `nama`, `nip`, `tanggal`, `waktu`) VALUES
(45, 'HENDRIYANA, ST', '00000000 000000 0 0001', '2026-03-15', '22:32:11');

-- --------------------------------------------------------

--
-- Table structure for table `data_pegawai`
--

CREATE TABLE `data_pegawai` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `pangkat` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `foto` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `data_pegawai`
--

INSERT INTO `data_pegawai` (`id`, `nama`, `nip`, `pangkat`, `jabatan`, `foto`) VALUES
(1, 'ANDI SUDIRMAN, S.IP', '19670717 200701 1 008', 'Pengatur Muda (III/a)', 'Koordinator Sub Unit Pelayanan', 'Andi Sudirman.jpg'),
(2, 'FIRMANSYAH', '19640709 200701 1 005', 'Juru (II/c)', 'Juru Sub Unit Pelayanan                                                                             ', 'Firmansyah.jpg'),
(3, 'WARDI', '19590413 199103 1 008', 'Pengatur Muda (II/a)', 'Petugas Operasioanal Bendung Ciliwung-Katulampa', 'no_image.jpg'),
(4, 'ABDUL BASIR', '19650410 200801 1 002', 'Pengatur Muda Tk. I (II/b)', 'Petugas Operasional Bendung Bantarjati ', 'Abdul Basir.jpg'),
(5, 'AHMAD SYAFEI', '19591207 199311 1 001', 'Pengatur Muda Tk. I (II/b)', 'Petugas Operasioanal Bendung Cibalok', 'Ahmad Syafei.jpg'),
(6, 'MAD SOLEH', '19850904 201411 1 001', 'Juru (I/c)', 'Petugas OP Situ Ciminggir', 'Mad Soleh.jpg'),
(7, 'HENDRIYANA, ST', '00000000 000000 0 0001', '-', 'Tenaga Teknis Pengelola Sungai dan Situ', 'Hendriyana.jpg'),
(8, 'PIPIT RIDWAN', '00000000 000000 0 0002', '-', 'Tenaga Teknis Pengelola Sungai dan Situ', 'Pipit Ridwan.jpg'),
(10, 'ASEP SUPRIYADI', '00000000 000000 0 0003', '-', 'Tenaga Teknis Pengelola Sungai dan Situ', 'Asep Supriyadi.jpg'),
(11, 'ACHMAD AWALLUDIN', '00000000 000000 0 0004', '-', 'Pengatur Pintu Air DI. Ciliwung-Katulampa BCk.2-BCk.3', 'Achmad Awalludin.jpg'),
(12, 'YUKI KUSDIAN', '00000000 000000 0 0005', '-', 'Petugas Operasioanl Bendung (POB) Ciliwung-Katulampa', 'Yuki Kusdian.jpg'),
(13, 'NAZAR', '00000000 000000 0 0006', '-', 'Petugas Operasional Bendung (POB) Cibalok', 'Nazar.jpg'),
(14, 'M. YUSUF', '00000000 000000 0 0007', '-', 'Petugas Operasional Bendung (POB) Bantarjati', 'M Yusuf.jpg'),
(16, 'JAIMIN', '00000000 000000 0 0008', '-', 'Petugas Operasional Bendung (POB) Kranji', 'no_image.jpg'),
(17, 'MUHAMAD ALLWAN', '00000000 000000 0 0009', '-', 'Petugas Operasioanl Bendung (POB) Ciliwung-Katulampa', 'M Alwan.jpg'),
(18, 'HADI PUJI HARTONO', '00000000 000000 0 0010', '-', 'Pengatur Pintu Air DI. Ciliwung-Katulampa BCk.5-BCk.7', 'Hadi Puji Hartono.jpg'),
(19, 'AHMAD SUWANDA', '00000000 000000 0 0011', '-', 'Pengatur Pintu Air DI. Cibalok BCbl.7-BCbl.11', 'Ahmad Suwanda.jpg'),
(20, 'MOCHAMAD AANG THOHARUDIN', '00000000 000000 0 0012', '-', 'Pengatur Pintu Air DI. Cibalok BCbl.12.A-BCbl.12', 'Mochamad Aang T..jpg'),
(21, 'JULYANI', '00000000 000000 0 0013', '-', 'Pengatur Pintu Air DI. Cibanon BCbn.6-BCbn.12', 'Julyani.jpg'),
(22, 'HASANUDIN', '00000000 000000 0 0014', '-', 'Pengatur Pintu Air DI. Kranji Bprj.1-Bprj.5', 'Hasanudin.jpg'),
(23, 'MOHAMAD ALI RIDWAN', '00000000 000000 0 0015', '-', 'Petugas OP Situ Panjang (Ss. Parung Banteng)', 'no_image.jpg'),
(24, 'BADRI', '00000000 000000 0 0016', '-', 'Petugas OP Situ Ciranji (Ss. Parung Banteng)', 'Badri.jpg'),
(25, 'DADANG', '00000000 000000 0 0017', '-', 'Petugas OP Situ Gede (Operasional Bendung Cibanon)', 'Dadang.jpg'),
(26, 'SUPRIYADI', '00000000 000000 0 0018', '-', 'Petugas OP Situ Taman (Saluran Induk Bcbl. 12)', 'Supriyadi.jpg'),
(27, 'RIKI', '00000000 000000 0 0019', '-', 'Petugas OP Situ Burung (BCk 0 - BCk. 3)', 'Riki.jpg'),
(28, 'TAJUDIN', '00000000 000000 0 0020', '-', 'Petugas OP Situ Babakan/Dramaga (Operasional Bendung Cibalok)', 'Tajudin.jpg'),
(29, 'ANDY SETIADY', '00000000 000000 0 0021', '-', 'Petugas OP Situ Gedong (BCk. 8 - BCk. 9)', 'Andi Setiady.jpg'),
(30, 'RIZALDI', '00000000 000000 0 0022', '-', 'Penjaga OP Situ Ciriung / Citatah (BCk. 12 - BCk. 13)', 'Rizaldi.jpg'),
(31, 'M. SYAHRI', '00000000 000000 0 0023', '-', 'Petugas OP Situ Cikaret (BCk. 10 - BCk. 11)', 'M Syahri.jpg'),
(32, 'ADRI RUSDIN', '00000000 000000 0 0024', '-', 'Petugas OP Situ Sela (BKJ. 4 - BKJ. 7)', 'Adri Rusdin.jpg'),
(33, 'ARIFIN', '00000000 000000 0 0025', '-', 'Petugas OP Situ Kebantenan (BKJ. 4 - BKJ. 7)', 'no_image.jpg'),
(34, 'YATI SUMIYATI', '00000000 000000 0 0026', '-', 'Penjaga Pos Curah Hujan (PCH) Gunung Mas', 'Yati Sumiyati.jpg'),
(35, 'Ali', '00000000 000000 0 0027', '-', 'Petugas O&P Situ Panjang', 'Ali.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `foto`
--

CREATE TABLE `foto` (
  `id_foto` int(5) NOT NULL,
  `keterangan` varchar(125) NOT NULL DEFAULT '',
  `foto` text NOT NULL,
  `waktu` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Dumping data for table `foto`
--

INSERT INTO `foto` (`id_foto`, `keterangan`, `foto`, `waktu`) VALUES
(30, '', 'IMG-20170911-WA0037.jpg', '2017-10-16 22:11:04'),
(29, '', 'IMG-20170911-WA0026.jpg', '2017-10-16 22:10:58'),
(28, '', 'IMG-20170911-WA0016.jpg', '2017-10-16 22:10:53'),
(27, '', 'IMG-20170911-WA0019.jpg', '2017-10-16 22:10:47');

-- --------------------------------------------------------

--
-- Table structure for table `ketidakhadiran`
--

CREATE TABLE `ketidakhadiran` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nip` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `alasan` enum('Izin','Sakit','Cuti','Dinas Luar') NOT NULL,
  `keterangan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ketidakhadiran`
--

INSERT INTO `ketidakhadiran` (`id`, `nama`, `nip`, `tanggal`, `alasan`, `keterangan`) VALUES
(25, 'MAD SOLEH', '19850904 201411 1 001', '2026-03-15', 'Izin', 'sfasfas'),
(26, 'ACHMAD AWALLUDIN', '00000000 000000 0 0004', '2026-03-15', 'Sakit', 'asfasf'),
(27, 'BADRI', '00000000 000000 0 0016', '2026-03-15', 'Cuti', 'sfafasss');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `user_name` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `user_name`, `password`) VALUES
(1, 'aldi', '5cf15fc7e77e85f5d525727358c0ffc9'),
(16, 'rinaldi', '202cb962ac59075b964b07152d234b70'),
(18, 'admin', '21232f297a57a5a743894a0e4a801fc3'),
(32, 'arsy', '202cb962ac59075b964b07152d234b70');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absen_masuk`
--
ALTER TABLE `absen_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `absen_pulang`
--
ALTER TABLE `absen_pulang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_pegawai`
--
ALTER TABLE `data_pegawai`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foto`
--
ALTER TABLE `foto`
  ADD PRIMARY KEY (`id_foto`);

--
-- Indexes for table `ketidakhadiran`
--
ALTER TABLE `ketidakhadiran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absen_masuk`
--
ALTER TABLE `absen_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `absen_pulang`
--
ALTER TABLE `absen_pulang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `data_pegawai`
--
ALTER TABLE `data_pegawai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `foto`
--
ALTER TABLE `foto`
  MODIFY `id_foto` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `ketidakhadiran`
--
ALTER TABLE `ketidakhadiran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
