CREATE DATABASE IF NOT EXISTS `masjiddb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `masjiddb`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `user` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('admin','ketua_takmir','bendahara','pengurus','jamaah') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- password awal sama dengan username (di-md5 seperti contoh dosen)
INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(2, 'ketua1', 'bcc92532c419f8edaa7d78de0a77126d', 'ketua_takmir'),
(3, 'bendahara1', '6055f5e3a07e8afbe2c365a4a89a4cc2', 'bendahara'),
(4, 'pengurus1', '4e2e2e26fd3bdd141a789ef2ead43320', 'pengurus'),
(5, 'jamaah1', '9a830f24d922abc8efce3dd4ace007d9', 'jamaah');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengurus`
--

CREATE TABLE `pengurus` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jabatan` varchar(30) NOT NULL,
  `telepon` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengurus` (`id`, `nama`, `jabatan`, `telepon`) VALUES
(1, 'Contoh Ketua Takmir', 'Ketua Takmir', '081200000001'),
(2, 'Contoh Bendahara', 'Bendahara', '081200000002');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jamaah`
--

CREATE TABLE `jamaah` (
  `id` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `telepon` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jamaah` (`id`, `nama`, `alamat`, `telepon`) VALUES
(1, 'Contoh Jamaah', 'Jl. Contoh No. 1', '081200000003');

-- --------------------------------------------------------

--
-- Struktur dari tabel `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `keuangan` (`id`, `tanggal`, `jenis`, `keterangan`, `jumlah`) VALUES
(1, '2026-12-04', 'pemasukan', 'Infak Jumat', 500000),
(2, '2026-12-05', 'pengeluaran', 'Pembayaran listrik', 250000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int NOT NULL,
  `judul` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `tempat` varchar(50) NOT NULL,
  `keterangan` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `kegiatan` (`id`, `judul`, `tanggal`, `tempat`, `keterangan`) VALUES
(1, 'Kajian Rutin', '2026-12-12', 'Ruang Utama Masjid', 'Kajian rutin ba''da Maghrib');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman` (sama persis dengan milik dosen)
--

CREATE TABLE `pengumuman` (
  `id` int NOT NULL,
  `judul` varchar(50) NOT NULL,
  `isipengumuman` varchar(255) NOT NULL,
  `waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengumuman` (`id`, `judul`, `isipengumuman`, `waktu`) VALUES
(1, 'Pengumuman Contoh', 'Kerja bakti membersihkan masjid hari Minggu pukul 07.00.', '2026-12-07 08:00:00');

-- --------------------------------------------------------

--
-- Indeks dan AUTO_INCREMENT
--

ALTER TABLE `users` ADD PRIMARY KEY (`id`);
ALTER TABLE `pengurus` ADD PRIMARY KEY (`id`);
ALTER TABLE `jamaah` ADD PRIMARY KEY (`id`);
ALTER TABLE `keuangan` ADD PRIMARY KEY (`id`);
ALTER TABLE `kegiatan` ADD PRIMARY KEY (`id`);
ALTER TABLE `pengumuman` ADD PRIMARY KEY (`id`);

ALTER TABLE `users` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
ALTER TABLE `pengurus` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `jamaah` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `keuangan` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `kegiatan` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `pengumuman` MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
