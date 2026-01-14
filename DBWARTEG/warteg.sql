-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Des 2025 pada 18.02
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `warteg`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` int(20) NOT NULL,
  `n_menu` varchar(100) DEFAULT NULL,
  `h_menu` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `categori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `n_menu`, `h_menu`, `image`, `categori`) VALUES
(1, 'es teh manis', '4000', 'menu_1764754775_795.jpg', 'makanan'),
(3, 'ES TEH DORONG', '12000', 'menu_1764754943_862.png', 'snack'),
(4, 'nasi goreng', '20000', 'Group 435.png', 'makanan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(20) NOT NULL,
  `id_user` int(20) DEFAULT NULL,
  `total_harga` varchar(100) DEFAULT NULL,
  `tanggal` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `id_user`, `total_harga`, `tanggal`) VALUES
(3, 1, '16000', '2025-11-30 10:33:08'),
(4, 1, '76000', '2025-12-01 14:18:17'),
(5, 3, '0', '2025-12-03 15:38:58'),
(6, 3, '0', '2025-12-03 15:39:02'),
(7, 3, '0', '2025-12-03 16:01:09'),
(8, 3, '0', '2025-12-03 16:01:10'),
(9, 3, '0', '2025-12-03 16:01:10'),
(10, 3, '0', '2025-12-03 16:01:11'),
(11, 3, '0', '2025-12-03 16:01:11'),
(12, 3, '0', '2025-12-03 16:01:11'),
(13, 3, '0', '2025-12-03 16:02:29'),
(14, 3, '0', '2025-12-03 16:02:40'),
(15, 3, '0', '2025-12-03 16:02:41'),
(16, 3, '0', '2025-12-03 16:02:41'),
(17, 3, '0', '2025-12-03 16:02:41'),
(18, 3, '0', '2025-12-03 16:05:29'),
(24, 2, '4000', '2025-12-05 15:26:01'),
(26, 3, '12000', '2025-12-05 15:39:16'),
(27, 3, '12000', '2025-12-05 15:40:36'),
(28, 3, '12000', '2025-12-05 15:40:48'),
(29, 3, '4000', '2025-12-05 15:49:09'),
(30, 3, '4000', '2025-12-05 15:50:00'),
(31, 3, '4000', '2025-12-05 15:51:35'),
(32, 3, '4000', '2025-12-05 15:54:05'),
(35, 2, '4000', '2025-12-05 17:01:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_item`
--

CREATE TABLE `transaksi_item` (
  `id` int(11) NOT NULL,
  `id_transaksi` int(11) NOT NULL,
  `id_menu` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` bigint(20) NOT NULL,
  `subtotal` bigint(20) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `courier_method` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_item`
--

INSERT INTO `transaksi_item` (`id`, `id_transaksi`, `id_menu`, `jumlah`, `harga_satuan`, `subtotal`, `payment_method`, `courier_method`) VALUES
(23, 3, 1, 4, 4000, 16000, '', ''),
(27, 4, 1, 1, 0, 4000, '', ''),
(28, 4, 4, 3, 0, 60000, '', ''),
(29, 4, 3, 1, 0, 12000, '', ''),
(34, 24, 1, 1, 4000, 4000, 'ovo', 'grab'),
(39, 35, 1, 1, 4000, 4000, 'ovo', 'grab');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(20) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','staff','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `email`, `role`) VALUES
(2, 'HARRAAZZ', '$2y$10$coTeCGlZ2QE5sMJELcX57.qD5v.tWdKBRZaj0E6fdWUY3F4kwzxa2', 'yusufbbb444@gmail.com', 'admin'),
(3, 'farel', '$2y$10$0N5F7E6XF4NubVAws2VF8Oc16z2EqaM09rXJaRq78ZwMQm7W9.Y6i', 'farel@gmail.com', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `transaksi_item`
--
ALTER TABLE `transaksi_item`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `transaksi_item`
--
ALTER TABLE `transaksi_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transaksi_item`
--
ALTER TABLE `transaksi_item`
  ADD CONSTRAINT `transaksi_item_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_item_ibfk_2` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
