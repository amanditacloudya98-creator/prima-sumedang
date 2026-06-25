-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 25, 2026 at 09:03 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_prima`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `password`) VALUES
(1, 'airin', 'airin', '80c9ef0fb86369cd25f90af27ef53a9e'),
(2, 'dyana', 'dya', '1f96a23064db1b9a88dfb950fc00b70c'),
(3, 'cloudya', 'cloudya', '9e40aa115649a2b103bd6bee18f0ed90'),
(4, 'chio', 'chio', '1ec7b500fcf67b8ca8e8291b7fbe7de1'),
(5, 'putri', 'putri', '9a24b6b10942dca2a21ebd0d5575e2f3'),
(6, 'shofiyah', 'shofiyah', '9837176ce5590a3b2a173f4efffb0d95');

-- --------------------------------------------------------

--
-- Table structure for table `chat_log`
--

CREATE TABLE `chat_log` (
  `id` int NOT NULL,
  `pertanyaan` text,
  `jawaban` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instansi`
--

CREATE TABLE `instansi` (
  `id` int NOT NULL,
  `kode` varchar(50) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `singkatan` varchar(100) DEFAULT NULL,
  `alamat` text,
  `telepon` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instansi`
--

INSERT INTO `instansi` (`id`, `kode`, `nama`, `singkatan`, `alamat`, `telepon`, `email`) VALUES
(1, 'dukcapil', 'Dinas Kependudukan dan Pencatatan Sipil', 'DISDUKCAPIL', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000001', 'dukcapil@sumedangkab.go.id'),
(2, 'dinkes', 'Dinas Kesehatan', 'DINKES', 'Jl. Pangeran Kornel, Sumedang', '0261-000002', 'dinkes@sumedangkab.go.id'),
(3, 'dpmptsp', 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'DPMPTSP', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000003', 'dpmptsp@sumedangkab.go.id'),
(4, 'diskominfo', 'Dinas Komunikasi dan Informatika', 'DISKOMINFO', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000004', 'diskominfo@sumedangkab.go.id'),
(5, 'pupr', 'Dinas Pekerjaan Umum dan Penataan Ruang', 'DPUPR', 'Jl. Cut Nyak Dien, Sumedang', '0261-000005', 'pupr@sumedangkab.go.id'),
(6, 'disdik', 'Dinas Pendidikan', 'DISDIK', 'Jl. Mayor Abdurahman, Sumedang', '0261-000006', 'disdik@sumedangkab.go.id'),
(7, 'bkpsdm', 'Badan Kepegawaian dan Pengembangan SDM', 'BKPSDM', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000007', 'bkpsdm@sumedangkab.go.id'),
(8, 'bpbd', 'Badan Penanggulangan Bencana Daerah', 'BPBD', 'Jl. Raya Sumedang-Cirebon, Sumedang', '0261-000008', 'bpbd@sumedangkab.go.id'),
(9, 'bpkad', 'Badan Pengelola Keuangan dan Aset Daerah', 'BPKAD', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000009', 'bpkad@sumedangkab.go.id'),
(10, 'bappeda', 'Badan Perencanaan Pembangunan Daerah', 'BAPPEDA', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000010', 'bappeda@sumedangkab.go.id'),
(11, 'dkpp', 'Dinas Ketahanan Pangan dan Pertanian', 'DKPP', 'Jl. Angkrek Situ, Sumedang', '0261-000011', 'dkpp@sumedangkab.go.id'),
(12, 'dlhk', 'Dinas Lingkungan Hidup dan Kehutanan', 'DLHK', 'Jl. Raya Bandung-Sumedang, Sumedang', '0261-000012', 'dlhk@sumedangkab.go.id'),
(13, 'dpmd', 'Dinas Pemberdayaan Masyarakat dan Desa', 'DPMD', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000013', 'dpmd@sumedangkab.go.id'),
(14, 'dispora', 'Dinas Pemuda dan Olahraga', 'DISPORA', 'Jl. Mayor Abdurahman, Sumedang', '0261-000014', 'dispora@sumedangkab.go.id'),
(15, 'dishub', 'Dinas Perhubungan', 'DISHUB', 'Jl. Raya Tanjungsari, Sumedang', '0261-000015', 'dishub@sumedangkab.go.id'),
(16, 'dspppa', 'Dinas Sosial dan Pemberdayaan Perempuan dan Perlindungan Anak', 'DSPPPA', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000016', 'dspppa@sumedangkab.go.id'),
(17, 'disnaker', 'Dinas Tenaga Kerja dan Transmigrasi', 'DISNAKERTRANS', 'Jl. Raya Sumedang-Bandung, Sumedang', '0261-000017', 'disnaker@sumedangkab.go.id'),
(18, 'samsat', 'Samsat Kabupaten Sumedang', 'SAMSAT', 'Jl. Prabu Gajah Agung, Sumedang', '0261-000018', 'samsat@sumedangkab.go.id'),
(19, 'inspektorat', 'Inspektorat Daerah', 'INSPEKTORAT', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000019', 'inspektorat@sumedangkab.go.id'),
(20, 'satpolpp', 'Satuan Polisi Pamong Praja', 'SATPOL PP', 'Jl. Prabu Geusan Ulun, Sumedang', '0261-000020', 'satpolpp@sumedangkab.go.id'),
(21, 'setda', 'Sekretariat Daerah Kabupaten Sumedang', 'SETDA', 'Jl. Prabu Geusan Ulun No.9 Sumedang', '0261-000021', 'setda@sumedangkab.go.id'),
(22, 'dprd', 'Dewan Perwakilan Rakyat Daerah Kabupaten Sumedang', 'DPRD', 'Jl. Pangeran Kornel No.7 Sumedang', '0261-000022', 'dprd@sumedangkab.go.id');

-- --------------------------------------------------------

--
-- Table structure for table `kotak_saran`
--

CREATE TABLE `kotak_saran` (
  `id` int NOT NULL,
  `usia` int NOT NULL,
  `email` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `instansi` varchar(150) NOT NULL,
  `layanan` varchar(100) NOT NULL,
  `saran` text NOT NULL,
  `rating` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kotak_saran`
--

INSERT INTO `kotak_saran` (`id`, `usia`, `email`, `instansi`, `layanan`, `saran`, `rating`) VALUES
(17, 17, 'airinnurpauziah601@gmail.com', 'dukcapil', 'Pembuatan KTP', 'Pelayanan baik dan ramah namun untuk antrian cukup lama', 4),
(18, 35, 'linaapriliaaa19@gmail.com', 'lingkunganhidup', 'Penebangan Pohon', 'Pada saat pengajuan untuk penebangan pohon, pelayanannya cukup ramah namun estimasi waktu pengajuan dengan pelaksanaan penebangan memakan waktu beberapa hari semoga bisa lebih dipercepat lagi.', 3),
(19, 49, 'febyindah214@gmail.com', 'satpolpp', 'Ketertiban Umum', 'Saya sebagai pejalan kaki senang karena setelah melaporkan mengenai pedagang di trotoar, pihak satpol pp langsung turun ke lapangan untuk penertiban ', 5);

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int NOT NULL,
  `instansi_id` int DEFAULT NULL,
  `nama_layanan` varchar(255) DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `instansi_id`, `nama_layanan`, `deskripsi`) VALUES
(1, 1, 'Pelayanan KTP Elektronik', 'Pembuatan dan penerbitan KTP Elektronik'),
(2, 1, 'Pelayanan Kartu Keluarga', 'Pembuatan dan perubahan Kartu Keluarga'),
(3, 1, 'Penerbitan Akta Kelahiran', 'Penerbitan dokumen akta kelahiran'),
(4, 1, 'Penerbitan Akta Kematian', 'Penerbitan dokumen akta kematian'),
(5, 2, 'Pelayanan kesehatan masyarakat', 'Pelayanan kesehatan bagi masyarakat'),
(6, 2, 'Pembinaan puskesmas', 'Pembinaan fasilitas kesehatan'),
(7, 2, 'Pengendalian penyakit', 'Pengendalian dan pencegahan penyakit'),
(8, 2, 'Promosi kesehatan', 'Kegiatan promosi kesehatan masyarakat'),
(9, 3, 'Pelayanan perizinan usaha', 'Pelayanan perizinan usaha masyarakat'),
(10, 3, 'Promosi investasi', 'Promosi investasi daerah'),
(11, 3, 'Pendampingan investor', 'Pendampingan calon investor'),
(12, 3, 'Pelayanan OSS', 'Pelayanan sistem OSS'),
(13, 4, 'Pengelolaan website pemerintah', 'Pengelolaan website pemerintah daerah'),
(14, 4, 'Pengelolaan data statistik', 'Pengelolaan data statistik daerah'),
(15, 4, 'Keamanan informasi', 'Pelayanan keamanan informasi'),
(16, 4, 'Layanan informasi publik', 'Pelayanan informasi publik'),
(17, 5, 'Pembangunan jalan', 'Pembangunan infrastruktur jalan'),
(18, 5, 'Pengelolaan irigasi', 'Pengelolaan jaringan irigasi'),
(19, 5, 'Penataan ruang', 'Pelayanan penataan ruang'),
(20, 5, 'Pemeliharaan infrastruktur', 'Pemeliharaan fasilitas umum'),
(21, 6, 'Pembinaan sekolah', 'Pembinaan satuan pendidikan'),
(22, 6, 'Peningkatan mutu pendidikan', 'Program peningkatan mutu pendidikan'),
(23, 6, 'Pengembangan tenaga pendidik', 'Pengembangan kompetensi guru'),
(24, 6, 'Penyelenggaraan pendidikan dasar', 'Pelayanan pendidikan dasar'),
(25, 7, 'Manajemen ASN', 'Pengelolaan aparatur sipil negara'),
(26, 7, 'Pengembangan kompetensi', 'Pelatihan dan pengembangan pegawai'),
(27, 7, 'Mutasi pegawai', 'Pelayanan mutasi ASN'),
(28, 7, 'Penilaian kinerja ASN', 'Evaluasi kinerja aparatur'),
(29, 8, 'Mitigasi bencana', 'Pencegahan risiko bencana'),
(30, 8, 'Kesiapsiagaan', 'Kegiatan kesiapsiagaan bencana'),
(31, 8, 'Tanggap darurat', 'Penanganan darurat bencana'),
(32, 8, 'Rehabilitasi pasca bencana', 'Pemulihan pasca bencana'),
(33, 9, 'Penyusunan anggaran', 'Penyusunan anggaran daerah'),
(34, 9, 'Pengelolaan aset daerah', 'Pengelolaan aset milik daerah'),
(35, 9, 'Pelaporan keuangan', 'Pelaporan keuangan daerah'),
(36, 9, 'Pengawasan anggaran', 'Monitoring anggaran daerah'),
(37, 10, 'Penyusunan RPJMD', 'Penyusunan RPJMD daerah'),
(38, 10, 'Perencanaan pembangunan', 'Perencanaan pembangunan daerah'),
(39, 10, 'Evaluasi program', 'Evaluasi program pembangunan'),
(40, 10, 'Pengendalian pembangunan', 'Pengendalian pelaksanaan pembangunan'),
(41, 11, 'Pengembangan pertanian', 'Program pengembangan pertanian'),
(42, 11, 'Ketahanan pangan', 'Program ketahanan pangan'),
(43, 11, 'Pembinaan petani', 'Pembinaan kelompok tani'),
(44, 11, 'Pengawasan pangan', 'Pengawasan produk pangan'),
(45, 12, 'Pengelolaan lingkungan', 'Pengelolaan lingkungan hidup'),
(46, 12, 'Pengawasan limbah', 'Pengawasan pengelolaan limbah'),
(47, 12, 'Konservasi hutan', 'Konservasi kawasan hutan'),
(48, 12, 'Pengendalian pencemaran', 'Pengendalian pencemaran lingkungan'),
(49, 13, 'Pembinaan desa', 'Pembinaan pemerintahan desa'),
(50, 13, 'Pengelolaan dana desa', 'Pendampingan dana desa'),
(51, 13, 'Pemberdayaan masyarakat', 'Pemberdayaan masyarakat desa'),
(52, 13, 'Penguatan kelembagaan desa', 'Penguatan kelembagaan desa'),
(53, 14, 'Pembinaan olahraga', 'Pembinaan cabang olahraga'),
(54, 14, 'Pengembangan kepemudaan', 'Pengembangan pemuda'),
(55, 14, 'Fasilitasi event olahraga', 'Fasilitasi kegiatan olahraga'),
(56, 14, 'Pembinaan atlet', 'Pembinaan atlet daerah'),
(57, 15, 'Manajemen lalu lintas', 'Pengaturan lalu lintas'),
(58, 15, 'Pengujian kendaraan', 'Pelayanan uji kendaraan'),
(59, 15, 'Terminal dan parkir', 'Pengelolaan terminal dan parkir'),
(60, 15, 'Keselamatan transportasi', 'Peningkatan keselamatan transportasi'),
(61, 16, 'Pelayanan sosial', 'Pelayanan kesejahteraan sosial'),
(62, 16, 'Perlindungan perempuan', 'Pelayanan perlindungan perempuan'),
(63, 16, 'Perlindungan anak', 'Pelayanan perlindungan anak'),
(64, 16, 'Penanggulangan kemiskinan', 'Program penanggulangan kemiskinan'),
(65, 17, 'Pelatihan kerja', 'Program pelatihan kerja'),
(66, 17, 'Penempatan tenaga kerja', 'Penyaluran tenaga kerja'),
(67, 17, 'Hubungan industrial', 'Pembinaan hubungan industrial'),
(68, 17, 'Transmigrasi', 'Pelayanan transmigrasi'),
(69, 18, 'Pajak kendaraan', 'Pelayanan pajak kendaraan'),
(70, 18, 'STNK', 'Pelayanan administrasi STNK'),
(71, 18, 'BBNKB', 'Pelayanan balik nama kendaraan'),
(72, 18, 'Administrasi kendaraan', 'Administrasi kendaraan bermotor'),
(73, 19, 'Audit internal', 'Pelaksanaan audit internal'),
(74, 19, 'Monitoring program', 'Monitoring program pemerintah'),
(75, 19, 'Evaluasi kinerja', 'Evaluasi kinerja perangkat daerah'),
(76, 19, 'Pengawasan daerah', 'Pengawasan penyelenggaraan daerah'),
(77, 20, 'Penegakan Perda', 'Penegakan peraturan daerah'),
(78, 20, 'Ketertiban umum', 'Pemeliharaan ketertiban umum'),
(79, 20, 'Pengamanan kegiatan', 'Pengamanan kegiatan pemerintah'),
(80, 20, 'Pembinaan masyarakat', 'Pembinaan ketertiban masyarakat'),
(81, 21, 'Koordinasi perangkat daerah', 'Koordinasi perangkat daerah'),
(82, 21, 'Administrasi pemerintahan', 'Pelayanan administrasi pemerintahan'),
(83, 21, 'Penyusunan kebijakan', 'Penyusunan kebijakan daerah'),
(84, 21, 'Pelayanan sekretariat', 'Pelayanan kesekretariatan'),
(85, 22, 'Legislasi', 'Penyusunan produk hukum daerah'),
(86, 22, 'Penganggaran', 'Pembahasan anggaran daerah'),
(87, 22, 'Pengawasan', 'Pengawasan penyelenggaraan pemerintahan'),
(88, 22, 'Penyaluran aspirasi masyarakat', 'Penampungan aspirasi masyarakat');

-- --------------------------------------------------------

--
-- Table structure for table `persyaratan`
--

CREATE TABLE `persyaratan` (
  `id` int NOT NULL,
  `layanan_id` int DEFAULT NULL,
  `nama_persyaratan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `persyaratan`
--

INSERT INTO `persyaratan` (`id`, `layanan_id`, `nama_persyaratan`) VALUES
(1, 1, 'Fotokopi Kartu Keluarga'),
(2, 1, 'Usia minimal 17 tahun'),
(3, 1, 'Mengisi formulir permohonan'),
(4, 2, 'Fotokopi KTP Kepala Keluarga'),
(5, 2, 'Fotokopi Buku Nikah'),
(6, 2, 'Mengisi formulir permohonan'),
(7, 3, 'Surat Keterangan Kelahiran'),
(8, 3, 'Fotokopi KK'),
(9, 3, 'Fotokopi KTP Orang Tua'),
(10, 4, 'Surat Keterangan Kematian'),
(11, 4, 'Fotokopi KK'),
(12, 4, 'Fotokopi KTP Pelapor'),
(13, 5, 'KTP atau Identitas Diri'),
(14, 5, 'Kartu BPJS (jika ada)'),
(15, 5, 'Mengambil nomor antrean'),
(16, 6, 'Surat permohonan'),
(17, 6, 'Data fasilitas kesehatan'),
(18, 6, 'Dokumen pendukung'),
(19, 7, 'Laporan kasus'),
(20, 7, 'Identitas pelapor'),
(21, 7, 'Dokumen kesehatan terkait'),
(22, 8, 'Surat permohonan kegiatan'),
(23, 8, 'Proposal kegiatan'),
(24, 8, 'Data peserta'),
(25, 9, 'KTP Pemohon'),
(26, 9, 'NPWP'),
(27, 9, 'Dokumen usaha'),
(28, 10, 'Proposal investasi'),
(29, 10, 'Profil perusahaan'),
(30, 10, 'Data usaha'),
(31, 11, 'Surat permohonan'),
(32, 11, 'Data perusahaan'),
(33, 11, 'Dokumen investasi'),
(34, 12, 'NIK'),
(35, 12, 'Email aktif'),
(36, 12, 'Nomor HP aktif'),
(37, 13, 'Surat permohonan'),
(38, 13, 'Data konten'),
(39, 13, 'Dokumen pendukung'),
(40, 14, 'Data statistik'),
(41, 14, 'Surat pengantar'),
(42, 14, 'Dokumen pendukung'),
(43, 15, 'Surat permohonan'),
(44, 15, 'Laporan keamanan'),
(45, 15, 'Dokumen sistem'),
(46, 16, 'KTP Pemohon'),
(47, 16, 'Formulir permohonan informasi'),
(48, 16, 'Alamat email'),
(49, 17, 'Usulan pembangunan'),
(50, 17, 'Dokumen lokasi'),
(51, 17, 'Persetujuan terkait'),
(52, 18, 'Surat permohonan'),
(53, 18, 'Data lokasi'),
(54, 18, 'Dokumen teknis'),
(55, 19, 'Site plan'),
(56, 19, 'Dokumen kepemilikan lahan'),
(57, 19, 'KTP Pemohon'),
(58, 20, 'Laporan kerusakan'),
(59, 20, 'Foto lokasi'),
(60, 20, 'Data pendukung'),
(61, 21, 'Surat permohonan'),
(62, 21, 'Data sekolah'),
(63, 21, 'Dokumen pendukung'),
(64, 22, 'Proposal program'),
(65, 22, 'Data sekolah'),
(66, 22, 'Laporan kegiatan'),
(67, 23, 'Data guru'),
(68, 23, 'Surat tugas'),
(69, 23, 'Dokumen pendukung'),
(70, 24, 'Dokumen sekolah'),
(71, 24, 'Data peserta didik'),
(72, 24, 'Surat pengajuan'),
(73, 25, 'SK Pegawai'),
(74, 25, 'KTP'),
(75, 25, 'Data kepegawaian'),
(76, 26, 'Surat tugas'),
(77, 26, 'Data pegawai'),
(78, 26, 'Dokumen pelatihan'),
(79, 27, 'Surat usulan'),
(80, 27, 'SK terakhir'),
(81, 27, 'Data kepegawaian'),
(82, 28, 'SKP'),
(83, 28, 'Laporan kinerja'),
(84, 28, 'Data pendukung'),
(85, 29, 'Surat permohonan'),
(86, 29, 'Data wilayah'),
(87, 29, 'Dokumen pendukung'),
(88, 30, 'Proposal kegiatan'),
(89, 30, 'Data peserta'),
(90, 30, 'Surat pengantar'),
(91, 31, 'Laporan kejadian'),
(92, 31, 'Dokumentasi'),
(93, 31, 'Data lokasi'),
(94, 32, 'Laporan kerusakan'),
(95, 32, 'Foto lokasi'),
(96, 32, 'Dokumen pendukung'),
(97, 33, 'Rencana anggaran'),
(98, 33, 'Dokumen kegiatan'),
(99, 33, 'Data pendukung'),
(100, 34, 'Data aset'),
(101, 34, 'Dokumen kepemilikan'),
(102, 34, 'Berita acara'),
(103, 35, 'Laporan keuangan'),
(104, 35, 'Bukti transaksi'),
(105, 35, 'Dokumen pendukung'),
(106, 36, 'Dokumen anggaran'),
(107, 36, 'Laporan realisasi'),
(108, 36, 'Data pendukung'),
(109, 37, 'Dokumen perencanaan'),
(110, 37, 'Data pembangunan'),
(111, 37, 'Usulan program'),
(112, 38, 'Usulan kegiatan'),
(113, 38, 'Data pendukung'),
(114, 38, 'Dokumen perencanaan'),
(115, 39, 'Laporan kegiatan'),
(116, 39, 'Data capaian'),
(117, 39, 'Dokumen evaluasi'),
(118, 40, 'Laporan progres'),
(119, 40, 'Dokumen proyek'),
(120, 40, 'Data pendukung'),
(121, 41, 'KTP Petani'),
(122, 41, 'Data lahan'),
(123, 41, 'Surat permohonan'),
(124, 42, 'Data kelompok tani'),
(125, 42, 'Proposal kegiatan'),
(126, 42, 'Dokumen pendukung'),
(127, 43, 'Data petani'),
(128, 43, 'Surat permohonan'),
(129, 43, 'Dokumen pendukung'),
(130, 44, 'Data usaha'),
(131, 44, 'Izin usaha'),
(132, 44, 'Dokumen produk'),
(133, 45, 'Surat permohonan'),
(134, 45, 'Dokumen lingkungan'),
(135, 45, 'Data lokasi'),
(136, 46, 'Data perusahaan'),
(137, 46, 'Dokumen limbah'),
(138, 46, 'Laporan kegiatan'),
(139, 47, 'Surat permohonan'),
(140, 47, 'Data kawasan'),
(141, 47, 'Dokumen pendukung'),
(142, 48, 'Laporan pencemaran'),
(143, 48, 'Foto lokasi'),
(144, 48, 'Data pendukung'),
(145, 49, 'Surat permohonan'),
(146, 49, 'Data desa'),
(147, 49, 'Dokumen pendukung'),
(148, 50, 'APBDes'),
(149, 50, 'Laporan realisasi'),
(150, 50, 'Dokumen pendukung'),
(151, 51, 'Proposal kegiatan'),
(152, 51, 'Data peserta'),
(153, 51, 'Surat pengantar'),
(154, 52, 'Data lembaga'),
(155, 52, 'Surat permohonan'),
(156, 52, 'Dokumen pendukung'),
(157, 53, 'Data atlet'),
(158, 53, 'Surat permohonan'),
(159, 53, 'Dokumen pendukung'),
(160, 54, 'Proposal kegiatan'),
(161, 54, 'Data peserta'),
(162, 54, 'Surat pengantar'),
(163, 55, 'Proposal kegiatan'),
(164, 55, 'Jadwal kegiatan'),
(165, 55, 'Data peserta'),
(166, 56, 'Data atlet'),
(167, 56, 'Surat rekomendasi'),
(168, 56, 'Dokumen pendukung'),
(169, 57, 'Surat permohonan'),
(170, 57, 'Data lokasi'),
(171, 57, 'Dokumen pendukung'),
(172, 58, 'STNK'),
(173, 58, 'KTP Pemilik'),
(174, 58, 'Kendaraan yang diuji'),
(175, 59, 'Surat permohonan'),
(176, 59, 'Data lokasi'),
(177, 59, 'Dokumen pendukung'),
(178, 60, 'Surat permohonan'),
(179, 60, 'Data kendaraan'),
(180, 60, 'Dokumen pendukung'),
(181, 61, 'KTP'),
(182, 61, 'Kartu Keluarga'),
(183, 61, 'Surat Keterangan'),
(184, 62, 'KTP'),
(185, 62, 'Laporan kejadian'),
(186, 62, 'Dokumen pendukung'),
(187, 63, 'Kartu Keluarga'),
(188, 63, 'Laporan kejadian'),
(189, 63, 'Dokumen pendukung'),
(190, 64, 'KTP'),
(191, 64, 'Kartu Keluarga'),
(192, 64, 'Surat Keterangan Tidak Mampu'),
(193, 65, 'KTP'),
(194, 65, 'Ijazah terakhir'),
(195, 65, 'Pas foto'),
(196, 66, 'KTP'),
(197, 66, 'CV'),
(198, 66, 'Ijazah'),
(199, 67, 'Surat permohonan'),
(200, 67, 'Data perusahaan'),
(201, 67, 'Dokumen pendukung'),
(202, 68, 'KTP'),
(203, 68, 'Kartu Keluarga'),
(204, 68, 'Surat permohonan'),
(205, 69, 'STNK'),
(206, 69, 'KTP Pemilik'),
(207, 69, 'BPKB'),
(208, 70, 'KTP Pemilik'),
(209, 70, 'BPKB'),
(210, 70, 'Kendaraan terkait'),
(211, 71, 'KTP'),
(212, 71, 'BPKB'),
(213, 71, 'Kwitansi jual beli'),
(214, 72, 'STNK'),
(215, 72, 'KTP'),
(216, 72, 'Dokumen kendaraan'),
(217, 73, 'Dokumen kegiatan'),
(218, 73, 'Laporan keuangan'),
(219, 73, 'Data pendukung'),
(220, 74, 'Laporan kegiatan'),
(221, 74, 'Dokumen program'),
(222, 74, 'Data pendukung'),
(223, 75, 'Laporan kinerja'),
(224, 75, 'Dokumen pendukung'),
(225, 75, 'Data evaluasi'),
(226, 76, 'Dokumen kegiatan'),
(227, 76, 'Laporan pelaksanaan'),
(228, 76, 'Data pendukung'),
(229, 77, 'Laporan pelanggaran'),
(230, 77, 'Bukti pendukung'),
(231, 77, 'Identitas pelapor'),
(232, 78, 'Laporan masyarakat'),
(233, 78, 'Dokumentasi'),
(234, 78, 'Data lokasi'),
(235, 79, 'Surat permohonan'),
(236, 79, 'Jadwal kegiatan'),
(237, 79, 'Data peserta'),
(238, 80, 'Proposal kegiatan'),
(239, 80, 'Data peserta'),
(240, 80, 'Dokumen pendukung'),
(241, 81, 'Surat permohonan'),
(242, 81, 'Dokumen terkait'),
(243, 81, 'Data pendukung'),
(244, 82, 'Surat permohonan'),
(245, 82, 'Dokumen administrasi'),
(246, 82, 'Data pendukung'),
(247, 83, 'Naskah akademik'),
(248, 83, 'Dokumen pendukung'),
(249, 83, 'Data terkait'),
(250, 84, 'Surat permohonan'),
(251, 84, 'Dokumen pendukung'),
(252, 84, 'Identitas pemohon'),
(253, 85, 'Naskah usulan'),
(254, 85, 'Data pendukung'),
(255, 85, 'Dokumen terkait'),
(256, 86, 'Dokumen anggaran'),
(257, 86, 'Rencana kegiatan'),
(258, 86, 'Data pendukung'),
(259, 87, 'Laporan kegiatan'),
(260, 87, 'Dokumen pendukung'),
(261, 87, 'Data terkait'),
(262, 88, 'KTP'),
(263, 88, 'Surat aspirasi'),
(264, 88, 'Data pendukung');

-- --------------------------------------------------------

--
-- Table structure for table `website_reviews`
--

CREATE TABLE `website_reviews` (
  `id` int NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `komentar` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `website_reviews`
--

INSERT INTO `website_reviews` (`id`, `email`, `komentar`, `created_at`) VALUES
(11, 'airinnurpauziah601@gmail.com', 'tolong di bagian layanan instansi tambahkan fitur pendaftaran yaa hehee agar memudahkan kita sebagai pengguna', '2026-06-25 07:11:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `chat_log`
--
ALTER TABLE `chat_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instansi`
--
ALTER TABLE `instansi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `kotak_saran`
--
ALTER TABLE `kotak_saran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `persyaratan`
--
ALTER TABLE `persyaratan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_reviews`
--
ALTER TABLE `website_reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `chat_log`
--
ALTER TABLE `chat_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instansi`
--
ALTER TABLE `instansi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `kotak_saran`
--
ALTER TABLE `kotak_saran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `persyaratan`
--
ALTER TABLE `persyaratan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;

--
-- AUTO_INCREMENT for table `website_reviews`
--
ALTER TABLE `website_reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
