-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 25 Nov 2020 pada 07.12
-- Versi server: 10.4.14-MariaDB
-- Versi PHP: 7.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `disperindag`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id` int(11) NOT NULL,
  `text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id`, `text`, `created_at`, `updated_at`) VALUES
(1, '<p>Dinas Perindustrian dan Perdagangan Kabupaten Lebak memberikan jenis layanan:</p><p><b>Administrasi:</b></p><ol><li>Rekomendasi Surat Ijin Usaha Perdagangan (SIUP)\r\n</li><li>Rekomendasi Surat Ijin Tempat Usaha (SITU)\r\n</li><li>Rekomendasi Tanda Daftar Perusahaan (TDP)\r\n</li><li>Rekomendasi Tanda Daftar Gudang (TDG)\r\n</li><li>Rekomendasi Ijin Usaha Toko Modern (IUTM)\r\n</li><li>Rekomendasi Ijin Usaha Industri (IUI)\r\n</li><li>Rekomendasi Tanda Daftar Industri (TDI)\r\n</li><li>Rekomendasi Angka Pengenal Import (API)\r\n</li><li>Rekomendasi Eksportir Terdaftar Produsen Industri Kehutanan (ETPIK)\r\n</li><li>Rekomendasi Sertifikat Halal PIRT\r\n</li><li>Rekomendasi Sertifikat Produk Organik\r\n</li><li>Rekomendasi Uji Mutu Makanan</li></ol><p><b>Jasa:</b></p><ul><li>Pelayanan Kemetrologian\r\n</li><li>Pelayanan Tera dan Tera Ulang</li><li>Pelayanan Teknologi Label dan Kemasan</li></ul>', '2020-11-15 06:41:54', '2020-11-21 13:38:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `markets`
--

CREATE TABLE `markets` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `slug` text NOT NULL,
  `alamat` text DEFAULT NULL,
  `pengelola` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `markets`
--

INSERT INTO `markets` (`id`, `name`, `slug`, `alamat`, `pengelola`, `created_at`, `updated_at`) VALUES
(1, 'Pasar Rangkasbitung', 'pasar-rangkasbitung', 'Jl. Sunan Kalijaga, Kel. Muara Ciujung Timur, Kec. Rangkasbitung, Kabupaten Lebak, Banten', NULL, '2020-11-22 06:01:18', '2020-11-22 13:52:56'),
(2, 'Pasar Maja', 'pasar-maja', 'Kec. Maja Kab. Lebak', NULL, '2020-11-22 06:01:18', '2020-11-22 13:53:14'),
(3, 'Pasar Muncang', 'pasar-muncang', NULL, NULL, '2020-11-22 06:01:18', '2020-11-22 06:01:18'),
(4, 'Pasar Sampay', 'pasar-sampay', NULL, NULL, '2020-11-22 06:01:18', '2020-11-22 06:01:18'),
(5, 'Pasar Banjarsari', 'pasar-banjarsari', NULL, NULL, '2020-11-22 06:01:18', '2020-11-22 06:01:18'),
(6, 'Pasar Malingping', 'pasar-malingping', NULL, NULL, '2020-11-22 06:01:18', '2020-11-22 06:01:18'),
(7, 'Pasar Bayah', 'pasar-bayah', NULL, NULL, '2020-11-22 06:01:18', '2020-11-22 06:01:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prices`
--

CREATE TABLE `prices` (
  `id` int(11) NOT NULL,
  `market_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `harga` int(20) NOT NULL,
  `harga_sebelumnya` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `prices`
--

INSERT INTO `prices` (`id`, `market_id`, `product_id`, `harga`, `harga_sebelumnya`, `tanggal`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 9000, 10000, '2020-11-25', NULL, '2020-11-22 06:08:05', '2020-11-24 17:57:50'),
(2, 1, 2, 10000, 10000, '2020-11-24', NULL, '2020-11-23 20:58:29', '2020-11-24 18:21:59'),
(3, 1, 3, 11000, 10000, '2020-11-25', NULL, '2020-11-23 20:59:29', '2020-11-23 20:59:29'),
(4, 2, 1, 10000, 10000, '2020-11-25', NULL, '2020-11-24 10:28:19', '2020-11-24 10:28:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` text NOT NULL,
  `slug` text NOT NULL,
  `unit_id` int(11) NOT NULL,
  `picture` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `product_name`, `slug`, `unit_id`, `picture`, `created_at`, `updated_at`) VALUES
(1, 'Beras Kw I', 'beras-kw-i', 3, 'assets/images/products/VFDgWc0psSjVHbZxDuaKPLB9Jda50CqsjvYfkarC.jpeg', '2020-11-23 01:37:36', '2020-11-23 21:00:58'),
(2, 'Beras Kw II', 'beras-kw-ii', 3, 'assets/images/products/9sa3yoOXactxjxf9erqENXRon4RlgL5VEuNSAsFY.jpeg', '2020-11-23 01:26:27', '2020-11-23 21:00:50'),
(3, 'Beras Kw III', 'beras-kw-iii', 3, 'assets/images/products/TuIpruDvTYXKgw6tqj9ljwjG2KDwXt6Ua8hVKlgJ.jpeg', '2020-11-23 01:37:20', '2020-11-23 21:00:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `renja`
--

CREATE TABLE `renja` (
  `id` int(11) NOT NULL,
  `text` text NOT NULL,
  `dokumen` text NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `renja`
--

INSERT INTO `renja` (`id`, `text`, `dokumen`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Rencana Kerja SKPD (Renja-SKPD) adalah dokumen perencanaan SKPD yang memuat kebijakan, program dan kegiatan pembangunan untuk periode satu tahun baik yang dilaksanakan secara langsung oleh pemerintah daerah maupun ditempuh dengan cara mendorong partisipasi masyarakat (Permendagri No. 54 Tahun 2010 Lampiran 6). Dinas Perindustrian dan Perdagangan Kabupaten Lebak berkewajiban menyusun Renja Tahun 2018 sebagai salah satu kesatuan sistem perencanaan pemerintah provinsi dan nasional. Selain berkewajiban menyusun Rencana Kerja juga merupakan bentuk pelaksanaan Undang-Undang Nomor 25 Tahun 2004 tentang Sistem Perencanaan  Pembangunan Nasional.\r\n\r\nRenja-SKPD yang disusun berpedoman pada Renstra Tahun 2014-2019 dan merupakan penjabaran dari RKPD Kabupaten Lebak Tahun...', 'renja-disperindag-tahun-2020.pdf', 'Renja Disperindag Tahun 2020', '2020-11-15 06:39:27', '2020-11-21 13:18:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rensra`
--

CREATE TABLE `rensra` (
  `id` int(11) NOT NULL,
  `text` text NOT NULL,
  `dokumen` text NOT NULL,
  `deskripsi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `rensra`
--

INSERT INTO `rensra` (`id`, `text`, `dokumen`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Sesuai dengan amanat Peraturan Pemerintah Nomor 8 Tahun 2008 tentang Tahapan, Tatacara Penyusunan, Pengendalian dan Evaluasi Pelaksanaan Rencana Pembangunan Daerah dan Peraturan Menteri Dalam Negeri Nomor 54 Tahun 2010 tentang Pelaksanaan Peraturan Pemerintah Nomor 8 Tahun 2008 tentang Tahapan, Tatacara Penyusunan, Pengendalian dan Evaluasi Pelaksanaan Rencana Pembangunan Daerah, bahwa dalam rangka menentukan arah kebijakan pembangunan SKPD, maka setiap SKPD harus menyusun dokumen Rencana Strategis. Renstra SKPD merupakan penjabaran dari Rencana Pembangunan Jangka Menengah Daerah (RPJMD).\r\n\r\nProgram yang akan dilaksanakan Dinas Perindustrian dan Perdagangan Kabupaten Lebak selama...', 'rensra-disperindag-tahun-2020.pdf', 'Rensra Disperindag Tahun 2020', '2020-11-15 06:25:39', '2020-11-21 09:29:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah_singkat`
--

CREATE TABLE `sejarah_singkat` (
  `id` int(11) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `sejarah_singkat`
--

INSERT INTO `sejarah_singkat` (`id`, `body`, `created_at`, `updated_at`) VALUES
(1, '<p>                  Seiring dengan terbitnya Undang-Undang Nomor 23 Tahun 2000 tentang Pembentukan Provinsi Banten, maka Kabupaten Lebak berkewajiban menyusun Satuan Kerja Perangkat Daerah di Kabupaten Lebak.\r\n</p><p>\r\nBerdasarkan hal tersebut, Dinas Perindustrian dan Perdagangan Kabupaten Lebak terbentuk berdasarkan Peraturan Daerah Kabupaten Lebak Nomor 10 Tahun 2007 tentang Pembentukan, Organisasi dan Tata Kerja Dinas Daerah Kabupaten Lebak.\r\n</p><p>\r\nSusunan perangkat Dinas Perindustrian dan Perdagangan Kabupaten Lebak, kemudian mengalami perubahan berdasarkan Undang-Undang Nomor 23 Tahun 2014 tentang Pemerintahan Daerah yang kemudian dijabarkan dalam Peraturan Pemerintah Nomor 18 Tahun 2016 tentang Perangkat Daerah.\r\n</p><p>\r\nPenetapan Dinas Perindustrian dan Perdagangan Kabupaten Lebak yang baru ditetapkan berdasarkan Peraturan Daerah Nomor 8 Tahun 2016 tentang Pembentukan dan Susunan Perangkat Daerah Kabupaten Lebak.\r\n\r\n                  </p>', '2020-11-15 04:50:29', '2020-11-21 13:49:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_organisasi`
--

CREATE TABLE `struktur_organisasi` (
  `id` int(11) NOT NULL,
  `struktur` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `struktur_organisasi`
--

INSERT INTO `struktur_organisasi` (`id`, `struktur`, `created_at`, `updated_at`) VALUES
(1, 'assets/images/struktur/TNtscaHz4hE04z5YPPmkN6CRmcHbMh8TdfLj1msU.jpeg', '2020-11-15 05:23:12', '2020-11-20 22:43:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tupoksi`
--

CREATE TABLE `tupoksi` (
  `id` int(11) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tupoksi`
--

INSERT INTO `tupoksi` (`id`, `body`, `created_at`, `updated_at`) VALUES
(1, '<p class=\"MsoNormal\"><span lang=\"IN\"><br></span></p><p class=\"MsoNormal\"><span lang=\"IN\"><b>Tugas Pokok:</b><o:p></o:p></span></p><p class=\"MsoNormal\"><span lang=\"IN\">Merumuskan, menyelenggarakan, membina, dan\r\nmengevaluasi penyusunan dan pelaksanaan kebijakan daerah pada bidang urusan Perindustrian\r\ndan Perdagangan</span></p><p class=\"MsoNormal\"><span lang=\"IN\"><br></span></p><p class=\"MsoNormal\"><b>Fungsi:</b><br></p><ol><li>Perumusan kebijakan teknis dalam bidang\r\nPerindustrian dan Perdagangan;</li><li><span lang=\"IN\">Penyelenggaraan urusan pemerintahan daerah dan pelayanan umum bidang\r\nPerindustrian dan Perdagangan;</span></li><li><span lang=\"IN\">Pengawasan dan pembinaan tugas bidang Perindustrian dan Perdagangan;</span></li><li><span lang=\"IN\">Pengelolaan administrasi kesekretariatan; dan</span></li><li><span lang=\"IN\">Pelaksanaan tugas lain yang diberikan oleh Bupati sesuai dengan tugas dan\r\nfungsinya.<o:p></o:p></span></li></ol><p class=\"MsoNormal\"><o:p></o:p></p>', '2020-11-15 05:02:41', '2020-11-21 13:54:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `unit_name` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `units`
--

INSERT INTO `units` (`id`, `unit_name`, `created_at`, `updated_at`) VALUES
(1, 'Kilogram', '2020-11-22 21:03:49', '2020-11-22 21:03:49'),
(2, 'Gram', '2020-11-23 11:50:48', '2020-11-23 11:50:48'),
(3, 'Liter', '2020-11-23 11:50:48', '2020-11-23 11:50:48'),
(4, 'Buah', '2020-11-23 12:52:30', '2020-11-23 12:52:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `address`, `photo`, `whatsapp`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Agus Rulli Sofian', 'rulliserver', 'rulli.server@gmail.com', 'Kp. Daleum Pasir RT. 001/002 Ds. Kaduagung Timur Kec. Cibadak Kabupaten Lebak', 'assets/images/pp/photo.jpg', '', NULL, '$2y$10$lquWB1k89Pf8yfo9wtWUwe1X.QdxsdjozYWTX.Axp8P5GII/cm.ZK', '1Y1ZugPTbiAUw4lo1LCE3E4cb5AvYbIu0XWAUZ5p2Fo2qQqFbTiUbRCC9FvT', '2020-11-10 17:08:48', '2020-11-10 17:08:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` int(11) NOT NULL,
  `vismis` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `visi_misi`
--

INSERT INTO `visi_misi` (`id`, `vismis`, `created_at`, `updated_at`) VALUES
(1, '<p></p><div style=\"\"><b>Visi:</b></div><div style=\"\">\"Terwujudnya Daerah Perdagangan dan Industri yang Maju, Mandiri dan Berdaya Saing Berbasis Ekonomi Perdesaan.\"</div><div style=\"\"><br></div><p></p><p style=\"\"><b>Misi:</b></p><ol><li style=\"\">Mengembangkan jenis dan jumlah IKM serta sarana dan prasarana perdagangan yang berkualitas.</li><li style=\"\">Meningkatkan Sarana dan Prasarana Teknologi IKM dan Pengembangan Komoditas Unggulan.</li><li style=\"\">Memperluas promosi dan informasi produk Industri Kecil dan menengah.</li><li style=\"\">Meningkatkan pemeriksaan dan pengujian standar alat ukuran, timbangan, takaran dan perlengkapan lainnya (metrologi).</li><li style=\"\">Meningkatkan koordinasi di bidang pengawasan barang-barang strategis dan barang penting lainnya.</li></ol>', '2020-11-15 04:35:50', '2020-11-21 13:43:30');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `markets`
--
ALTER TABLE `markets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `renja`
--
ALTER TABLE `renja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `rensra`
--
ALTER TABLE `rensra`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sejarah_singkat`
--
ALTER TABLE `sejarah_singkat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tupoksi`
--
ALTER TABLE `tupoksi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `markets`
--
ALTER TABLE `markets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `prices`
--
ALTER TABLE `prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `renja`
--
ALTER TABLE `renja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `rensra`
--
ALTER TABLE `rensra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sejarah_singkat`
--
ALTER TABLE `sejarah_singkat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tupoksi`
--
ALTER TABLE `tupoksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
