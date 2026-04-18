-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 18 Apr 2026 pada 12.09
-- Versi server: 11.4.9-MariaDB-cll-lve
-- Versi PHP: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u6178854_esaran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `saran`
--

CREATE TABLE `saran` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `isi_saran` text DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `saran`
--

INSERT INTO `saran` (`id`, `user_id`, `isi_saran`, `kategori`, `tanggal`) VALUES
(1, 5, 'test', 'Fasilitas Kampus', '2025-12-25 09:16:44'),
(2, 10, 'Tess mantap', 'Lainnya', '2025-12-25 13:51:31'),
(3, 11, 'Mohon kepada pihak yayasan atau pimpinan UGKMB untuk mengecek secara berkala kondisi kelas, supaya tau persis seperti apa kondisinya, kemudian seperti kabel listrik samping kelas E4 yang sudah rendah, dapat mengancam nyawa yang mendekatinya. Terimakasih.', 'Fasilitas Kampus', '2025-12-25 23:47:00'),
(4, 16, 'Ac nya kurang dingin ,halaman kampusnya kurang bersih.jalanya rusak tolong di perbaiki.kursinya udah bnyak yg rusak ', 'Kebersihan & Keamanan', '2026-01-12 08:53:50'),
(5, 18, 'Tolong fasilitasnya seperti lokal meja tidak layak harus di ganti dan fasilitas lainya kenyaman mahaiswa adalah nomor 1 sebgai daya tarik yang akan datang', 'Fasilitas Kampus', '2026-01-14 05:45:17'),
(6, 19, '2', 'Fasilitas Kampus', '2026-02-05 02:03:47'),
(7, 20, 'q', 'Fasilitas Kampus', '2026-02-05 02:04:20'),
(8, 21, '3', 'Kebersihan & Keamanan', '2026-02-05 02:06:37'),
(9, 22, '2', 'Pelayanan Akademik', '2026-02-05 02:07:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('mahasiswa','dosen','tendik','yayasan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'mhs1', '$2y$10$tQ/y..p/dK.i/u.u/u.u..u.u.u.u.u.u.u.u.u.u.u.u.u.u.u', 'Budi Mahasiswa', 'mahasiswa'),
(2, 'dosen1', '$2y$10$tQ/y..p/dK.i/u.u/u.u..u.u.u.u.u.u.u.u.u.u.u.u.u.u.u', 'Dr. Agus', 'dosen'),
(3, 'tendik1', '$2y$10$tQ/y..p/dK.i/u.u/u.u..u.u.u.u.u.u.u.u.u.u.u.u.u.u.u', 'Siti Staff', 'tendik'),
(4, 'yayasan1', '$2y$12$0rzMXm/8J/WbPI8fHANrDuYO6SSy9kNvzpqRSZwP0i8Z87zSAa7tW', 'Bapak Ketua', 'yayasan'),
(5, 'test1234', '$2y$12$AUc66ryGueWdleqDARCqx.xIBA.lNPf2xj9jf5EBofAM2ljV92Tlq', 'test', 'mahasiswa'),
(6, 'test123', '$2y$12$vOD3or5srvy0RniH7Mhh5.pYYVLzNcCaOEQosFdhdsPvUWAWS.c4C', '&lt;?php session_start(); include &#039;db_connect.php&#039;;  // Cek apakah user sudah login if (!i', 'dosen'),
(7, 'test12', '$2y$12$8rVHdDw8aE7TEVhqlQlXj.ZR7FypR0HCTaNJ4TmeJgR0AZEt8EoOu', 'test12', 'tendik'),
(8, 'admin_baru', '123', 'Administrator Utama', 'yayasan'),
(9, 'dekan', '$2y$12$O/gbaju9d9nNdPpJE/k7gOIs.dVqb1MLkw.GjCM43tNGS05AQWPtO', 'Dekan FPST', 'yayasan'),
(10, 'Anggi09', '$2y$12$pkb8y9GineK6FHKTGj/D2ui0sF1zax3Xse9ig.NfN7irVgpCMPX9C', 'Anggi andika pratama', 'dosen'),
(11, 'azwar', '$2y$12$lxz16P/EgRN/4l73T5YeEOX2J8.MVWQFL.a6CKVOMoWtOXM1lYhBG', 'AZWAR ANAS', 'dosen'),
(12, 'Finur', '$2y$12$3g5ZiHqg1RilX/K5LO9E2.yVCefbyvRBA17x4Qvahtec0QIDLAoLO', 'HENDRA FINUR', 'dosen'),
(13, 'aan1', '$2y$12$M/rn9QtZkx4/AqYNWszRO.35PqegxW2WWqSbhIK7e7qw3LTAI4n52', 'aan', 'dosen'),
(14, 'wida75304@gmail.com', '$2y$12$JAd0W34FdDBElkNSO00nbeH6fHYrMPkDBcPe5aKxyuwPvCisZ1fVq', 'Hera Widayanti ', 'dosen'),
(15, 'Win123', '$2y$12$n5AMNBczRgSQKj5v.qa1Ju5aB6BcCL3s/uTwYUffIFcrhdj7uC.Oq', 'Windi', 'mahasiswa'),
(16, 'Rahmi010127', '$2y$12$bG/DXIux.xjLeasKPEMB0ebBBr0Q2TTAkK5CNL28sg1D6cvH.rBJi', 'Rahmi fitri', 'mahasiswa'),
(17, 'riska0107', '$2y$12$kKUHuY1Iii9tVa.nfBb9dul1BUBL1qfIa/3qFNiFRc7uNxkdqVOtK', 'riska cahyani', 'mahasiswa'),
(18, 'Admin', '$2y$12$QCjM.R4KSSVdFtQbRgTfoup1fZM3YW4eXRjv2G97akRkY.4bOGtv2', 'Roikan', 'tendik'),
(19, 'ara12a', '$2y$10$bqREbxuUtoplGMyeeoZmweHSH.KMonFUzjqzFn7gc3hkPEDF5yDFa', 'asddsa', 'dosen'),
(20, 'asddsa', '$2y$10$4zRPt3dx1pLU30jwAri0KOYpiWv.g9R5goiuE1luGsCQ1ESAkoJl2', 'dsad', 'mahasiswa'),
(21, 'asdds', '$2y$10$iPAqav/zv39CENxHza8XWe3XHpcNMdXmsvtBUxGnbzEFyJi4shsD6', 'asdds', 'tendik'),
(22, 'dddd', '$2y$10$ewbioq1j9Cqyq.nIeyQIVeUTNqeJ7TymV.UgTC8gJwUdlTklLydpi', 'dddd', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `saran`
--
ALTER TABLE `saran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `saran`
--
ALTER TABLE `saran`
  ADD CONSTRAINT `saran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
