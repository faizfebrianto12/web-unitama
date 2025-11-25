-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2025 at 12:05 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studi_kasus`
--

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id_fasilitas` int NOT NULL,
  `judul` varchar(125) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `urutan` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id_fasilitas`, `judul`, `deskripsi`, `icon`, `urutan`) VALUES
(1, 'Free Wifi', 'Fasilitas wifi kampus merupakan layanan yang disediakan oleh sebagian besar perguruan tinggi untuk memberikan akses internet nirkabel kepada mahasiswa dan staf.', 'bx bx-wifi', 1),
(2, 'Perpustkaan', 'Fasilitas perpustakaan kampus biasanya mencakup berbagai ruang dan layanan untuk mendukung kegiatan belajar mengajar dan penelitian.', 'bx bx-book', 2),
(3, 'Lab', 'Fasilitas laboratorium kampus secara umum mencakup ruang praktik, peralatan, dan perangkat lunak yang mendukung kegiatan pembelajaran, penelitian, dan pengabdian masyarakat', 'bx bx-building', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id_pengaturan` int NOT NULL,
  `appname` varchar(128) NOT NULL,
  `copyright` varchar(128) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `author` varchar(128) NOT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id_pengaturan`, `appname`, `copyright`, `description`, `keyword`, `author`, `logo`) VALUES
(1, 'UNITAMA', 'UNITAMA 2025', 'Unitama adalah kampus teknologi yang belokasi di jl. perintis kemerdekaan ', 'unitama Akba', 'Isni Fardilla', '1748414643.png');

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` int NOT NULL,
  `judul` varchar(125) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `urutan` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `judul`, `deskripsi`, `icon`, `urutan`) VALUES
(1, 'Sistem Informasi', 'Lulusan Menjadi System Analyst', 'bx bx-code-alt', 1),
(2, 'Teknik Informatika', 'Teknik Informatika adalah bidang ilmu yang mempelajari dan menerapkan prinsip-prinsip ilmu komputer serta teknologi informasi untuk merancang dan mengembangkan.', 'bx bxs-quote-alt-left', 2),
(3, 'Bisnis Digital', 'Bisnis digital adalah segala jenis kegiatan usaha yang memanfaatkan teknologi digital, seperti internet dan platform online.', 'bx bx-cart-download', 3),
(4, 'Pendidikan Teknologi Informasi', 'Pendidikan Teknologi Informasi (PTI) adalah bidang studi yang menggabungkan ilmu pendidikan dan teknologi informasi.', 'bx bxs-quote-single-left', 4),
(5, 'Teknologi Informasi', 'Teknologi Informasi (TI) adalah istilah umum yang merujuk pada penggunaan perangkat keras dan perangkat lunak.', 'bx bx-code-curly', 5);

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `id_profil` int NOT NULL,
  `sejarah` text NOT NULL,
  `visimisi` text NOT NULL,
  `struktur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`id_profil`, `sejarah`, `visimisi`, `struktur`) VALUES
(1, '<p style=\"text-align: justify;\">Sejarah berdirinya Universitas Teknologi Akba Makassar (Unitama) tidak bisa terlepas dari sejarah Yayasan Pendidikan Kartini (Yapenka) Makassar. Yayasan yang berdiri pada tanggal 10 Februari 1995 ini, pada awalnya menyelenggarakan kursus keterampilan komputer, bahasa Inggris, akuntansi, menjahit, dan musik. Akan tetapi, berdasarkan pengalaman pengelola, para peserta lebih dominan mengikuti kursus komputer, bahasa Inggris, dan akuntansi. Ketiga keterampilan tersebut yang masih melekat pada nuansa pendidikan Unitama sekarang ini.</p>', '<h2 style=\"text-align: justify;\">Visi</h2>\r\n<p style=\"text-align: justify;\">Menjadi Perguruan Tinggi Berbasis Teknologi Informasi yang Unggul dan Kompetitif di Tingkat Nasional dan Global Tahun 2041</p>\r\n<h2 style=\"text-align: justify;\">Misi</h2>\r\n<ol class=\"wp-block-list\" style=\"text-align: justify;\">\r\n<li>Menyelenggarakan kegiatan Pendidikan akademik yang berstandar Nasional dan Global.</li>\r\n<li>Menyelenggarakan kegiatan penelitian yang bermanfaat dalam pengembangan Ilmu Pengetahuan, Tekhnologi dan Seni (IPTEKS).</li>\r\n<li>Menyelenggarakan kegiatan pengabdian dalam bidang IPTEKS yang bermanfaat bagi masyarakat.</li>\r\n<li>Menanamkan nilai-nilai agama, moral, etika, budaya, dan jiwa entrepreunership.</li>\r\n<li>Menjalin kerjasama pemerintah, dunia usaha dan industri (DUDI) dan stakeholder lainnya secara berkelanjutan.</li>\r\n</ol>\r\n<p style=\"text-align: justify;\">&nbsp;</p>', '1750437685.png');

-- --------------------------------------------------------

--
-- Table structure for table `sambutan`
--

CREATE TABLE `sambutan` (
  `id_sambutan` int NOT NULL,
  `nama` varchar(128) NOT NULL,
  `jabatan` varchar(128) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `sambutan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sambutan`
--

INSERT INTO `sambutan` (`id_sambutan`, `nama`, `jabatan`, `foto`, `sambutan`) VALUES
(1, 'Dr.Asnimar, S.Kom, M.Kom', 'Rektor UNITAMA', '1750434105.jpg', '<p style=\"text-align: justify;\">Salam Sejahtera untuk Anda semua,</p>\r\n<div class=\"WaaZC\">\r\n<div class=\"RJPOee EIJn2\">\r\n<div class=\"rPeykc\" style=\"text-align: justify;\" data-hveid=\"CAcQAQ\" data-ved=\"2ahUKEwik2MyY7_6NAxWC4jgGHcWNBlwQo_EKegQIBxAB\"><span class=\"oXzekf\" data-huuid=\"14105044510029786304\">UNITAMA adalah&nbsp;<mark class=\"QVRyCf\">Universitas Teknologi Akba Makassar</mark>, sebuah perguruan tinggi swasta di Makassar yang fokus pada bidang informatika dan komputer.&nbsp;</span><span class=\"oXzekf\" data-huuid=\"14105044510029786507\">Dulunya, UNITAMA dikenal sebagai STMIK AKBA, namun kemudian berubah status menjadi universitas pada tahun 2022.<span class=\"pjBG2e\" data-cid=\"d0700301-03ed-4494-ab00-e363b0383b41\"><span class=\"UV3uM\">&nbsp;</span></span></span>\r\n<div class=\"NPrrbc\" data-cid=\"d0700301-03ed-4494-ab00-e363b0383b41\" data-uuids=\"14105044510029786304,14105044510029786507\">\r\n<div class=\"BMebGe btku5b fCrZyc LwdV0e FR7ZSc OJeuxf\" tabindex=\"0\" role=\"button\" aria-label=\"View related links\" data-hveid=\"CBAQAQ\" data-ved=\"2ahUKEwik2MyY7_6NAxWC4jgGHcWNBlwQ3fYKegQIEBAB\">\r\n<div class=\"niO4u\">\r\n<div class=\"kHtcsd\">&nbsp;</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n</div>\r\n<div class=\"WaaZC\">\r\n<div class=\"RJPOee EIJn2\" style=\"text-align: justify;\">Lokasi kampus Yapenka beberapa kali mengalami perubahan. Pada awalnya, kampus Yapenka beralamat di Jalan Tinumbu No. 104 Makassar. Pada tanggal 18 Oktober 1995, Yapenka membuka Kampus II di Jalan Abdullah Dg. Sirua No. 214 Makassar. Pada tahun 2006, Kampus I dipindahkan ke Jalan Yos Sudarso No. 162 Makassar, dan Kampus II dipindahkan ke Jalan Abdullah Dg. Sirua No. 216 Makassar.</div>\r\n</div>');

-- --------------------------------------------------------

--
-- Table structure for table `slide`
--

CREATE TABLE `slide` (
  `id_slide` int NOT NULL,
  `judul` varchar(128) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `tombol` varchar(50) NOT NULL,
  `link` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `urutan` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `slide`
--

INSERT INTO `slide` (`id_slide`, `judul`, `deskripsi`, `tombol`, `link`, `image`, `urutan`) VALUES
(1, 'Kampus Teknologi', 'Kampus teknologi adalah kampus yang fokus pada pendidikan dan penelitian di bidang teknologi, khususnya teknik.  ', 'Registrasi Maba', 'https://pmb.unitama.ac.id', '1749775691.jpg', 1),
(2, 'Kampus IT', 'Beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt omnis iste natus error sit voluptatem accusantium.', 'E-Macca', 'https://e-macca.akba.ac.id/', '1749776156.jpg', 3),
(3, 'Kampus Terakreditasi A', 'Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis voluptas assumenda est, omnis dolor repellendus. Temporibus autem quibusdam et aut officiis debitis aut.', 'Siakad', 'https://siakad.akba.ac.id/', '1749776260.jpeg', 2),
(5, 'Kampus Teknologi Makassar', 'sdbjjbbsbjbssxbwcnscmcck', 'Instagram', 'instagram.com', '1749783103.png', 4);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(128) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `role` int NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama`, `role`, `foto`) VALUES
(3, 'isnifrdlla', '$2y$10$tzBBg9eWpbALyVbNYHt4E.vhHQCEx6gLBqaU9Jy7ZD25Jk9BTbCRe', 'Isni Fardilla', 1, '1747962473.webp'),
(8, 'admin', '$2y$10$6qyj/XdPXVeYSwgngRvCuOvXs0kqnrIj2gBOXHF7kb9xrt8swK4v6', 'Isni', 2, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id_pengaturan`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `sambutan`
--
ALTER TABLE `sambutan`
  ADD PRIMARY KEY (`id_sambutan`);

--
-- Indexes for table `slide`
--
ALTER TABLE `slide`
  ADD PRIMARY KEY (`id_slide`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id_fasilitas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id_pengaturan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `profil`
--
ALTER TABLE `profil`
  MODIFY `id_profil` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sambutan`
--
ALTER TABLE `sambutan`
  MODIFY `id_sambutan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slide`
--
ALTER TABLE `slide`
  MODIFY `id_slide` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
