-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2026 at 04:49 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sahabat_ttd`
--

-- --------------------------------------------------------

--
-- Table structure for table `bukti_video`
--

CREATE TABLE `bukti_video` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `konsumsi_ttd_id` bigint(20) UNSIGNED NOT NULL,
  `link_drive` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `nama_file_asli` varchar(255) DEFAULT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `ukuran_file` bigint(20) UNSIGNED DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `status_verifikasi` enum('menunggu_verifikasi','terverifikasi','perlu_unggahan_ulang') NOT NULL DEFAULT 'menunggu_verifikasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `edukasi`
--

CREATE TABLE `edukasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) NOT NULL DEFAULT 'umum',
  `ringkasan` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `edukasi`
--

INSERT INTO `edukasi` (`id`, `judul`, `slug`, `kategori`, `ringkasan`, `icon`, `urutan`, `isi`, `gambar`, `is_published`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Mengenal Anemia & Fungsi Hemoglobin', 'mengenal-anemia-dan-fungsi-hemoglobin', 'pengenalan', 'Pahami apa itu anemia, peran vital hemoglobin dalam membawa oksigen ke seluruh tubuh, serta mengapa anemia bukan sekadar penyakit tunggal.', 'droplet', 1, '### Apa itu Anemia?\n**Anemia** adalah suatu keadaan ketika kadar hemoglobin (Hb) di dalam sel darah merah lebih rendah daripada batas normal yang ditentukan oleh standar kesehatan.\n\n### Mengenal Hemoglobin\n**Hemoglobin** adalah protein kaya zat besi di dalam sel darah merah yang memiliki fungsi vital:\n* Mengikat oksigen dari paru-paru.\n* Mengedarkan dan menyalurkan oksigen ke seluruh organ tubuh (otak, jantung, otot, dan jaringan).\n\n### Apa yang Terjadi saat Hemoglobin Rendah?\nKetika kadar hemoglobin menurun drastis:\n1. Suplai oksigen ke otak dan jaringan otot berkurang.\n2. Tubuh cepat merasa **lelah, letih, lunglai, dan mengantuk**.\n3. Konsentrasi belajar menurun dan daya tahan tubuh melemah.\n\n> **Pesan Penting:**\n> Anemia **bukan satu penyakit tunggal**. Penyebabnya beragam (kekurangan zat besi, kehilangan darah, infeksi, hingga kelainan genetik). Oleh karena itu, pemeriksaan kadar hemoglobin di fasilitas kesehatan sangat dianjurkan bila terdapat keluhan.\n\n*Kenali gejalanya, cegah risikonya, dan periksa bila perlu.*', NULL, 1, 1, '2026-11-25 15:26:49', '2026-11-25 15:26:49'),
(2, 'Kenali Penyebab, Gejala (5L), & Risiko Remaja Putri', 'penyebab-gejala-dan-risiko-remaja-putri', 'gejala_risiko', 'Ketahui 6 penyebab utama anemia, kenali 8 tanda gejala klinis yang sering muncul, dan pahami mengapa remaja putri berisiko tinggi.', 'alert-triangle', 2, '### 6 Penyebab Anemia yang Mungkin Terjadi\n1. **Kekurangan Zat Besi:** Pola makan yang kurang asupan makanan tinggi zat besi (penyebab paling umum).\n2. **Kehilangan Darah:** Kehilangan darah berulang setiap bulan saat menstruasi.\n3. **Kekurangan Mikronutrien Lain:** Kurang asupan vitamin B12, asam folat, atau protein hewani.\n4. **Gangguan Penyerapan:** Penyerapan usus terganggu akibat konsumsi zat penghambat (misal tanin pada teh/kopi).\n5. **Infeksi atau Penyakit Kronis:** Penyakit infeksi berulang seperti malaria atau cacingan.\n6. **Kelainan Darah Genetik:** Kondisi bawaan seperti Thalassemia yang memerlukan penanganan khusus dokter.\n\n---\n\n### 8 Tanda dan Gejala Anemia\n* **Mudah Lelah atau Lemas (5L):** Lemah, Letih, Lesu, Lelah, dan Lalai dalam aktivitas sehari-hari.\n* **Pucat:** Wajah, kelopak mata bagian dalam, bibir, telapak tangan, dan kuku tampak memucat.\n* **Pusing atau Sakit Kepala:** Sering berkunang-kunang terutama saat tiba-tiba berdiri.\n* **Sulit Berkonsentrasi:** Sulit menyerap pelajaran di sekolah dan mudah mengantuk di kelas.\n* **Jantung Berdebar-debar:** Jantung memompa lebih keras untuk mengimbangi kekurangan oksigen.\n* **Napas Pendek:** Cepat ngos-ngosan saat melakukan aktivitas fisik ringan.\n* **Tangan & Kaki Dingin:** Sirkulasi darah tepi berkurang karena tubuh mengutamakan organ vital.\n* **Daya Tahan & Kemampuan Fisik Menurun:** Prestasi belajar dan performa olahraga menurun.\n\n---\n\n### Mengapa Remaja Putri Sangat Berisiko?\n* **Pertumbuhan Sangat Pesat (*Growth Spurt*):** Tubuh memerlukan zat besi dalam jumlah ganda untuk pembentukan jaringan dan sel darah baru.\n* **Siklus Menstruasi Rutin:** Kehilangan darah sekitar 30–80 ml setiap siklus menstruasi bulanan.\n* **Pola Makan Kurang Beragam:** Jarang mengonsumsi lauk hewani kaya zat besi.\n* **Diet Ketat yang Salah:** Sering melewatkan sarapan atau membatasi makan berlebihan demi berat badan.\n* **Minum Teh/Kopi Bersamaan dengan Makan:** Tanin dan kafein menghalangi penyerapan zat besi dari makanan.\n* **Tidak Rutin Minum TTD:** Belum disiplin meminum 1 tablet TTD setiap minggunya.', NULL, 1, 1, '2026-11-25 15:26:49', '2026-11-25 15:26:49'),
(3, '5 Langkah Cegah Anemia Setiap Hari', '5-langkah-cegah-anemia-setiap-hari', 'pencegahan', 'Panduan praktis pencegahan anemia: pedoman Isi Piringku, sumber zat besi hewani & nabati, fungsi vitamin C, serta jeda teh/kopi.', 'shield-check', 3, '### 1. Makan Beragam & Bergizi Seimbang\nPenuhi kebutuhan gizi harian dengan prinsip **Isi Piringku**:\n* 1/3 bagian piring untuk makanan pokok (nasi, jagung, ubi, kentang).\n* 1/3 bagian piring untuk sayur-sayuran segar.\n* 1/6 bagian piring untuk lauk-pauk sumber protein.\n* 1/6 bagian piring untuk buah-buahan segar.\n\n### 2. Pilih Makanan Sumber Zat Besi\n* **Zat Besi Heme (Sumber Hewani):** Hati sapi/ayam, daging merah, ayam, ikan, dan telur. Zat besi hewani memiliki daya serap tinggi (**20–30%**) oleh tubuh manusia.\n* **Zat Besi Non-Heme (Sumber Nabati):** Bayam, daun kelor, kacang-kacangan, tempe, dan tahu (daya serap **1–10%**).\n\n### 3. Padukan dengan Makanan Kaya Vitamin C\nVitamin C berperan mereduksi zat besi nabati menjadi bentuk yang sangat mudah diserap usus:\n* Jambu biji merah (kandungan vitamin C tertinggi).\n* Jeruk, pepaya, mangga, stroberi, dan tomat segar.\n\n### 4. Beri Jeda Minum Teh & Kopi\n* Jangan minum teh, kopi, atau susu bersamaan dengan waktu makan besar atau saat minum TTD.\n* Beri jeda waktu minimal **1 hingga 2 jam** setelah makan sebelum menikmati teh atau kopi, agar senyawa tanin tidak mengikat zat besi.\n\n### 5. Jaga Pola Hidup Sehat\n* Makan secara teratur 3 kali sehari (jangan lewatkan sarapan pagi).\n* Istirahat dan tidur cukup 7–8 jam setiap malam.\n* Lakukan aktivitas fisik ringan hingga sedang 30 menit per hari.\n* Rutin minum Tablet Tambah Darah (TTD) sesuai anjuran tenaga kesehatan.', NULL, 1, 1, '2026-11-25 15:26:49', '2026-11-25 15:26:49'),
(4, 'Panduan Minum Tablet Tambah Darah (TTD) yang Tepat', 'panduan-minum-ttd-yang-tepat', 'aturan_minum', 'Aturan minum 1 tablet seminggu, mengatasi keluhan mual & tinja gelap, serta mengenali tanda bahaya yang memerlukan bantuan medis.', 'pill', 4, '### Apa itu Tablet Tambah Darah (TTD)?\nTTD adalah suplemen pencegahan anemia yang mengandung **60 mg besi elemental** dan **0,4 mg (400 mikrogram) asam folat**. TTD dirancang khusus untuk memenuhi kebutuhan zat besi remaja putri, **namun bukan sebagai pengganti makanan bergizi**.\n\n---\n\n### 8 Rutinitas Mingguan Minum TTD\n1. **1 Tablet Setiap Minggu:** Diminum sepanjang tahun secara rutin sesuai jadwal sekolah atau puskesmas.\n2. **Pilih Hari yang Sama:** Tentukan satu hari tetap dalam seminggu (misal: setiap hari Sabtu atau malam Minggu).\n3. **Minum Bersama Air Putih:** Selalu gunakan air putih bersih (minimal 1 gelas penuh).\n4. **Minum Setelah Makan:** Untuk mencegah rasa tidak nyaman pada lambung, minum TTD setelah makan malam atau camilan.\n5. **Dampingi Vitamin C:** Jus jeruk atau buah segar membantu melipatgandakan penyerapan zat besi.\n6. **Hindari Teh, Kopi, & Susu:** Jangan minum TTD bersama teh, kopi, atau susu karena menghambat penyerapan.\n7. **Jika Terlewat, Jangan Gandakan Dosis:** Segera minum 1 tablet di hari berikutnya begitu Anda ingat.\n8. **Simpan di Tempat yang Aman:** Simpan tablet di tempat kering, sejuk, dan terlindung dari sinar matahari langsung.\n\n---\n\n### Efek Samping Ringan yang Wajar & Solusinya\nSetelah meminum TTD, beberapa remaja mungkin mengalami:\n* Rasa mual ringan atau rasa tidak nyaman di perut.\n* Sulit buang air besar (sembelit).\n* **Warna tinja (feses) menjadi lebih gelap atau hitam.**\n\n> **PENTING DIKETAHUI:**\n> Tinja yang berwarna hitam adalah **hal yang sangat wajar dan tidak berbahaya**! Ini adalah sisa zat besi yang tidak diserap oleh tubuh dan dikeluarkan secara alami melalui saluran pencernaan.\n\n**Tips agar tetap nyaman:**\n* Minum air putih yang cukup sepanjang hari.\n* Perbanyak konsumsi makanan berserat (sayur-mayur dan buah-buahan).\n* Minum TTD malam hari sebelum tidur agar rasa mual tidak terasa saat tidur.\n\n---\n\n### ⚠️ Segera Cari Bantuan Medis Jika Mengalami:\nJika setelah minum TTD timbul gejala alergi atau reaksi berat berikut, segera periksakan diri ke puskesmas/klinik:\n* Sesak napas atau mengi.\n* Pembengkakan pada wajah, bibir, lidah, atau tenggorokan.\n* Ruam kulit gatal yang hebat di seluruh tubuh.\n* Muntah-muntah hebat terus-menerus.\n* Nyeri perut hebat yang tidak kunjung reda.', NULL, 1, 1, '2026-11-25 15:26:49', '2026-11-25 15:26:49'),
(5, 'Mitos atau Fakta? 6 Hal Penting Seputar Anemia & TTD', 'mitos-atau-fakta-seputar-anemia-dan-ttd', 'mitos_fakta', 'Uji pemahaman Anda mengenai mitos dan fakta seputar konsumsi TTD, perubahan warna tinja, efek samping, dan faktor pemicu anemia.', 'help-circle', 5, '### 1. \"Anemia hanya terjadi pada orang yang terlihat pucat.\"\n**STATUS: MITOS ❌**  \n**Penjelasan:** Anemia tahap awal atau sedang sering kali tidak menunjukkan wajah yang pucat kasat mata. Seseorang bisa tampak bersemangat dari luar namun kadar hemoglobinnya di bawah batas normal. Pemeriksaan darah laboratorium adalah cara paling akurat untuk memastikannya.\n\n---\n\n### 2. \"TTD hanya perlu diminum ketika badan terasa lemas.\"\n**STATUS: MITOS ❌**  \n**Penjelasan:** TTD adalah suplemen pencegahan rutin mingguan untuk membangun cadangan zat besi tubuh. Mengonsumsi TTD hanya saat lemas tidak akan efektif mencukupi kebutuhan sel darah merah jangka panjang.\n\n---\n\n### 3. \"Minum teh bersamaan dengan TTD tidak memengaruhi penyerapan.\"\n**STATUS: MITOS ❌**  \n**Penjelasan:** Daun teh mengandung senyawa kimia alami bernama **tanin** dan senyawa fitat yang mengikat zat besi di dalam lambung, sehingga zat besi tidak dapat diserap dan terbuang sia-sia.\n\n---\n\n### 4. \"Tinja dapat menjadi lebih gelap setelah minum TTD.\"\n**STATUS: FAKTA ✅**  \n**Penjelasan:** Zat besi yang tidak diserap oleh dinding usus akan bereaksi secara alami dan diekskresikan melalui feses, mengubah warnanya menjadi kehitaman. Reaksi ini normal dan menandakan tubuh membuang kelebihan zat besi dengan aman.\n\n---\n\n### 5. \"Makan bergizi tetap diperlukan meskipun sudah minum TTD.\"\n**STATUS: FAKTA ✅**  \n**Penjelasan:** TTD hanya menyediakan zat besi dan asam folat. Tubuh remaja putri tetap memerlukan makronutrien (karbohidrat, protein, lemak sehat) serta vitamin lainnya dari makanan sehari-hari untuk pertumbuhan optimal.\n\n---\n\n### 6. \"Semua anemia pasti disebabkan oleh kekurangan zat besi.\"\n**STATUS: MITOS ❌**  \n**Penjelasan:** Meskipun anemia defisiensi besi adalah kasus terbanyak, ada jenis anemia lain seperti Thalassemia (kelainan genetik produksi hemoglobin), anemia akibat perdarahan kronis, atau anemia defisiensi vitamin B12/asam folat.\n\n---\n\n### Sumber Rujukan Resmi:\n* **WHO (2025):** Guidelines on Anemia Control & Prevention.\n* **Kementerian Kesehatan RI (2016, 2020, 2023):** Pedoman Pencegahan dan Penanggulangan Anemia pada Remaja Putri dan WUS.\n* **WHO (2016):** Guideline: Daily Iron and Folic Acid Supplementation in Menstruating Women.', NULL, 1, 1, '2026-11-25 15:26:49', '2026-11-25 15:26:49');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_ttd`
--

CREATE TABLE `jadwal_ttd` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_jadwal` date NOT NULL,
  `jam_jadwal` time NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `konsumsi_ttd`
--

CREATE TABLE `konsumsi_ttd` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jadwal_ttd_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_konsumsi` date NOT NULL,
  `status_konsumsi` enum('sudah','belum','tidak_diketahui') NOT NULL DEFAULT 'tidak_diketahui',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_11_153010_add_role_to_users_table', 2),
(5, '2026_11_11_153027_create_jadwal_ttds_table', 2),
(6, '2026_11_11_153028_create_konsumsi_ttds_table', 2),
(7, '2026_11_11_153029_create_bukti_videos_table', 2),
(8, '2026_11_11_153030_create_edukasis_table', 2),
(9, '2026_11_11_153031_create_verifikasi_videos_table', 2),
(10, '2026_11_25_215400_add_link_drive_to_bukti_video_table', 3),
(11, '2026_11_25_222500_add_details_to_edukasi_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1EdpenetN05sWf5EJF5WfjN29UF4a2UqYta8HXhy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiI0d3VscjQ5eWZUZTdHRUFRR2JRb0NHcU5qWG5TVDB2M0ZDdGpPZjVFIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==', 1795621670),
('Gf5xFg1nPog50FBU60ZVXcOT9R5ZPkxijrBwER7n', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.146.0 Chrome/150.0.7871.250 Electron/43.8.6 Safari/537.36', 'eyJfdG9rZW4iOiJMTm5pb1RTMmxXNHF6ODhEZTFOcUNVMnZKOGlJbmZYenQ2UWwzQXl2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795619348),
('YM83qimtrKYM1QwOckiTXTHlVStxhldyh338Cghm', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJCUzg2VXN4OFhjWUtYVUxEQmdlUWJFU09MclNHV2hPUlRvS2JRSzhtIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdCIsInJvdXRlIjoibGFuZGluZyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795621109);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'remaja',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@sahabatttd.com', NULL, 'admin123', 'petugas', NULL, '2026-11-11 08:49:10', '2026-11-11 08:49:23'),
(2, 'Aubin Daffa Al Ghozy', 'aubin@gmail.com', NULL, '$2y$12$B5P6atjHYG1tNTvEOjbU9.pE1TGymzF3HGILIq.3u6RelHiZTK9uC', 'remaja', NULL, '2026-11-11 08:58:14', '2026-11-11 08:58:14'),
(3, 'Aubin Daffa Al Ghozy', 'admin@gmail.com', NULL, '$2y$12$h778boWI7Z3laQWbKkSvautWICQiFEBYfEUu815mDcPlEiUjq8AcC', 'petugas', NULL, '2026-11-11 10:14:17', '2026-11-11 10:14:17'),
(4, 'Amalia Sofi', 'sofi@gmail.com', NULL, '$2y$12$lLPSBEL9n5p1FtU.zaclhe8atcznVQwAqH5.26UOiGmISdDZAZIRy', 'remaja', NULL, '2026-11-17 10:35:56', '2026-11-17 10:35:56');

-- --------------------------------------------------------

--
-- Table structure for table `verifikasi_video`
--

CREATE TABLE `verifikasi_video` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bukti_video_id` bigint(20) UNSIGNED NOT NULL,
  `petugas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hasil` enum('terverifikasi','perlu_unggahan_ulang') NOT NULL,
  `catatan_verifikasi` text DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bukti_video`
--
ALTER TABLE `bukti_video`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bukti_video_user_id_foreign` (`user_id`),
  ADD KEY `bukti_video_konsumsi_ttd_id_foreign` (`konsumsi_ttd_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `edukasi`
--
ALTER TABLE `edukasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `edukasi_created_by_foreign` (`created_by`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jadwal_ttd`
--
ALTER TABLE `jadwal_ttd`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_ttd_created_by_foreign` (`created_by`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `konsumsi_ttd`
--
ALTER TABLE `konsumsi_ttd`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unik_konsumsi_pengguna_jadwal` (`user_id`,`jadwal_ttd_id`),
  ADD KEY `konsumsi_ttd_jadwal_ttd_id_foreign` (`jadwal_ttd_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `verifikasi_video`
--
ALTER TABLE `verifikasi_video`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `verifikasi_video_bukti_video_id_unique` (`bukti_video_id`),
  ADD KEY `verifikasi_video_petugas_id_foreign` (`petugas_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bukti_video`
--
ALTER TABLE `bukti_video`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `edukasi`
--
ALTER TABLE `edukasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_ttd`
--
ALTER TABLE `jadwal_ttd`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `konsumsi_ttd`
--
ALTER TABLE `konsumsi_ttd`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `verifikasi_video`
--
ALTER TABLE `verifikasi_video`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bukti_video`
--
ALTER TABLE `bukti_video`
  ADD CONSTRAINT `bukti_video_konsumsi_ttd_id_foreign` FOREIGN KEY (`konsumsi_ttd_id`) REFERENCES `konsumsi_ttd` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bukti_video_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `edukasi`
--
ALTER TABLE `edukasi`
  ADD CONSTRAINT `edukasi_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `jadwal_ttd`
--
ALTER TABLE `jadwal_ttd`
  ADD CONSTRAINT `jadwal_ttd_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `konsumsi_ttd`
--
ALTER TABLE `konsumsi_ttd`
  ADD CONSTRAINT `konsumsi_ttd_jadwal_ttd_id_foreign` FOREIGN KEY (`jadwal_ttd_id`) REFERENCES `jadwal_ttd` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `konsumsi_ttd_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `verifikasi_video`
--
ALTER TABLE `verifikasi_video`
  ADD CONSTRAINT `verifikasi_video_bukti_video_id_foreign` FOREIGN KEY (`bukti_video_id`) REFERENCES `bukti_video` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `verifikasi_video_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
