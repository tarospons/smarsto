-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2026 at 06:29 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smarsto`
--

-- --------------------------------------------------------

--
-- Table structure for table `cashier_shifts`
--

CREATE TABLE `cashier_shifts` (
  `id` bigint UNSIGNED NOT NULL,
  `cashier_user_id` bigint UNSIGNED NOT NULL,
  `shift_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` timestamp NOT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `initial_cash` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_cash_sales` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_qris_sales` decimal(12,2) NOT NULL DEFAULT '0.00',
  `actual_cash_end` decimal(12,2) DEFAULT NULL,
  `status` enum('ACTIVE','CLOSED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cashier_shifts`
--

INSERT INTO `cashier_shifts` (`id`, `cashier_user_id`, `shift_name`, `start_time`, `end_time`, `initial_cash`, `total_cash_sales`, `total_qris_sales`, `actual_cash_end`, `status`) VALUES
(1, 1, 'Shift Pagi 02/12', '2026-12-01 22:22:26', '2026-12-01 22:28:18', 200000.00, 14000.00, 0.00, 214000.00, 'CLOSED');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_order` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `display_order`) VALUES
(1, 'Makanan Berat', 1),
(2, 'Camilan Sehat', 2),
(3, 'Minuman Dingin', 3),
(4, 'Paket Hemat Istirahat', 4);

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `member_type` enum('SISWA','GURU','STAF') COLLATE utf8mb4_unicode_ci NOT NULL,
  `identity_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department_or_class` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `user_id`, `member_type`, `identity_number`, `full_name`, `department_or_class`, `created_at`, `updated_at`) VALUES
(1, 2, 'SISWA', '0071234567', 'Ahmad Faiz', 'Kelas XII RPL 2', '2026-12-01 21:36:04', '2026-12-01 21:36:04'),
(2, 3, 'GURU', '198501012010011001', 'Budi Santoso, S.Pd.', 'Guru Produktif RPL', '2026-12-01 21:36:04', '2026-12-01 21:36:04');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_stock` int NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `category_id`, `name`, `description`, `price`, `image_url`, `current_stock`, `is_available`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nasi Ayam Katsu Teriyaki', 'Fillet ayam krispi renyah dengan saus khas teriyaki jepang gurih manis, lalapan selede dan nasi hangat.', 18000.00, NULL, 23, 1, '2026-11-26 07:24:32', '2026-12-01 22:41:20'),
(2, 1, 'Mie Goreng Spesial Telur', 'Mie kuning racikan bumbu rempah dengan suwiran ayam, caisim segar, dan telur mata sapi.', 14000.00, NULL, 10, 1, '2026-11-26 07:24:32', '2026-12-01 22:41:20'),
(3, 2, 'Roti Bakar Coklat Keju', 'Roti gandum bakar harum dengan lelehan cokelat tebal dan keju parut gurih melimpah.', 10000.00, NULL, 18, 1, '2026-11-26 07:24:32', '2026-11-26 07:24:32'),
(4, 2, 'Dimsum Ayam Kukus 4 pcs', 'Dimsum olahan daging ayam segar dan wortel dengan saus cocol pedas manis khas kantin.', 12000.00, NULL, 0, 0, '2026-11-26 07:24:32', '2026-11-26 07:24:32'),
(5, 3, 'Es Teh Lemon Madu Segar', 'Seduhan teh melati wangi dengan perasan lemon murni dan madu alami tanpa pernis.', 5000.00, NULL, 33, 1, '2026-11-26 07:24:32', '2026-12-01 21:36:40'),
(6, 3, 'Jus Jeruk Murni', '100% perasan jeruk peras manis kaya vitamin C untuk mengembalikan stamina belajar.', 8000.00, NULL, 15, 1, '2026-11-26 07:24:33', '2026-11-26 07:24:33'),
(7, 4, 'Paket Bento Sehat Siswa', 'Kombinasi nutrisi seimbang: Nasi putih, ayam fillet panggang madu, sayuran kukus, dan buah potong.', 22000.00, NULL, 8, 1, '2026-11-26 07:24:33', '2026-11-26 07:24:33');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_11_26_140837_create_users_table', 1),
(2, '2026_11_26_140845_create_members_table', 1),
(3, '2026_11_26_140851_create_categories_table', 1),
(4, '2026_11_26_140857_create_menus_table', 1),
(5, '2026_11_26_140903_create_orders_table', 1),
(6, '2026_11_26_140910_create_order_items_table', 1),
(7, '2026_11_26_140915_create_payments_table', 1),
(8, '2026_11_26_140920_create_cashier_shifts_table', 1),
(9, '2026_12_01_051526_create_sessions_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue_number` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_source` enum('APP','POS') COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_type` enum('MEMBER','WALK_IN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `member_id` bigint UNSIGNED DEFAULT NULL,
  `cashier_user_id` bigint UNSIGNED DEFAULT NULL,
  `pickup_time` enum('ISTIRAHAT_1','ISTIRAHAT_2') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fulfillment_status` enum('MENUNGGU_PEMBAYARAN','MENUNGGU_ANTREAN','SEDANG_DISIAPKAN','SIAP_DIAMBIL','SELESAI','DIBATALKAN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MENUNGGU_PEMBAYARAN',
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `queue_number`, `order_source`, `customer_type`, `member_id`, `cashier_user_id`, `pickup_time`, `fulfillment_status`, `total_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'SM-20261202-001', 'A-001', 'APP', 'MEMBER', 1, 1, 'ISTIRAHAT_2', 'SELESAI', 10000.00, NULL, '2026-12-01 21:36:40', '2026-12-01 22:21:41'),
(2, 'SM-20261202-002', 'A-002', 'POS', 'WALK_IN', NULL, 1, NULL, 'SELESAI', 14000.00, NULL, '2026-12-01 22:23:41', '2026-12-01 22:41:50'),
(3, 'SM-20261202-003', 'A-003', 'POS', 'WALK_IN', NULL, 1, NULL, 'SELESAI', 32000.00, NULL, '2026-12-01 22:41:20', '2026-12-01 22:41:43');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `menu_id` bigint UNSIGNED NOT NULL,
  `menu_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL,
  `item_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_id`, `menu_name`, `price`, `quantity`, `item_notes`, `subtotal`) VALUES
(1, 1, 5, 'Es Teh Lemon Madu Segar', 5000.00, 2, NULL, 10000.00),
(2, 2, 2, 'Mie Goreng Spesial Telur', 14000.00, 1, NULL, 14000.00),
(3, 3, 1, 'Nasi Ayam Katsu Teriyaki', 18000.00, 1, NULL, 18000.00),
(4, 3, 2, 'Mie Goreng Spesial Telur', 14000.00, 1, NULL, 14000.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `payment_method` enum('TUNAI','QRIS') COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` enum('PENDING','PAID','EXPIRED','CANCELLED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `amount_due` decimal(12,2) NOT NULL,
  `cash_received` decimal(12,2) DEFAULT NULL,
  `cash_change` decimal(12,2) DEFAULT NULL,
  `qris_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `payment_status`, `amount_due`, `cash_received`, `cash_change`, `qris_reference`, `paid_at`, `created_at`) VALUES
(1, 1, 'QRIS', 'PAID', 10000.00, NULL, NULL, 'QRIS-41TVAOAZPQ', '2026-12-01 22:14:35', '2026-12-01 21:36:40'),
(2, 2, 'TUNAI', 'PAID', 14000.00, 14000.00, 0.00, NULL, '2026-12-01 22:23:41', '2026-12-01 22:23:41'),
(3, 3, 'TUNAI', 'PAID', 32000.00, 50000.00, 18000.00, NULL, '2026-12-01 22:41:20', '2026-12-01 22:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0k2kG6bAaudKtztFMnj4J32BooTvG6lob6gueC7Q', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBeVM2d21tVURLZjZSUnVsVnVMa20xZHEwRjZKVjdnWmkxMDN4OGNUIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL29yZGVyc1wvaGlzdG9yeSJ9fQ==', 1796192523),
('vGXbTH2AmxuZZE26diC2jTO8RfqTRfiddJo7WtU3', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJIQWRkMXMxM21NRlUzSzZVbUpleGU1bDc3c3djTGRMTzBzN3kxZXEzIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL3Bvc1wvc2hpZnRzIiwicm91dGUiOiJwb3Muc2hpZnRzLmluZGV4In0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImI3YWQwOGFiOGExMDYyMDdlNTAxMTY5ZjYwMmQ3MjJjMTE2ZDEyODA2MDJmZjNkYmI0MWYxYTdlYjRjYmJmNGUifQ==', 1796191281);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `identifier` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('KASIR','MEMBER') COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `identifier`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'KASIR01', '$2y$12$Z5qDoKMhPZakkzu5NbiwB.irXs7hygCD0LHZgnRDeU8GmW2WWA7Wq', 'KASIR', 1, '2026-12-01 21:36:03', '2026-12-01 21:36:03'),
(2, '0071234567', '$2y$12$SC4Wj57O1XzgmOzWqkVY5.0a/KQ6CB5zhJICv/Z3bJnX1kDfA9ipe', 'MEMBER', 1, '2026-12-01 21:36:04', '2026-12-01 21:36:04'),
(3, '198501012010011001', '$2y$12$WSO.JNV3pN5t/hD3ZRCkguul5wq63ddHOEkxoP6j7pi/7cE/G.68a', 'MEMBER', 1, '2026-12-01 21:36:04', '2026-12-01 21:36:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cashier_shifts_user` (`cashier_user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `members_identity_number_unique` (`identity_number`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_menus_category` (`category_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `idx_orders_queue_number` (`queue_number`),
  ADD KEY `idx_orders_member_id` (`member_id`),
  ADD KEY `idx_orders_cashier_user_id` (`cashier_user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_menu` (`menu_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_order_id_unique` (`order_id`);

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
  ADD UNIQUE KEY `users_identifier_unique` (`identifier`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cashier_shifts`
--
ALTER TABLE `cashier_shifts`
  ADD CONSTRAINT `fk_cashier_shifts_user` FOREIGN KEY (`cashier_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `fk_members_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `fk_menus_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_cashier` FOREIGN KEY (`cashier_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_menu` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
