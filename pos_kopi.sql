-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Waktu pembuatan: 13 Agu 2026 pada 03.49
-- Versi server: 8.0.44
-- Versi PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `pos_kopi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `icon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '☕',
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `icon`, `category`) VALUES
(1, 'Espresso', 20000, '☕', 'Hot Coffee'),
(2, 'Americano', 25000, '☕', 'Hot Coffee'),
(3, 'Cappuccino', 30000, '☕', 'Hot Coffee'),
(4, 'Caffe Latte', 30000, '☕', 'Hot Coffee'),
(5, 'Mocha', 35000, '☕', 'Hot Coffee'),
(6, 'Caramel Macchiato', 38000, '🥤', 'Iced Coffee'),
(7, 'Vanilla Latte', 35000, '☕', 'Hot Coffee'),
(8, 'V60 Pour Over', 28000, '🫖', 'Hot Coffee');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` datetime NOT NULL,
  `items` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `total` int NOT NULL,
  `cashier_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'System'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `date`, `items`, `total`, `cashier_name`) VALUES
('TRX-62014', '2026-08-13 02:49:18', '1x Espresso, 1x Caramel Macchiato, 1x Vanilla Latte', 102300, 'Ipul (Admin)');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `display_name`) VALUES
(1, 'ipul', '$2y$10$vR9DdIdKJMo3tYwZE/TYueaJAoIsHt.a5FyDoTDL.Ck7pjosaKOZm', 'Ipul (Admin)'),
(2, 'kasir1', '$2y$10$vR9DdIdKJMo3tYwZE/TYueaJAoIsHt.a5FyDoTDL.Ck7pjosaKOZm', 'Kasir Utama');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
