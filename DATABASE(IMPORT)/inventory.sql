-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Jan 2026 pada 09.22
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
-- Database: `inventory`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_admin`
--

CREATE TABLE `tb_admin` (
  `nomor` int(11) NOT NULL,
  `id_admin` varchar(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_admin`
--

INSERT INTO `tb_admin` (`nomor`, `id_admin`, `username`, `password`, `nama`, `telepon`, `foto`) VALUES
(1, 'BTIOJT138', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', '0812838281', '14012026091728FOTO IJAZAH RIAN.png'),
(2, 'BTIOJT139', 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'user 1', '0812838281', '14012026091756logo_huabao.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_barang`
--

CREATE TABLE `tb_barang` (
  `posisi_库位` varchar(255) NOT NULL,
  `nomor_brg` varchar(100) NOT NULL,
  `nama_brg` varchar(255) NOT NULL,
  `spesifikasi_规格型号` varchar(100) NOT NULL,
  `satuan_单位` varchar(255) NOT NULL,
  `jumlah_stok_库存量` varchar(25) NOT NULL,
  `klasifikasi_归属` varchar(255) NOT NULL,
  `Catatan_备注1` varchar(255) NOT NULL,
  `Catatan_备注2` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_barang`
--

INSERT INTO `tb_barang` (`posisi_库位`, `nomor_brg`, `nama_brg`, `spesifikasi_规格型号`, `satuan_单位`, `jumlah_stok_库存量`, `klasifikasi_归属`, `Catatan_备注1`, `Catatan_备注2`) VALUES
('H2-1-5', '087船ML-ZS-SII-087光缆CJXH-2B6', '光缆 FO hitam (+kabel listrik)', 'CJXH-2B6', '米', '8000', '耗材', '用于海关', '硕石行政领. IT不参与结算'),
('G2-10', '087船ZS-BTI-087皮线光缆CJXH-2B6', '皮线光缆 Kabel FO Drop', 'CJXH-2B6', '米', '0', '耗材', '', '2024.9'),
('G2-10', '087船ZS-BTI-087皮线光缆CJXH-4B6', '皮线光缆 Kabel FO Drop', 'CJXH-4B6', '米', '0', '耗材', '', '2024.9'),
('印刷车间围栏', '3.14.03.0102', '室外光缆 FO Luar', '24芯室外光缆', '米', '0', '耗材', '给征地部从村子路口至老办公室拉线, 剩800米给2万吨码头（潘云峰）', '2025.7'),
('it仓库', '3.14.03.0123', '室外8芯光缆', 'FO luar 8 core', 'RGYXTW-8B1.3', '2053', '耗材', '1卷新的', ''),
('H1-1-8', 'NOBRG-0001', '皮线光缆 Kabel FO Drop', 'GJX-2,2000M/gulung', '米', '2000', '耗材', '', ''),
('印刷车间围栏', 'NOBRG-0002', '光缆', 'Kabel FO Tebal', '米', '3000', '耗材', '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_barang_in`
--

CREATE TABLE `tb_barang_in` (
  `nomor` int(11) NOT NULL,
  `tanggal` varchar(255) NOT NULL,
  `asal_material` varchar(255) NOT NULL,
  `nomor_nota` varchar(100) NOT NULL,
  `departemen_pengambilan` varchar(255) NOT NULL,
  `pengambil` varchar(255) NOT NULL,
  `posisi` varchar(100) NOT NULL,
  `no_barang` varchar(100) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `spesifikasi` varchar(255) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `catatan1` varchar(500) NOT NULL,
  `catatan2` varchar(500) NOT NULL,
  `catatan3` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_barang_in`
--

INSERT INTO `tb_barang_in` (`nomor`, `tanggal`, `asal_material`, `nomor_nota`, `departemen_pengambilan`, `pengambil`, `posisi`, `no_barang`, `nama_barang`, `spesifikasi`, `satuan`, `jumlah_masuk`, `catatan1`, `catatan2`, `catatan3`) VALUES
(13, '15-03-2024', 'BTIIG 印尼', 'JDSCLL00094532', '行政综合部', '蒋彪/徐长坤', 'HB-2-1', '3.18.02.0108', '打印机墨水 Tinta Printer', 'EPSON、009、黑色B', '瓶', 102, 'Catatan A', 'Catatan B', 'Catatan C'),
(14, '15-03-2024', 'BTIIG 印尼', 'JDSCLL00094532', '行政综合部', '蒋彪/徐长坤', 'HB-2-2', '3.18.02.0107', '打印机墨水 Tinta Printer', 'EPSON、009、红色M', '盒', 59, 'Catatan A', 'Catatan B', 'Catatan C');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_barang_out`
--

CREATE TABLE `tb_barang_out` (
  `nomor_out` int(11) NOT NULL,
  `tanggal_out` varchar(25) NOT NULL,
  `dept` varchar(100) NOT NULL,
  `pengambil_out` varchar(150) NOT NULL,
  `posisi_out` varchar(100) NOT NULL,
  `no_barang_out` varchar(100) NOT NULL,
  `nama_barang_out` varchar(255) NOT NULL,
  `spesifikasi_out` varchar(255) NOT NULL,
  `satuan_out` varchar(50) NOT NULL,
  `jenis_material` varchar(100) NOT NULL,
  `jumlah_out` varchar(50) NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `no_project` varchar(255) NOT NULL,
  `project` varchar(255) NOT NULL,
  `catatan1_out` varchar(255) NOT NULL,
  `catatan2_out` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_barang_out`
--

INSERT INTO `tb_barang_out` (`nomor_out`, `tanggal_out`, `dept`, `pengambil_out`, `posisi_out`, `no_barang_out`, `nama_barang_out`, `spesifikasi_out`, `satuan_out`, `jenis_material`, `jumlah_out`, `harga_satuan`, `total_harga`, `no_project`, `project`, `catatan1_out`, `catatan2_out`) VALUES
(1, '2025-11-3', 'GA 行政综合部', '陈魏伟', 'H1-2-4', '087船ML-ZS-SII-087', '无线插排', '公牛、GNKH-413K', '个', 'Material耗材', '-1', 0.00, 0.00, '11110704', 'BTIIG-BTIIG-行政部-A-行政', 'Catatan1', 'Catatan2'),
(2, '2025-11-3', 'GA 行政综合部', '陈魏伟', 'H1-2-4', '087船ML-ZS-SII-087', '无线插排', '公牛、GNKH-413K', '个', 'Material耗材', '-1', 0.00, 0.00, '11110704', 'BTIIG-BTIIG-行政部-A-行政', 'Catatan1', 'Catatan2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_petugas`
--

CREATE TABLE `tb_petugas` (
  `id_petugas` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `telepon` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_petugas`
--

INSERT INTO `tb_petugas` (`id_petugas`, `username`, `password`, `nama`, `telepon`) VALUES
(11, 'Abdul', 'e80a0702d314d055d05af996fe60cff9', 'Kliment Vederov', '0812822929'),
(12, 'petugas1', 'd41d8cd98f00b204e9800998ecf8427e', 'Lyudmilla Pavlichenko', '0812838281'),
(14, 'biksu', 'd41d8cd98f00b204e9800998ecf8427e', 'Leonid Budovkin', '0812822929'),
(15, 'viktor', '4e3c1f58d4ace2057d5e18f4a5a478fb', 'Viktor Reznov', '081282939999'),
(16, 'vlad', 'd701fde59d74f76803087b6632186caf', 'Vladimir Vorosilov', '0812838222'),
(17, 'petugas', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'Petugas', '081280328889');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`nomor`),
  ADD UNIQUE KEY `uk_id_admin` (`id_admin`);

--
-- Indeks untuk tabel `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`nomor_brg`);

--
-- Indeks untuk tabel `tb_barang_in`
--
ALTER TABLE `tb_barang_in`
  ADD PRIMARY KEY (`nomor`);

--
-- Indeks untuk tabel `tb_barang_out`
--
ALTER TABLE `tb_barang_out`
  ADD PRIMARY KEY (`nomor_out`);

--
-- Indeks untuk tabel `tb_petugas`
--
ALTER TABLE `tb_petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `nomor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_barang_in`
--
ALTER TABLE `tb_barang_in`
  MODIFY `nomor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `tb_barang_out`
--
ALTER TABLE `tb_barang_out`
  MODIFY `nomor_out` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_petugas`
--
ALTER TABLE `tb_petugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
