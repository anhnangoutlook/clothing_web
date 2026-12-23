-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for clothing_web
CREATE DATABASE IF NOT EXISTS `clothing_web` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `clothing_web`;

-- Dumping structure for table clothing_web.activity_logs
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `details` json DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_model_lookup_index` (`model_type`,`model_id`),
  KEY `activity_logs_created_at_index` (`created_at`),
  KEY `activity_logs_role_created_at_index` (`role`,`created_at`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.activity_logs: ~54 rows (approximately)
REPLACE INTO `activity_logs` (`id`, `user_id`, `role`, `action`, `detail`, `created_at`, `updated_at`, `model_type`, `model_id`, `details`, `description`, `subject_type`, `subject_id`, `ip_address`) VALUES
	(1, 1, 'admin', 'Product price or stock updated', 'product_name: Women\'s High-Rise Wide-Leg Trousers; changes: {"price":{"before":54,"after":0.01}}', '2026-11-22 01:12:19', '2026-11-22 01:12:19', 'App\\Models\\Product', 12, '{"changes": {"price": {"after": 0.01, "before": 54}}, "product_name": "Women\'s High-Rise Wide-Leg Trousers"}', 'product_name: Women\'s High-Rise Wide-Leg Trousers; changes: {"price":{"before":54,"after":0.01}}', NULL, NULL, NULL),
	(2, 1, 'admin', 'Delivery settings updated', 'updated_settings: ["delivery_fee","free_delivery_enabled","free_delivery_min_order","delivery_estimated_text"]; values: {"delivery_fee":"2.50","free_delivery_enabled":"1","free_delivery_min_order":"50.00","delivery_estimated_text":"1-2 business days in Phnom Penh, 2-4 days for provinces"}', '2026-11-22 01:33:28', '2026-11-22 01:33:28', 'App\\Models\\StoreSetting', 1, '{"values": {"delivery_fee": "2.50", "free_delivery_enabled": "1", "delivery_estimated_text": "1-2 business days in Phnom Penh, 2-4 days for provinces", "free_delivery_min_order": "50.00"}, "updated_settings": ["delivery_fee", "free_delivery_enabled", "free_delivery_min_order", "delivery_estimated_text"]}', 'updated_settings: ["delivery_fee","free_delivery_enabled","free_delivery_min_order","delivery_estimated_text"]; values: {"delivery_fee":"2.50","free_delivery_enabled":"1","free_delivery_min_order":"50.00","delivery_estimated_text":"1-2 business days in Phnom Penh, 2-4 days for provinces"}', NULL, NULL, NULL),
	(3, 1, 'admin', 'product_updated', 'Updated product Women\'s High-Rise Wide-Leg Trousers.', '2026-12-16 01:29:05', '2026-12-16 01:29:05', 'App\\Models\\Product', 12, NULL, 'Updated product Women\'s High-Rise Wide-Leg Trousers.', 'App\\Models\\Product', 12, '127.0.0.1'),
	(4, 1, 'admin', 'product_updated', 'Updated product Women\'s High-Rise Wide-Leg Trousers.', '2026-12-16 01:40:16', '2026-12-16 01:40:16', 'App\\Models\\Product', 12, NULL, 'Updated product Women\'s High-Rise Wide-Leg Trousers.', 'App\\Models\\Product', 12, '127.0.0.1'),
	(5, 1, 'admin', 'product_updated', 'Updated product Men\'s Cargo Streetwear Pants.', '2026-12-16 23:57:00', '2026-12-16 23:57:00', 'App\\Models\\Product', 13, NULL, 'Updated product Men\'s Cargo Streetwear Pants.', 'App\\Models\\Product', 13, '127.0.0.1'),
	(6, 1, 'admin', 'product_updated', 'Updated product Women\'s Studio Support Sports Bra.', '2026-12-16 23:57:45', '2026-12-16 23:57:45', 'App\\Models\\Product', 18, NULL, 'Updated product Women\'s Studio Support Sports Bra.', 'App\\Models\\Product', 18, '127.0.0.1'),
	(7, 1, 'admin', 'product_updated', 'Updated product Women\'s Boxy Cotton Crop T-Shirt.', '2026-12-16 23:58:34', '2026-12-16 23:58:34', 'App\\Models\\Product', 2, NULL, 'Updated product Women\'s Boxy Cotton Crop T-Shirt.', 'App\\Models\\Product', 2, '127.0.0.1'),
	(8, 1, 'admin', 'product_updated', 'Updated product Women\'s Lightweight Running Jacket.', '2026-12-16 23:59:16', '2026-12-16 23:59:16', 'App\\Models\\Product', 20, NULL, 'Updated product Women\'s Lightweight Running Jacket.', 'App\\Models\\Product', 20, '127.0.0.1'),
	(9, 1, 'admin', 'product_updated', 'Updated product Women\'s Straight-Leg Denim Jeans.', '2026-12-16 23:59:42', '2026-12-16 23:59:42', 'App\\Models\\Product', 14, NULL, 'Updated product Women\'s Straight-Leg Denim Jeans.', 'App\\Models\\Product', 14, '127.0.0.1'),
	(10, 1, 'admin', 'product_updated', 'Updated product Men\'s Athletic Running Shorts.', '2026-12-17 00:00:10', '2026-12-17 00:00:10', 'App\\Models\\Product', 15, NULL, 'Updated product Men\'s Athletic Running Shorts.', 'App\\Models\\Product', 15, '127.0.0.1'),
	(11, 1, 'admin', 'product_updated', 'Updated product Women\'s High-Rise Wide-Leg Trousers.', '2026-12-17 00:00:39', '2026-12-17 00:00:39', 'App\\Models\\Product', 12, NULL, 'Updated product Women\'s High-Rise Wide-Leg Trousers.', 'App\\Models\\Product', 12, '127.0.0.1'),
	(12, 1, 'admin', 'product_updated', 'Updated product Men\'s Cargo Streetwear Pants.', '2026-12-17 00:00:59', '2026-12-17 00:00:59', 'App\\Models\\Product', 13, NULL, 'Updated product Men\'s Cargo Streetwear Pants.', 'App\\Models\\Product', 13, '127.0.0.1'),
	(13, 1, 'admin', 'product_updated', 'Updated product Women\'s Straight-Leg Denim Jeans.', '2026-12-17 00:04:47', '2026-12-17 00:04:47', 'App\\Models\\Product', 14, NULL, 'Updated product Women\'s Straight-Leg Denim Jeans.', 'App\\Models\\Product', 14, '127.0.0.1'),
	(14, 1, 'admin', 'product_updated', 'Updated product Men\'s Athletic Running Shorts.', '2026-12-17 00:05:34', '2026-12-17 00:05:34', 'App\\Models\\Product', 15, NULL, 'Updated product Men\'s Athletic Running Shorts.', 'App\\Models\\Product', 15, '127.0.0.1'),
	(15, 1, 'admin', 'product_updated', 'Updated product Women\'s High-Waisted Training Leggings.', '2026-12-17 00:06:25', '2026-12-17 00:06:25', 'App\\Models\\Product', 16, NULL, 'Updated product Women\'s High-Waisted Training Leggings.', 'App\\Models\\Product', 16, '127.0.0.1'),
	(16, 1, 'admin', 'product_updated', 'Updated product Men\'s Performance Training T-Shirt.', '2026-12-17 00:10:06', '2026-12-17 00:10:06', 'App\\Models\\Product', 17, NULL, 'Updated product Men\'s Performance Training T-Shirt.', 'App\\Models\\Product', 17, '127.0.0.1'),
	(17, 1, 'admin', 'user_created', 'Created user chilla sava (chilla@staff.com) with role staff.', '2026-12-17 00:10:29', '2026-12-17 00:10:29', 'App\\Models\\User', 5, NULL, 'Created user chilla sava (chilla@staff.com) with role staff.', 'App\\Models\\User', 5, '127.0.0.1'),
	(18, 1, 'admin', 'product_updated', 'Updated product Women\'s Studio Support Sports Bra.', '2026-12-17 00:12:35', '2026-12-17 00:12:35', 'App\\Models\\Product', 18, NULL, 'Updated product Women\'s Studio Support Sports Bra.', 'App\\Models\\Product', 18, '127.0.0.1'),
	(19, 1, 'admin', 'product_updated', 'Updated product Men\'s Tapered Training Joggers.', '2026-12-17 00:13:31', '2026-12-17 00:13:31', 'App\\Models\\Product', 19, NULL, 'Updated product Men\'s Tapered Training Joggers.', 'App\\Models\\Product', 19, '127.0.0.1'),
	(20, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s Tapered Training Joggers.', '2026-12-17 00:14:01', '2026-12-17 00:14:01', 'App\\Models\\Product', 19, NULL, 'Disabled discounts for product Men\'s Tapered Training Joggers.', 'App\\Models\\Product', 19, '127.0.0.1'),
	(21, 1, 'admin', 'product_updated', 'Updated product Women\'s Lightweight Running Jacket.', '2026-12-17 00:14:49', '2026-12-17 00:14:49', 'App\\Models\\Product', 20, NULL, 'Updated product Women\'s Lightweight Running Jacket.', 'App\\Models\\Product', 20, '127.0.0.1'),
	(22, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s Oversized Vintage T-Shirt.', '2026-12-17 00:15:37', '2026-12-17 00:15:37', 'App\\Models\\Product', 1, NULL, 'Disabled discounts for product Men\'s Oversized Vintage T-Shirt.', 'App\\Models\\Product', 1, '127.0.0.1'),
	(23, 1, 'admin', 'product_updated', 'Updated product Men\'s Classic Oxford Button-Down.', '2026-12-17 00:16:20', '2026-12-17 00:16:20', 'App\\Models\\Product', 3, NULL, 'Updated product Men\'s Classic Oxford Button-Down.', 'App\\Models\\Product', 3, '127.0.0.1'),
	(24, 1, 'admin', 'product_updated', 'Updated product Men\'s Classic Oxford Button-Down.', '2026-12-17 00:17:24', '2026-12-17 00:17:24', 'App\\Models\\Product', 3, NULL, 'Updated product Men\'s Classic Oxford Button-Down.', 'App\\Models\\Product', 3, '127.0.0.1'),
	(25, 1, 'admin', 'product_updated', 'Updated product Women\'s Linen-Blend Relaxed Shirt.', '2026-12-17 00:18:19', '2026-12-17 00:18:19', 'App\\Models\\Product', 4, NULL, 'Updated product Women\'s Linen-Blend Relaxed Shirt.', 'App\\Models\\Product', 4, '127.0.0.1'),
	(26, 1, 'admin', 'product_updated', 'Updated product Men\'s Heavyweight Fleece Hoodie.', '2026-12-17 00:19:58', '2026-12-17 00:19:58', 'App\\Models\\Product', 7, NULL, 'Updated product Men\'s Heavyweight Fleece Hoodie.', 'App\\Models\\Product', 7, '127.0.0.1'),
	(27, 1, 'admin', 'product_updated', 'Updated product Women\'s Cropped Zip Hoodie.', '2026-12-17 00:23:04', '2026-12-17 00:23:04', 'App\\Models\\Product', 8, NULL, 'Updated product Women\'s Cropped Zip Hoodie.', 'App\\Models\\Product', 8, '127.0.0.1'),
	(28, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s French Terry Pullover Hoodie.', '2026-12-17 00:24:10', '2026-12-17 00:24:10', 'App\\Models\\Product', 9, NULL, 'Disabled discounts for product Men\'s French Terry Pullover Hoodie.', 'App\\Models\\Product', 9, '127.0.0.1'),
	(29, 1, 'admin', 'product_updated', 'Disabled discounts for product Women\'s Brushed Fleece Hoodie.', '2026-12-17 00:24:22', '2026-12-17 00:24:22', 'App\\Models\\Product', 10, NULL, 'Disabled discounts for product Women\'s Brushed Fleece Hoodie.', 'App\\Models\\Product', 10, '127.0.0.1'),
	(30, 1, 'admin', 'product_updated', 'Enabled discounts for product Men\'s French Terry Pullover Hoodie.', '2026-12-17 00:24:22', '2026-12-17 00:24:22', 'App\\Models\\Product', 9, NULL, 'Enabled discounts for product Men\'s French Terry Pullover Hoodie.', 'App\\Models\\Product', 9, '127.0.0.1'),
	(31, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s French Terry Pullover Hoodie.', '2026-12-17 00:24:28', '2026-12-17 00:24:28', 'App\\Models\\Product', 9, NULL, 'Disabled discounts for product Men\'s French Terry Pullover Hoodie.', 'App\\Models\\Product', 9, '127.0.0.1'),
	(32, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s Slim Fit Chino Pants.', '2026-12-17 00:26:18', '2026-12-17 00:26:18', 'App\\Models\\Product', 11, NULL, 'Disabled discounts for product Men\'s Slim Fit Chino Pants.', 'App\\Models\\Product', 11, '127.0.0.1'),
	(33, 1, 'admin', 'product_updated', 'Disabled discounts for product Men\'s Brushed Cotton Flannel Shirt.', '2026-12-17 00:26:27', '2026-12-17 00:26:27', 'App\\Models\\Product', 5, NULL, 'Disabled discounts for product Men\'s Brushed Cotton Flannel Shirt.', 'App\\Models\\Product', 5, '127.0.0.1'),
	(34, 1, 'admin', 'product_updated', 'Disabled discounts for product Women\'s Poplin Everyday Shirt.', '2026-12-17 00:26:31', '2026-12-17 00:26:31', 'App\\Models\\Product', 6, NULL, 'Disabled discounts for product Women\'s Poplin Everyday Shirt.', 'App\\Models\\Product', 6, '127.0.0.1'),
	(35, 1, 'admin', 'order_status_updated', 'Updated order FAS-KRUDTUEE status from preparing to shipped.', '2026-12-18 00:34:30', '2026-12-18 00:34:30', 'App\\Models\\Order', 14, NULL, 'Updated order FAS-KRUDTUEE status from preparing to shipped.', 'App\\Models\\Order', 14, '127.0.0.1'),
	(36, 1, 'admin', 'order_status_updated', 'Updated order FAS-KRUDTUEE status from shipped to completed.', '2026-12-18 00:35:30', '2026-12-18 00:35:30', 'App\\Models\\Order', 14, NULL, 'Updated order FAS-KRUDTUEE status from shipped to completed.', 'App\\Models\\Order', 14, '127.0.0.1'),
	(37, 1, 'admin', 'product_updated', 'Updated product Men\'s Cargo Streetwear Pants.', '2026-12-21 00:10:59', '2026-12-21 00:10:59', 'App\\Models\\Product', 13, NULL, 'Updated product Men\'s Cargo Streetwear Pants.', 'App\\Models\\Product', 13, '127.0.0.1'),
	(38, 1, 'admin', 'product_updated', 'Updated product Women\'s Straight-Leg Denim Jeans.', '2026-12-21 00:11:33', '2026-12-21 00:11:33', 'App\\Models\\Product', 14, NULL, 'Updated product Women\'s Straight-Leg Denim Jeans.', 'App\\Models\\Product', 14, '127.0.0.1'),
	(39, 1, 'admin', 'product_updated', 'Updated product Men\'s Athletic Running Shorts.', '2026-12-21 00:11:53', '2026-12-21 00:11:53', 'App\\Models\\Product', 15, NULL, 'Updated product Men\'s Athletic Running Shorts.', 'App\\Models\\Product', 15, '127.0.0.1'),
	(40, 1, 'admin', 'product_updated', 'Updated product Women\'s High-Waisted Training Leggings.', '2026-12-21 00:12:27', '2026-12-21 00:12:27', 'App\\Models\\Product', 16, NULL, 'Updated product Women\'s High-Waisted Training Leggings.', 'App\\Models\\Product', 16, '127.0.0.1'),
	(41, 1, 'admin', 'product_updated', 'Updated product Women\'s Studio Support Sports Bra.', '2026-12-21 00:13:19', '2026-12-21 00:13:19', 'App\\Models\\Product', 18, NULL, 'Updated product Women\'s Studio Support Sports Bra.', 'App\\Models\\Product', 18, '127.0.0.1'),
	(42, 1, 'admin', 'product_updated', 'Updated product Women\'s Lightweight Running Jacket.', '2026-12-21 00:13:58', '2026-12-21 00:13:58', 'App\\Models\\Product', 20, NULL, 'Updated product Women\'s Lightweight Running Jacket.', 'App\\Models\\Product', 20, '127.0.0.1'),
	(43, 1, 'admin', 'product_updated', 'Updated product Men\'s Classic Oxford Button-Down.', '2026-12-21 00:14:19', '2026-12-21 00:14:19', 'App\\Models\\Product', 3, NULL, 'Updated product Men\'s Classic Oxford Button-Down.', 'App\\Models\\Product', 3, '127.0.0.1'),
	(44, 1, 'admin', 'product_updated', 'Updated product Men\'s Classic Oxford Button-Down.', '2026-12-21 00:14:53', '2026-12-21 00:14:53', 'App\\Models\\Product', 3, NULL, 'Updated product Men\'s Classic Oxford Button-Down.', 'App\\Models\\Product', 3, '127.0.0.1'),
	(45, 1, 'admin', 'product_updated', 'Updated product Women\'s Linen-Blend Relaxed Shirt.', '2026-12-21 00:15:16', '2026-12-21 00:15:16', 'App\\Models\\Product', 4, NULL, 'Updated product Women\'s Linen-Blend Relaxed Shirt.', 'App\\Models\\Product', 4, '127.0.0.1'),
	(46, 1, 'admin', 'product_updated', 'Updated product Men\'s Heavyweight Fleece Hoodie.', '2026-12-21 00:15:49', '2026-12-21 00:15:49', 'App\\Models\\Product', 7, NULL, 'Updated product Men\'s Heavyweight Fleece Hoodie.', 'App\\Models\\Product', 7, '127.0.0.1'),
	(47, 1, 'admin', 'product_updated', 'Updated product Women\'s Cropped Zip Hoodie.', '2026-12-21 00:16:11', '2026-12-21 00:16:11', 'App\\Models\\Product', 8, NULL, 'Updated product Women\'s Cropped Zip Hoodie.', 'App\\Models\\Product', 8, '127.0.0.1'),
	(48, 1, 'admin', 'product_updated', 'Enabled discounts for product Men\'s Tapered Training Joggers.', '2026-12-21 23:49:33', '2026-12-21 23:49:33', 'App\\Models\\Product', 19, NULL, 'Enabled discounts for product Men\'s Tapered Training Joggers.', 'App\\Models\\Product', 19, '127.0.0.1'),
	(49, 1, 'admin', 'product_updated', 'Enabled discounts for product Men\'s Oversized Vintage T-Shirt.', '2026-12-21 23:49:39', '2026-12-21 23:49:39', 'App\\Models\\Product', 1, NULL, 'Enabled discounts for product Men\'s Oversized Vintage T-Shirt.', 'App\\Models\\Product', 1, '127.0.0.1'),
	(50, 1, 'admin', 'product_deleted', 'Deleted product Men\'s Oversized Vintage T-Shirt (SKU KAKA-TS-001).', '2026-12-21 23:49:51', '2026-12-21 23:49:51', 'App\\Models\\Product', 1, NULL, 'Deleted product Men\'s Oversized Vintage T-Shirt (SKU KAKA-TS-001).', 'App\\Models\\Product', 1, '127.0.0.1'),
	(51, 1, 'admin', 'product_deleted', 'Deleted product Women\'s Poplin Everyday Shirt (SKU KAKA-SH-004).', '2026-12-21 23:55:03', '2026-12-21 23:55:03', 'App\\Models\\Product', 6, NULL, 'Deleted product Women\'s Poplin Everyday Shirt (SKU KAKA-SH-004).', 'App\\Models\\Product', 6, '127.0.0.1'),
	(52, 1, 'admin', 'product_deleted', 'Deleted product Men\'s Brushed Cotton Flannel Shirt (SKU KAKA-SH-003).', '2026-12-21 23:55:12', '2026-12-21 23:55:12', 'App\\Models\\Product', 5, NULL, 'Deleted product Men\'s Brushed Cotton Flannel Shirt (SKU KAKA-SH-003).', 'App\\Models\\Product', 5, '127.0.0.1'),
	(53, 1, 'admin', 'product_deleted', 'Deleted product Men\'s French Terry Pullover Hoodie (SKU KAKA-HD-003).', '2026-12-21 23:55:21', '2026-12-21 23:55:21', 'App\\Models\\Product', 9, NULL, 'Deleted product Men\'s French Terry Pullover Hoodie (SKU KAKA-HD-003).', 'App\\Models\\Product', 9, '127.0.0.1'),
	(54, 1, 'admin', 'product_deleted', 'Deleted product Women\'s Brushed Fleece Hoodie (SKU KAKA-HD-004).', '2026-12-21 23:55:23', '2026-12-21 23:55:23', 'App\\Models\\Product', 10, NULL, 'Deleted product Women\'s Brushed Fleece Hoodie (SKU KAKA-HD-004).', 'App\\Models\\Product', 10, '127.0.0.1'),
	(55, 1, 'admin', 'product_deleted', 'Deleted product Men\'s Slim Fit Chino Pants (SKU KAKA-PT-001).', '2026-12-21 23:55:26', '2026-12-21 23:55:26', 'App\\Models\\Product', 11, NULL, 'Deleted product Men\'s Slim Fit Chino Pants (SKU KAKA-PT-001).', 'App\\Models\\Product', 11, '127.0.0.1'),
	(56, 1, 'admin', 'store_settings_updated', 'Updated store settings: store_name, favicon_url, currency_symbol, currency_exchange_rate, tax_rate.', '2026-12-22 00:14:44', '2026-12-22 00:14:44', 'App\\Models\\StoreSetting', 5, NULL, 'Updated store settings: store_name, favicon_url, currency_symbol, currency_exchange_rate, tax_rate.', 'App\\Models\\StoreSetting', 5, '127.0.0.1'),
	(57, 1, 'admin', 'store_settings_updated', 'Updated store settings: contact_email, contact_phone, contact_address.', '2026-12-22 00:16:26', '2026-12-22 00:16:26', 'App\\Models\\StoreSetting', 5, NULL, 'Updated store settings: contact_email, contact_phone, contact_address.', 'App\\Models\\StoreSetting', 5, '127.0.0.1'),
	(58, 1, 'admin', 'store_settings_updated', 'Updated store settings: bank_transfer_bank_name, bank_transfer_account_name.', '2026-12-22 00:21:58', '2026-12-22 00:21:58', 'App\\Models\\StoreSetting', 5, NULL, 'Updated store settings: bank_transfer_bank_name, bank_transfer_account_name.', 'App\\Models\\StoreSetting', 5, '127.0.0.1');

-- Dumping structure for table clothing_web.addresses
CREATE TABLE IF NOT EXISTS `addresses` (
  `address_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `street_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`address_id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.addresses: ~0 rows (approximately)

-- Dumping structure for table clothing_web.analytics_events
CREATE TABLE IF NOT EXISTS `analytics_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `payload` json NOT NULL,
  `occurred_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `analytics_events_event_id_unique` (`event_id`),
  KEY `analytics_events_user_id_foreign` (`user_id`),
  CONSTRAINT `analytics_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.analytics_events: ~51 rows (approximately)
REPLACE INTO `analytics_events` (`id`, `event_id`, `event_name`, `user_id`, `payload`, `occurred_at`, `created_at`, `updated_at`) VALUES
	(1, 'dea04b74-9525-446d-9ae7-11fdcc9ef372', 'ProductViewed', NULL, '{"product_id": 12}', '2026-11-19 09:24:19', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(2, '6933503d-d81f-4754-a750-44f0eafab644', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-19 09:26:45', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(3, '31171ae2-4603-4dc4-b217-652fb148f924', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-19 09:33:28', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(4, '6e2d51e8-7f4c-4018-83df-444984e07f29', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-19 09:33:48', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(5, '4dfb4e52-5eab-4d9b-ba78-318bcc02c3e5', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-19 09:33:50', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(6, '2c1a72c5-547d-4dd8-91f2-82814ef174a7', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 15}', '2026-11-20 08:12:18', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(7, '2f3028a9-0673-4dcc-b7ae-6132d1726ba3', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-20 08:40:37', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(8, 'f1cba52a-53c7-4f93-9915-e68b88c376a5', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-20 08:40:45', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(9, '4e2d15f2-2743-48b5-9cc9-4d74675bc6d1', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 08:42:23', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(10, 'c93c28a2-13f7-4cee-b715-74b752eba02a', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 08:58:09', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(11, '20bfa55e-6654-4f79-9cd9-731fe2a0c0bb', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-20 08:58:14', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(12, 'b9d9354b-d025-48bd-8b66-1b126db46316', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 09:00:18', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(13, '9a47f4d0-4124-4666-abad-c0ef405f1f49', 'CartChanged', NULL, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-20 09:00:21', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(14, '1aad3360-7fb0-4e6c-bdb6-2c8dc0d0e261', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 09:02:34', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(15, 'e7cd9c7e-65f4-435f-a7be-a2a358186130', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 09:02:37', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(16, '4f225b1e-b1a1-4efe-9d5e-f0fc219346b1', 'ProductViewed', NULL, '{"product_id": 20}', '2026-11-20 09:06:09', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(17, '215f7a3f-7151-41fa-b7ac-8cdedff93e4c', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 22:56:26', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(18, '9bb5428e-b351-4dc7-933d-bc35273e5bf0', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-21 23:02:55', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(19, 'f0b8247e-37bf-4204-b7f6-21d8a96a85aa', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 23:03:05', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(20, '6d78dc14-e6c3-441c-b49d-9d1fde8c0a8b', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 23:07:32', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(21, '5417ca00-9a76-4f38-a500-a39c0c25f554', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-21 23:07:42', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(22, 'd487a643-bd6b-49f6-b748-ce86b8357ce1', 'ProductViewed', 2, '{"product_id": 20}', '2026-11-22 00:09:33', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(23, '9c2fe122-b7d2-4ec0-bcc7-2b47e796ef29', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 00:09:36', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(24, '80545562-3b3b-4b17-bf9c-578dd45f0e56', 'ProductViewed', 2, '{"product_id": 12}', '2026-11-22 01:16:45', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(25, 'c90b80ca-d81c-4848-8a62-cfbedfa62d72', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:16:51', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(26, 'ddeae6fd-bd95-4cfd-a5f5-a219dbc9928b', 'SearchPerformed', NULL, '{"query": "shirt"}', '2026-11-22 01:23:10', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(27, '7cf47d3d-0bb4-4869-b0fc-659f90dab2a3', 'CartChanged', 1, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:33:38', '2026-12-16 08:47:15', '2026-12-16 08:47:15'),
	(28, '32ab3246-93b5-44e6-b977-c9fb6428b347', 'ProductViewed', 2, '{"product_id": 12}', '2026-11-22 01:34:04', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(29, 'e2cfddf3-d70f-4d99-bf67-95d00e337706', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:34:16', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(30, 'ff90b2cd-001f-464f-8a93-e488f08aabbd', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 02:30:12', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(31, '7d24c75e-d7d9-4fda-8a9b-78f6ac5c2364', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 02:39:12', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(32, '9d71afd3-a07e-4d53-8624-c25a1e0fcc6c', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 07:59:58', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(33, 'ab244d0e-2a66-4c05-93c3-ccbcb4e09c34', 'CartChanged', 2, '{"action": "cart.set", "quantity": 2, "product_id": 12}', '2026-11-22 09:26:51', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(34, 'da89a2dc-b073-4ebb-9a11-8ae7c9ea506c', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 09:47:00', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(35, '43dcd2b8-9e39-4c36-ae6f-996b2716243a', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 09:47:03', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(36, '9d857185-0a84-4b6c-943d-26b85bf042dd', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-22 09:47:07', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(37, '933c3cca-0500-4cd5-83c3-959e6df9e777', 'CartChanged', 2, '{"action": "cart.set", "quantity": 1, "product_id": 12}', '2026-11-22 22:57:09', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(38, 'b6d111df-84df-4ed4-8320-c6e46ddc7c7b', 'CartChanged', 2, '{"action": "cart.remove", "quantity": 0, "product_id": 19}', '2026-11-22 22:57:21', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(39, '4ed54590-7339-432a-8d7d-92c904bfbef1', 'CartChanged', 2, '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:22', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(40, '9d53a580-849d-45d9-aecb-377487755b13', 'CartChanged', 2, '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:23', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(41, 'cbc99135-b422-4b8c-8d38-e0357a2314a5', 'CartChanged', 2, '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:24', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(42, '1b136ce8-05b5-46f0-b848-48b8d945d1bd', 'CartChanged', 2, '{"action": "cart.remove", "quantity": 0, "product_id": 20}', '2026-11-22 22:57:26', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(43, '8ddbeca1-0ca4-47a3-9298-d5922728f638', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 22:59:05', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(44, '53dece20-b1b2-4aa9-af9c-da74497bcc55', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 22:59:22', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(45, '6051e6dc-ab1e-4924-948a-3f012f18331a', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 23:05:31', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(46, 'b5a394f1-0c83-4a30-b206-7555f8df2948', 'CartChanged', 2, '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 23:15:33', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(47, '3e9fd572-9a5f-4d30-878b-bf2cec5417ab', 'CartChanged', 2, '{"action": "cart.remove", "quantity": 0, "product_id": 20}', '2026-11-22 23:15:42', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(48, 'b1e45797-c229-4f49-85e2-a181beeea8b1', 'ProductViewed', 2, '{"product_id": 20}', '2026-11-22 23:19:15', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(49, '4248ce6e-4b6f-44d2-8e2b-d004d92e8dac', 'ProductViewed', 2, '{"product_id": 19}', '2026-11-22 23:19:21', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(50, 'be6ff653-f2c9-425f-b839-61860b074664', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 07:52:26', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(51, 'a64633e5-0114-4b40-ae01-e9d235671e2d', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 08:43:27', '2026-12-16 08:47:16', '2026-12-16 08:47:16'),
	(72, '03b34f23-7fc0-4c67-817a-9fb959489314', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 08:50:35', '2026-12-16 08:50:37', '2026-12-16 08:50:37'),
	(73, '44429e4d-77ec-4327-8bb7-c11a58c0f631', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:03:15', '2026-12-16 09:03:14', '2026-12-16 09:03:14'),
	(74, '2732284d-858a-4cfb-a6bf-af79a8a02101', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:07:13', '2026-12-16 09:07:15', '2026-12-16 09:07:15'),
	(75, '255c169c-a920-49f2-9fc8-efeca3e96320', 'CartChanged', 4, '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:08:42', '2026-12-16 09:08:43', '2026-12-16 09:08:43');

-- Dumping structure for table clothing_web.api_refresh_tokens
CREATE TABLE IF NOT EXISTS `api_refresh_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scopes` json NOT NULL,
  `expires_at` timestamp NOT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_refresh_tokens_token_hash_unique` (`token_hash`),
  KEY `api_refresh_tokens_user_id_foreign` (`user_id`),
  CONSTRAINT `api_refresh_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.api_refresh_tokens: ~0 rows (approximately)

-- Dumping structure for table clothing_web.banners
CREATE TABLE IF NOT EXISTS `banners` (
  `banner_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `eyebrow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `button_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`banner_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.banners: ~3 rows (approximately)
REPLACE INTO `banners` (`banner_id`, `title`, `image_url`, `link_url`, `is_active`, `eyebrow`, `subtitle`, `button_text`, `sort_order`) VALUES
	(3, NULL, 'banners/bMtcnM49Kbmlj2MWFCYUrfF9FADlIsJlBJkznZqy.png', NULL, 1, NULL, NULL, NULL, 0),
	(4, NULL, 'banners/mGSIkmqYqWNYCeTZqrhl3QkB8hdrTZdLgJ3K2gvy.png', NULL, 1, NULL, NULL, NULL, 0),
	(6, NULL, 'banners/Oj5VggNyKFQy0zfohbOQdtri12pwaLO32L5Ju1dQ.png', NULL, 1, NULL, NULL, NULL, 0);

-- Dumping structure for table clothing_web.business_events
CREATE TABLE IF NOT EXISTS `business_events` (
  `event_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `schema_version` smallint unsigned NOT NULL DEFAULT '1',
  `actor_type` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actor_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `object_type` varchar(48) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `object_id` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consent_purpose` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consent_channel` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `consent_granted` tinyint(1) NOT NULL,
  `consent_preference_id` bigint unsigned DEFAULT NULL,
  `correlation_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `properties` json DEFAULT NULL,
  `occurred_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`event_id`),
  KEY `business_events_consent_preference_id_foreign` (`consent_preference_id`),
  KEY `business_events_event_name_occurred_at_index` (`event_name`,`occurred_at`),
  KEY `business_events_actor_type_actor_id_occurred_at_index` (`actor_type`,`actor_id`,`occurred_at`),
  KEY `business_events_object_type_object_id_occurred_at_index` (`object_type`,`object_id`,`occurred_at`),
  KEY `business_events_correlation_id_index` (`correlation_id`),
  CONSTRAINT `business_events_consent_preference_id_foreign` FOREIGN KEY (`consent_preference_id`) REFERENCES `consent_preferences` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.business_events: ~49 rows (approximately)
REPLACE INTO `business_events` (`event_id`, `event_name`, `schema_version`, `actor_type`, `actor_id`, `object_type`, `object_id`, `source`, `consent_purpose`, `consent_channel`, `consent_granted`, `consent_preference_id`, `correlation_id`, `properties`, `occurred_at`, `created_at`, `updated_at`) VALUES
	('0146bc62-f870-4657-b024-cf9db2b41973', 'ContentViewed', 1, 'device', 'd5558f207424e4ffeae6c5d13f887f9aad1a341b26f0e225ec2a87b771eb0951', 'product', '20', 'web', 'analytics', 'web', 1, 5, '7d6503d4-a306-4255-a4dd-31936fb5c3b4', '[]', '2026-12-22 07:29:37', '2026-12-22 07:29:37', '2026-12-22 07:29:37'),
	('02cdd0cf-ea87-4923-9355-c247a38451ca', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'f6c4e232-9c60-4234-bef7-54693b4968b1', '[]', '2026-12-17 08:51:54', '2026-12-17 08:51:54', '2026-12-17 08:51:54'),
	('0cc05371-41c4-4d9c-8afa-b6c9f1998d12', 'ContentViewed', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '1853f7c8-dd62-467f-b0c7-12ce7c16a617', '[]', '2026-12-18 00:11:47', '2026-12-18 00:11:48', '2026-12-18 00:11:48'),
	('0ebb8fea-afda-4011-83a3-50022146dc35', 'ContentViewed', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '61501d43-ea2a-49d4-8cd7-df081969e7c0', '[]', '2026-12-18 00:07:30', '2026-12-18 00:07:30', '2026-12-18 00:07:30'),
	('0fe79645-d91d-4dca-9183-9995d35edf04', 'ContentViewed', 1, 'account', '5', 'product', '18', 'web', 'analytics', 'web', 1, 2, '2cac9207-45df-41d3-838c-35890de553ca', '[]', '2026-12-17 01:02:45', '2026-12-17 01:02:45', '2026-12-17 01:02:45'),
	('136981c6-d507-40c0-aeef-7c5f7dfaa4d5', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '888f4764-a34f-4fe5-ae61-31cfc7e31219', '[]', '2026-12-17 09:00:31', '2026-12-17 09:00:31', '2026-12-17 09:00:31'),
	('14f64385-7f76-49e0-a516-42027e75528c', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '3305a654-b3f5-4ee9-88ba-8cc2c682b4a9', '[]', '2026-12-17 08:44:05', '2026-12-17 08:44:05', '2026-12-17 08:44:05'),
	('1a9502f7-761e-4575-a0cb-b91f8a2e0ef6', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'bd4624eb-10df-47e9-99f7-69cd93ffe509', '[]', '2026-12-17 08:48:01', '2026-12-17 08:48:01', '2026-12-17 08:48:01'),
	('1c973e90-b5ee-4c3d-a9cd-5e02a75931cc', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, 'b09753f0-2f87-4a5b-848c-58afcaa7b982', '[]', '2026-12-17 08:42:05', '2026-12-17 08:42:05', '2026-12-17 08:42:05'),
	('1e72c9ed-266e-4b55-a643-83c534721011', 'ContentViewed', 1, 'account', '5', 'product', '19', 'web', 'analytics', 'web', 1, 2, 'a6c2d33f-96cc-4887-8423-6e82d05826e5', '[]', '2026-12-17 01:06:48', '2026-12-17 01:06:48', '2026-12-17 01:06:48'),
	('28cbd777-4474-40a0-9cf1-587a0710f8bf', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '3a71bfe0-ab76-4b4b-847e-d118a83612b4', '[]', '2026-12-17 09:04:54', '2026-12-17 09:04:54', '2026-12-17 09:04:54'),
	('2c593f22-b597-419f-968d-f9b87c1d2bc1', 'ContentViewed', 1, 'account', '4', 'product', '6', 'web', 'analytics', 'web', 1, 1, 'e3fde0ee-0eef-4318-9c9e-4f72ca1400d1', '[]', '2026-12-17 08:39:03', '2026-12-17 08:39:03', '2026-12-17 08:39:03'),
	('328e377e-bf34-47bc-b23b-8b1c2f6cf519', 'ContentViewed', 1, 'account', '4', 'product', '5', 'web', 'analytics', 'web', 1, 1, '56c12562-6cb4-4036-9011-7392c237bd40', '[]', '2026-12-17 08:39:09', '2026-12-17 08:39:09', '2026-12-17 08:39:09'),
	('360ec006-3f96-446c-8a38-92e3de483722', 'ContentSaved', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '94028ec0-3dae-4a05-8656-8743a07ac702', '[]', '2026-12-18 00:07:55', '2026-12-18 00:07:55', '2026-12-18 00:07:55'),
	('367de434-73fc-42d6-9be6-fd6de7f2da61', 'CartChanged', 1, 'account', '5', 'product', '12', 'web', 'analytics', 'web', 1, 2, '0b9313b6-6c7a-4363-8834-ea0de4520804', '{"action": "add"}', '2026-12-17 00:22:49', '2026-12-17 00:22:49', '2026-12-17 00:22:49'),
	('3a516aac-5af4-4b6d-81a4-aed7641f8279', 'ContentViewed', 1, 'account', '4', 'product', '18', 'web', 'analytics', 'web', 1, 1, '0fa2f0ad-da60-4d81-869a-abb8a1090a1c', '[]', '2026-12-17 08:43:58', '2026-12-17 08:43:58', '2026-12-17 08:43:58'),
	('40feda7b-2cb1-48da-8aca-38884ac0c5fc', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '7038279e-ce88-4d0f-bc60-1801eb5061c0', '[]', '2026-12-22 09:28:17', '2026-12-22 09:28:17', '2026-12-22 09:28:17'),
	('4b29bbe0-e55e-4020-961e-154673b3afcb', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, 'af930376-696a-4d7b-b616-fa09a012363e', '{"action": "add"}', '2026-12-16 08:50:34', '2026-12-16 08:50:34', '2026-12-16 08:50:34'),
	('4ef441be-a03c-4a73-b381-e8b93442a773', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '4d3678a7-13d5-4b15-8906-990f3c724ffa', '[]', '2026-12-17 08:38:26', '2026-12-17 08:38:26', '2026-12-17 08:38:26'),
	('50fb4dd4-c9c9-418d-9175-413607523e6e', 'ContentViewed', 1, 'account', '4', 'product', '7', 'web', 'analytics', 'web', 1, 1, '0315e41d-c5f4-4012-a824-21d0b6962615', '[]', '2026-12-17 08:39:14', '2026-12-17 08:39:14', '2026-12-17 08:39:14'),
	('5218b935-121f-4b1b-8991-5de0e2f91402', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'cda008ca-1169-4380-a1fd-24389044c628', '[]', '2026-12-17 08:55:20', '2026-12-17 08:55:20', '2026-12-17 08:55:20'),
	('5a015d5f-b6da-42ef-aa97-8e1fd327c6f5', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '8db557f4-53fa-427e-8b85-afa946d4f4a6', '[]', '2026-12-17 08:38:31', '2026-12-17 08:38:31', '2026-12-17 08:38:31'),
	('5b426f36-ed64-4e8f-b11d-8b7bd3fb2a56', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, 'fd58a5ed-c65e-4199-b14e-fb0521774f78', '{"action": "add"}', '2026-12-16 08:43:27', '2026-12-16 08:43:27', '2026-12-16 08:43:27'),
	('676edc84-8039-47a1-9714-bdd3e1b87176', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '9394cf78-b21f-4868-8b27-93286c3fa982', '[]', '2026-12-18 00:06:41', '2026-12-18 00:06:41', '2026-12-18 00:06:41'),
	('73bd4d35-e6a0-421f-ad02-cb96b415ed83', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '695c74bf-810b-4c28-bd5e-e45d3c9e98fa', '[]', '2026-12-17 09:04:45', '2026-12-17 09:04:45', '2026-12-17 09:04:45'),
	('7452e631-27ac-4823-9349-94dd34d0c030', 'ContentViewed', 1, 'account', '5', 'product', '17', 'web', 'analytics', 'web', 1, 2, '0cf749ae-8078-4d98-9377-2dcfbdb452a8', '[]', '2026-12-17 01:01:19', '2026-12-17 01:01:19', '2026-12-17 01:01:19'),
	('74ecbdef-8dfc-4a84-9aea-e9b8d65c607f', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '40d2d9c0-e03a-4d65-8389-a4ee797f4a2a', '[]', '2026-12-17 09:03:29', '2026-12-17 09:03:29', '2026-12-17 09:03:29'),
	('774a351d-5d47-4327-b42e-e0fa130da412', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '07b2d3a7-6e8e-4420-a737-b098a9dd9b2b', '[]', '2026-12-17 08:43:54', '2026-12-17 08:43:54', '2026-12-17 08:43:54'),
	('7bdc135c-1c96-4e90-bd98-b76e199722d4', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, '645ff302-11c2-41da-a5bd-609700ee1b38', '{"action": "add"}', '2026-12-18 00:57:24', '2026-12-18 00:57:24', '2026-12-18 00:57:24'),
	('7d2ed61d-fe99-4591-bbdd-9c66dd767adf', 'ContentSaved', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '87dd0c3a-195a-4ccb-81cb-42c973d81d51', '[]', '2026-12-18 00:11:50', '2026-12-18 00:11:50', '2026-12-18 00:11:50'),
	('8031765a-e13d-417c-b096-5fb58b96f973', 'ContentViewed', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '35210ca7-05ae-429e-b67b-aa74e003442a', '[]', '2026-12-18 00:07:49', '2026-12-18 00:07:49', '2026-12-18 00:07:49'),
	('84a403ee-56e6-41f8-8ebf-d072417a110e', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'e2bc2d40-0b51-455c-ac20-2806414d348c', '[]', '2026-12-17 08:56:20', '2026-12-17 08:56:20', '2026-12-17 08:56:20'),
	('8b680efa-accc-4ba4-89ed-c4fc89e99656', 'CartChanged', 1, 'account', '4', 'product', '18', 'web', 'analytics', 'web', 1, 1, '6fe5f94c-1e50-482c-b851-32df67cfecdf', '{"action": "add"}', '2026-12-17 09:06:08', '2026-12-17 09:06:08', '2026-12-17 09:06:08'),
	('8bcbd00f-d0a7-42b6-b690-e6da764ab45b', 'ContentSaved', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '4f33aa0c-5b15-4f89-828f-27fb6891e45c', '[]', '2026-12-17 08:56:30', '2026-12-17 08:56:30', '2026-12-17 08:56:30'),
	('92d0a52b-8b94-402a-a3e9-ba203e1d5377', 'ContentViewed', 1, 'account', '1', 'product', '20', 'web', 'analytics', 'web', 1, NULL, '095cfc02-5915-460c-9b40-b1d894536499', '[]', '2026-12-18 00:23:20', '2026-12-18 00:23:20', '2026-12-18 00:23:20'),
	('9e151ab7-01bb-4df2-8e83-9fada8c045f9', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '9c56050c-694a-4955-9d61-ea0f4cbc5b48', '[]', '2026-12-18 00:07:14', '2026-12-18 00:07:14', '2026-12-18 00:07:14'),
	('9ed29295-533f-443b-bc91-d609d4c6acf9', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, '3b216031-0b89-4fa8-bcde-a5bf3c3d9d84', '{"action": "add"}', '2026-12-16 09:03:14', '2026-12-16 09:03:14', '2026-12-16 09:03:14'),
	('a2282e5d-e0d1-4747-85f4-245acec00a96', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, 'bf63797f-2190-4b18-97eb-ec8115199818', '{"action": "add"}', '2026-12-16 09:08:41', '2026-12-16 09:08:41', '2026-12-16 09:08:41'),
	('a3b51137-c326-4837-b7bc-13a6b8933a43', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'b6769b4f-cfa1-49bc-8b7b-9ad85d26f9eb', '[]', '2026-12-17 08:39:31', '2026-12-17 08:39:31', '2026-12-17 08:39:31'),
	('a4e0f10a-d9d0-432c-a0da-919124c7770b', 'ContentViewed', 1, 'account', '1', 'product', '20', 'web', 'analytics', 'web', 1, NULL, 'c493ea25-0838-417e-8a70-5829a8ffa78b', '[]', '2026-12-18 00:33:12', '2026-12-18 00:33:12', '2026-12-18 00:33:12'),
	('aea2192a-3931-46db-9fa9-0c7815c76dc0', 'CartChanged', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, 'b23ccd36-c75e-49ab-840b-61a9cc858951', '{"action": "add"}', '2026-12-22 09:28:31', '2026-12-22 09:28:31', '2026-12-22 09:28:31'),
	('af54b184-ce24-43ea-8b67-d3e490c1c941', 'ContentViewed', 1, 'device', 'e1f2816ed95aa027a91b9fa50f8d6139bacf0d48705dc5e20c14379c2e0dd543', 'product', '12', 'web', 'analytics', 'web', 1, 6, '6afdbf54-1215-402e-af9a-3e3a08a80197', '[]', '2026-12-22 01:03:31', '2026-12-22 01:03:31', '2026-12-22 01:03:31'),
	('bb0d9d65-caaa-41b1-a1ca-e7da3aebdb19', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '1f317789-9520-4064-a715-4dde2282ae0b', '[]', '2026-12-17 23:59:42', '2026-12-17 23:59:42', '2026-12-17 23:59:42'),
	('bd480901-0831-4925-a991-f91677e52c88', 'ContentViewed', 1, 'account', '5', 'product', '17', 'web', 'analytics', 'web', 1, 2, '142d6694-c9b3-4251-8e51-dde612b066b6', '[]', '2026-12-17 01:01:53', '2026-12-17 01:01:53', '2026-12-17 01:01:53'),
	('c1ae0392-a2ab-4d73-8bc1-0a5f34507b3c', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, '00a2f7d0-c062-4d70-9cd3-62f1f18d7d38', '[]', '2026-12-18 00:06:31', '2026-12-18 00:06:31', '2026-12-18 00:06:31'),
	('c7118e3b-fde0-4813-a104-507878ba8d78', 'CartChanged', 1, 'account', '4', 'product', '18', 'web', 'analytics', 'web', 1, 1, 'a48f155b-3fa7-4cdb-85f0-5ddfa12d2ddd', '{"action": "remove"}', '2026-12-17 09:06:13', '2026-12-17 09:06:13', '2026-12-17 09:06:13'),
	('c7203d69-d4d2-42de-b0a2-a7fd27504a25', 'ContentViewed', 1, 'account', '4', 'product', '19', 'web', 'analytics', 'web', 1, 1, 'fd9079d9-13be-489d-b355-d90f371fa008', '[]', '2026-12-17 09:05:02', '2026-12-17 09:05:02', '2026-12-17 09:05:02'),
	('cb41f269-7f60-47d8-856d-ebb91e744167', 'SearchPerformed', 1, 'device', 'd5558f207424e4ffeae6c5d13f887f9aad1a341b26f0e225ec2a87b771eb0951', NULL, NULL, 'web', 'analytics', 'web', 1, 5, '59921719-9cb0-48e2-a863-2df67d016b6c', '[]', '2026-12-22 07:30:00', '2026-12-22 07:30:00', '2026-12-22 07:30:00'),
	('d263be72-3c4d-4240-9f26-0e9d71d1517d', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, 'acb00550-6fed-4909-a887-a483a573fa16', '{"action": "add"}', '2026-12-16 07:52:26', '2026-12-16 07:52:26', '2026-12-16 07:52:26'),
	('d861e2eb-5659-4160-b06b-4a38d9e21850', 'ContentViewed', 1, 'account', '4', 'product', '20', 'web', 'analytics', 'web', 1, 1, '44d6142e-6840-49db-a566-fee47c734e26', '[]', '2026-12-17 08:39:54', '2026-12-17 08:39:54', '2026-12-17 08:39:54'),
	('debb4a8a-928b-4f5b-9d07-e509908920a7', 'ContentViewed', 1, 'account', '5', 'product', '18', 'web', 'analytics', 'web', 1, 2, '6c5e8ee8-3ae0-45fe-965b-ae7eb9d7243d', '[]', '2026-12-17 01:06:16', '2026-12-17 01:06:16', '2026-12-17 01:06:16'),
	('e044888a-da9d-47e6-8595-6400b738ea7d', 'ContentViewed', 1, 'account', '5', 'product', '19', 'web', 'analytics', 'web', 1, 2, '708793e8-2160-4249-8e17-5d50157e746f', '[]', '2026-12-17 01:09:58', '2026-12-17 01:09:58', '2026-12-17 01:09:58'),
	('e18af3c6-15d7-44e6-9ea8-ee236313b310', 'ContentViewed', 1, 'account', '5', 'product', '19', 'web', 'analytics', 'web', 1, 2, '0326198b-2693-44e1-a768-b1c73f1b765c', '[]', '2026-12-17 00:50:17', '2026-12-17 00:50:17', '2026-12-17 00:50:17'),
	('f63dc11b-4d09-423b-b915-6eccb3f4facb', 'SearchPerformed', 1, 'device', 'd5558f207424e4ffeae6c5d13f887f9aad1a341b26f0e225ec2a87b771eb0951', NULL, NULL, 'web', 'analytics', 'web', 1, 5, '240fb95e-a61d-4b1b-804c-7580a3b6c5b5', '[]', '2026-12-22 07:29:52', '2026-12-22 07:29:52', '2026-12-22 07:29:52'),
	('f948b60f-54d7-471a-b9f0-fbd917ccf7e0', 'CartChanged', 1, 'account', '4', 'product', '12', 'web', 'analytics', 'web', 1, 1, '02476629-f253-46f7-a2c2-59bb31f15e33', '{"action": "add"}', '2026-12-16 09:07:13', '2026-12-16 09:07:13', '2026-12-16 09:07:13'),
	('fd6fa9f4-4256-470d-8471-bfae7ac19dc4', 'ContentViewed', 1, 'account', '4', 'product', '17', 'web', 'analytics', 'web', 1, 1, '09731c79-b024-4272-b521-45eafe8ef82e', '[]', '2026-12-17 08:55:32', '2026-12-17 08:55:32', '2026-12-17 08:55:32');

-- Dumping structure for table clothing_web.business_event_aggregates
CREATE TABLE IF NOT EXISTS `business_event_aggregates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `metric_date` date NOT NULL,
  `event_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `source` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_count` bigint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `business_event_aggregate_unique` (`metric_date`,`event_name`,`source`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.business_event_aggregates: ~0 rows (approximately)
REPLACE INTO `business_event_aggregates` (`id`, `metric_date`, `event_name`, `source`, `event_count`, `created_at`, `updated_at`) VALUES
	(1, '2026-12-17', 'ContentViewed', 'web', 1, '2026-12-17 01:20:41', '2026-12-17 01:20:41');

-- Dumping structure for table clothing_web.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.cache: ~3 rows (approximately)
REPLACE INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-catalog:cache-version', 'i:11;', 2113282173),
	('laravel-cache-f2bf246f889d6050b9c23a6be070fa8a', 'i:1;', 1797957051),
	('laravel-cache-f2bf246f889d6050b9c23a6be070fa8a:timer', 'i:1797957051;', 1797957051);

-- Dumping structure for table clothing_web.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.cache_locks: ~1 rows (approximately)
REPLACE INTO `cache_locks` (`key`, `owner`, `expiration`) VALUES
	('laravel-cache-laravel_unique_job:App\\Jobs\\SendTelegramOrderPreparationAlert:15', 'NdIDoYD4vWR3rzHJ', 1797667076);

-- Dumping structure for table clothing_web.cart
CREATE TABLE IF NOT EXISTS `cart` (
  `cart_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`cart_id`),
  KEY `cart_user_id_foreign` (`user_id`),
  CONSTRAINT `cart_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.cart: ~0 rows (approximately)
REPLACE INTO `cart` (`cart_id`, `user_id`, `created_at`) VALUES
	(1, 2, '2026-11-22 08:49:42'),
	(2, 3, '2026-11-24 00:17:50'),
	(3, 4, '2026-12-08 01:40:53'),
	(4, 1, '2026-12-16 00:28:07'),
	(5, 5, '2026-12-17 00:20:14'),
	(6, 6, '2026-12-17 09:06:33');

-- Dumping structure for table clothing_web.cart_items
CREATE TABLE IF NOT EXISTS `cart_items` (
  `cart_item_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `variant_id` bigint unsigned DEFAULT NULL,
  `variant_key` bigint unsigned NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`cart_item_id`),
  KEY `cart_items_cart_id_foreign` (`cart_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_user_id_foreign` (`user_id`),
  KEY `cart_items_variant_id_foreign` (`variant_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`cart_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`variant_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.cart_items: ~1 rows (approximately)
REPLACE INTO `cart_items` (`cart_item_id`, `cart_id`, `product_id`, `quantity`, `user_id`, `variant_id`, `variant_key`, `updated_at`, `created_at`) VALUES
	(14, 5, 12, 1, 5, 388, 388, '2026-12-17 00:23:57', '2026-12-17 00:23:57'),
	(17, 3, 20, 2, 4, 648, 648, '2026-12-22 09:28:31', '2026-12-22 09:28:31');

-- Dumping structure for table clothing_web.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.categories: ~20 rows (approximately)
REPLACE INTO `categories` (`category_id`, `category_name`, `description`, `slug`, `gender`, `name`, `image`, `image_url`, `created_at`, `updated_at`, `is_active`) VALUES
	(2, 'Shirts', 'Shirts for men fashion.', 'men-shirts', 'men', 'Shirts', 'categories/8FUzaYIBvu0lWB3enmJJqpkjqspspCC7fszT9n84.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:07:17', 1),
	(3, 'Hoodies', 'Hoodies for men fashion.', 'men-hoodies', 'men', 'Hoodies', 'categories/twhJ8S0uOX0vmCiwDpNuBPlCHyzzxj7X8UGOj1UN.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:08:00', 1),
	(4, 'Pants', 'Pants for men fashion.', 'men-pants', 'men', 'Pants', 'categories/JWI3bFIC1G7xZ3FTkWwj5JrN5oH32ezl7uQADXrb.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:08:18', 1),
	(6, 'T-Shirts', 'T-Shirts for women fashion.', 'women-t-shirts', 'women', 'T-Shirts', 'categories/FZ2FIt2doH8dpLp79atVnitubrHTwMEMtg8wjmeR.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:08:44', 1),
	(7, 'Shirts', 'Shirts for women fashion.', 'women-shirts', 'women', 'Shirts', 'categories/z7qCELTTan9mqcAFUdv6M8ke00KBLTdaeu79Lm5W.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:09:04', 1),
	(8, 'Hoodies', 'Hoodies for women fashion.', 'women-hoodies', 'women', 'Hoodies', 'categories/TLcZQJNB46JRwxPcLiT6s1gINFdotd3YjTELnMd3.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:09:21', 1),
	(9, 'Pants', 'Pants for women fashion.', 'women-pants', 'women', 'Pants', 'categories/HdpRHZQAjVwCdzlnoYptLdymw1g69b1WlRdSMrJN.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:09:52', 1),
	(10, 'Sportswear', 'Sportswear for women fashion.', 'women-sportswear', 'women', 'Sportswear', 'categories/eEK6En1eYn2wI859bSTcPR5c6e3u0WXLAPC2B7QD.png', NULL, '2026-11-19 09:23:49', '2026-12-21 00:10:15', 1),
	(11, 'Jackets', 'Jackets for men fashion.', 'men-jackets', 'men', 'Jackets', 'categories/gzAyk5g0L13cTgbpiaXyY81AELVTKBmViz3eFbz7.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:06:25', 1),
	(12, 'Jeans', 'Jeans for men fashion.', 'men-jeans', 'men', 'Jeans', 'categories/0zfEZc8EJEEupANDHqdLpcdUPxwptHYxoSD2Fufd.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:06:42', 1),
	(13, 'Shorts', 'Shorts for men fashion.', 'men-shorts', 'men', 'Shorts', 'categories/dJ88KuaRz01DQ3Ft18Ljo4LroDOmPIuBGWqH70Ao.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:07:02', 1),
	(14, 'Sweaters', 'Sweaters for men fashion.', 'men-sweaters', 'men', 'Sweaters', 'categories/fF4GILljb220Ej7def0tOIy6XcrrEnqKjUE5j7Ie.png', NULL, '2026-11-19 09:44:07', '2026-12-16 01:56:52', 1),
	(15, 'Accessories', 'Accessories for men fashion.', 'men-accessories', 'men', 'Accessories', 'categories/8BlPMtzVJMPbjAa0IqTWnQTipucFIeabjqvMbW0Q.png', NULL, '2026-11-19 09:44:07', '2026-12-16 01:57:08', 1),
	(16, 'Dresses', 'Dresses for women fashion.', 'women-dresses', 'women', 'Dresses', 'categories/x0rBcLrFi0r2f627ljfOfbQtOSNB5oB6TKaTHZVA.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:05:29', 1),
	(17, 'Skirts', 'Skirts for women fashion.', 'women-skirts', 'women', 'Skirts', 'categories/tU8uJ2NjWlyORqtTEOxZMbVArgsMSJBiNUVHsvQ8.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:04:13', 1),
	(18, 'Jackets', 'Jackets for women fashion.', 'women-jackets', 'women', 'Jackets', 'categories/wlqIj3osY1PokNC5Ot7lgZRdpIdDKwQWRnkYbR4P.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:04:45', 1),
	(19, 'Jeans', 'Jeans for women fashion.', 'women-jeans', 'women', 'Jeans', 'categories/nAAFQ4bRDfJpZWEeuvUSmeKXSuFcZoBeHUC6spaR.png', NULL, '2026-11-19 09:44:07', '2026-12-21 00:05:53', 1),
	(20, 'Accessories', 'Accessories for women fashion.', 'women-accessories', 'women', 'Accessories', 'categories/iEvGWvSmNMcwTgD09HtQgaMjFj8Pk3rJAiN6YdIK.png', NULL, '2026-11-19 09:44:07', '2026-12-16 23:51:29', 1);

-- Dumping structure for table clothing_web.chat_messages
CREATE TABLE IF NOT EXISTS `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `sender_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_sender_id_foreign` (`sender_id`),
  KEY `chat_messages_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `chat_messages_user_id_sender_role_is_read_index` (`user_id`,`sender_role`,`is_read`),
  KEY `chat_messages_sender_role_is_read_index` (`sender_role`,`is_read`),
  CONSTRAINT `chat_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `chat_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.chat_messages: ~0 rows (approximately)

-- Dumping structure for table clothing_web.client_sync_operations
CREATE TABLE IF NOT EXISTS `client_sync_operations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `operation_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `result` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_sync_operations_user_id_operation_id_unique` (`user_id`,`operation_id`),
  CONSTRAINT `client_sync_operations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.client_sync_operations: ~0 rows (approximately)

-- Dumping structure for table clothing_web.consent_preferences
CREATE TABLE IF NOT EXISTS `consent_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subject_type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `granted` tinyint(1) NOT NULL DEFAULT '0',
  `policy_version` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consented_at` timestamp NULL DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consent_subject_purpose_channel_unique` (`subject_type`,`subject_id`,`purpose`,`channel`),
  KEY `consent_preferences_purpose_channel_granted_index` (`purpose`,`channel`,`granted`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.consent_preferences: ~4 rows (approximately)
REPLACE INTO `consent_preferences` (`id`, `subject_type`, `subject_id`, `purpose`, `channel`, `granted`, `policy_version`, `consented_at`, `revoked_at`, `created_at`, `updated_at`) VALUES
	(1, 'account', '4', 'analytics', 'web', 1, '1', '2026-12-16 07:23:58', NULL, '2026-12-16 07:23:58', '2026-12-16 07:23:58'),
	(2, 'account', '5', 'analytics', 'web', 1, '1', '2026-12-17 00:22:11', NULL, '2026-12-17 00:22:11', '2026-12-17 00:22:11'),
	(3, 'device', '0eb13c7052bda25e50dae286615d7fe7e3b25420cfdabcb38dab378ae2dad863', 'analytics', 'web', 1, '1', '2026-12-17 00:28:25', NULL, '2026-12-17 00:28:25', '2026-12-17 00:28:25'),
	(4, 'device', 'f603aa30de09a871ffd8b7cc3bd1767a24725ee81c825f4f83b226158de44794', 'analytics', 'web', 0, '1', NULL, '2026-12-17 00:28:46', '2026-12-17 00:28:28', '2026-12-17 00:28:46'),
	(5, 'device', 'd5558f207424e4ffeae6c5d13f887f9aad1a341b26f0e225ec2a87b771eb0951', 'analytics', 'web', 1, '1', '2026-12-17 01:43:09', NULL, '2026-12-17 01:43:09', '2026-12-17 01:43:09'),
	(6, 'device', 'e1f2816ed95aa027a91b9fa50f8d6139bacf0d48705dc5e20c14379c2e0dd543', 'analytics', 'web', 1, '1', '2026-12-21 07:16:51', NULL, '2026-12-21 07:16:51', '2026-12-21 07:16:51');

-- Dumping structure for table clothing_web.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `contact_message_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`contact_message_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.contact_messages: ~0 rows (approximately)

-- Dumping structure for table clothing_web.coupons
CREATE TABLE IF NOT EXISTS `coupons` (
  `coupon_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_percentage` decimal(8,2) NOT NULL,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `max_uses` int unsigned DEFAULT NULL,
  `used_count` int unsigned NOT NULL DEFAULT '0',
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`coupon_id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.coupons: ~0 rows (approximately)

-- Dumping structure for table clothing_web.creator_campaigns
CREATE TABLE IF NOT EXISTS `creator_campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `creator_profile_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brief` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `terms` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `disclosure_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `attribution_window_days` tinyint unsigned NOT NULL DEFAULT '30',
  `reward_type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `reward_value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `hold_days` smallint unsigned NOT NULL DEFAULT '30',
  `holdout_percent` tinyint unsigned NOT NULL DEFAULT '0',
  `terms_accepted_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `creator_campaigns_creator_profile_id_foreign` (`creator_profile_id`),
  KEY `creator_campaigns_created_by_foreign` (`created_by`),
  KEY `creator_campaigns_approved_by_foreign` (`approved_by`),
  KEY `creator_campaigns_status_starts_at_ends_at_index` (`status`,`starts_at`,`ends_at`),
  CONSTRAINT `creator_campaigns_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `creator_campaigns_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  CONSTRAINT `creator_campaigns_creator_profile_id_foreign` FOREIGN KEY (`creator_profile_id`) REFERENCES `creator_profiles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.creator_campaigns: ~0 rows (approximately)

-- Dumping structure for table clothing_web.creator_follows
CREATE TABLE IF NOT EXISTS `creator_follows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `creator_profile_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `creator_follow_unique` (`user_id`,`creator_profile_id`),
  KEY `creator_follows_creator_profile_id_foreign` (`creator_profile_id`),
  CONSTRAINT `creator_follows_creator_profile_id_foreign` FOREIGN KEY (`creator_profile_id`) REFERENCES `creator_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `creator_follows_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.creator_follows: ~0 rows (approximately)

-- Dumping structure for table clothing_web.creator_profiles
CREATE TABLE IF NOT EXISTS `creator_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `public_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `social_handle` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `disclosure_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `terms_version` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `terms_accepted_at` timestamp NOT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending_review',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `review_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `creator_profiles_user_id_unique` (`user_id`),
  KEY `creator_profiles_reviewed_by_foreign` (`reviewed_by`),
  KEY `creator_profiles_status_created_at_index` (`status`,`created_at`),
  CONSTRAINT `creator_profiles_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `creator_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.creator_profiles: ~0 rows (approximately)

-- Dumping structure for table clothing_web.creator_rewards
CREATE TABLE IF NOT EXISTS `creator_rewards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referral_attribution_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `creator_profile_id` bigint unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'held',
  `eligible_at` timestamp NULL DEFAULT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `reversed_at` timestamp NULL DEFAULT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `creator_rewards_referral_attribution_id_unique` (`referral_attribution_id`),
  UNIQUE KEY `creator_rewards_order_id_unique` (`order_id`),
  KEY `creator_rewards_creator_profile_id_foreign` (`creator_profile_id`),
  KEY `creator_rewards_status_eligible_at_index` (`status`,`eligible_at`),
  CONSTRAINT `creator_rewards_creator_profile_id_foreign` FOREIGN KEY (`creator_profile_id`) REFERENCES `creator_profiles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `creator_rewards_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE RESTRICT,
  CONSTRAINT `creator_rewards_referral_attribution_id_foreign` FOREIGN KEY (`referral_attribution_id`) REFERENCES `referral_attributions` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.creator_rewards: ~0 rows (approximately)

-- Dumping structure for table clothing_web.custom_clothing_requests
CREATE TABLE IF NOT EXISTS `custom_clothing_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requested_delivery_at` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `custom_clothing_requests_user_id_foreign` (`user_id`),
  CONSTRAINT `custom_clothing_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.custom_clothing_requests: ~0 rows (approximately)

-- Dumping structure for table clothing_web.deliveries
CREATE TABLE IF NOT EXISTS `deliveries` (
  `delivery_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `driver_id` bigint unsigned NOT NULL,
  `pickup_time` timestamp NULL DEFAULT NULL,
  `delivery_time` timestamp NULL DEFAULT NULL,
  `delivery_status` enum('assigned','picking_up','delivering','delivered','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assigned',
  `notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`delivery_id`),
  KEY `deliveries_order_id_foreign` (`order_id`),
  KEY `deliveries_driver_id_foreign` (`driver_id`),
  CONSTRAINT `deliveries_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.deliveries: ~0 rows (approximately)

-- Dumping structure for table clothing_web.delivery_exceptions
CREATE TABLE IF NOT EXISTS `delivery_exceptions` (
  `delivery_exception_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `refund_request_id` bigint unsigned DEFAULT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `priority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `description` text COLLATE utf8mb4_unicode_ci,
  `resolution_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `resolution_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qc_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `resolved_by` bigint unsigned DEFAULT NULL,
  `idempotency_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refund_amount` decimal(10,2) DEFAULT NULL,
  `replacement_quantity` int unsigned NOT NULL DEFAULT '0',
  `restocked_quantity` int unsigned NOT NULL DEFAULT '0',
  `approved_at` timestamp NULL DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `replacement_tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`delivery_exception_id`),
  UNIQUE KEY `delivery_exceptions_idempotency_key_unique` (`idempotency_key`),
  KEY `delivery_exceptions_refund_request_id_foreign` (`refund_request_id`),
  KEY `delivery_exceptions_approved_by_foreign` (`approved_by`),
  KEY `delivery_exceptions_resolved_by_foreign` (`resolved_by`),
  KEY `delivery_exceptions_order_id_status_index` (`order_id`,`status`),
  KEY `delivery_exceptions_reason_priority_index` (`reason`,`priority`),
  CONSTRAINT `delivery_exceptions_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_exceptions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `delivery_exceptions_refund_request_id_foreign` FOREIGN KEY (`refund_request_id`) REFERENCES `refund_requests` (`id`) ON DELETE SET NULL,
  CONSTRAINT `delivery_exceptions_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.delivery_exceptions: ~0 rows (approximately)

-- Dumping structure for table clothing_web.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.failed_jobs: ~7 rows (approximately)
REPLACE INTO `failed_jobs` (`id`, `uuid`, `connection`, `queue`, `payload`, `exception`, `failed_at`) VALUES
	(1, 'ef85f6ac-b9b3-48d7-800e-10f1a87a7c03', 'database', 'default', '{"uuid":"ef85f6ac-b9b3-48d7-800e-10f1a87a7c03","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":5:{s:7:\\"eventId\\";s:36:\\"dea04b74-9525-446d-9ae7-11fdcc9ef372\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:12;}s:10:\\"occurredAt\\";s:27:\\"2026-11-19T16:24:18.616704Z\\";}","batchId":null},"createdAt":1795105458,"delay":null}', 'Error: Typed property App\\Jobs\\RecordBusinessEvent::$sessionId must not be accessed before initialization in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\RecordBusinessEvent.php:47\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RecordBusinessEvent->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\RecordBusinessEvent))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RecordBusinessEvent), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\RecordBusinessEvent))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RecordBusinessEvent))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:48:12'),
	(2, '76feb5c8-6365-4a81-8816-ac9894be0278', 'database', 'default', '{"uuid":"76feb5c8-6365-4a81-8816-ac9894be0278","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":5:{s:7:\\"eventId\\";s:36:\\"6933503d-d81f-4754-a750-44f0eafab644\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-11-19T16:26:45.370694Z\\";}","batchId":null},"createdAt":1795105605,"delay":null}', 'Error: Typed property App\\Jobs\\RecordBusinessEvent::$sessionId must not be accessed before initialization in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\RecordBusinessEvent.php:47\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RecordBusinessEvent->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\RecordBusinessEvent))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RecordBusinessEvent), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\RecordBusinessEvent))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RecordBusinessEvent))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:48:12'),
	(3, '7e4d1b0d-0fa6-4d57-8885-21e541c26961', 'database', 'default', '{"uuid":"7e4d1b0d-0fa6-4d57-8885-21e541c26961","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":5:{s:7:\\"eventId\\";s:36:\\"31171ae2-4603-4dc4-b217-652fb148f924\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-11-19T16:33:28.236693Z\\";}","batchId":null},"createdAt":1795106008,"delay":null}', 'Error: Typed property App\\Jobs\\RecordBusinessEvent::$sessionId must not be accessed before initialization in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\RecordBusinessEvent.php:47\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RecordBusinessEvent->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\RecordBusinessEvent))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RecordBusinessEvent), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\RecordBusinessEvent))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RecordBusinessEvent))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:48:12'),
	(4, '71b7c94f-c404-4322-bbd0-095014a3c465', 'database', 'default', '{"uuid":"71b7c94f-c404-4322-bbd0-095014a3c465","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":5:{s:7:\\"eventId\\";s:36:\\"6e2d51e8-7f4c-4018-83df-444984e07f29\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:20;s:8:\\"quantity\\";i:1;}s:10:\\"occurredAt\\";s:27:\\"2026-11-19T16:33:48.232832Z\\";}","batchId":null},"createdAt":1795106028,"delay":null}', 'Error: Typed property App\\Jobs\\RecordBusinessEvent::$sessionId must not be accessed before initialization in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\RecordBusinessEvent.php:47\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RecordBusinessEvent->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\RecordBusinessEvent))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RecordBusinessEvent), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\RecordBusinessEvent))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RecordBusinessEvent))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:48:12'),
	(5, 'a7f4fc6f-e4eb-49e8-9523-48f0aa19ac09', 'database', 'default', '{"uuid":"a7f4fc6f-e4eb-49e8-9523-48f0aa19ac09","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":5:{s:7:\\"eventId\\";s:36:\\"4dfb4e52-5eab-4d9b-ba78-318bcc02c3e5\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:20;s:8:\\"quantity\\";i:1;}s:10:\\"occurredAt\\";s:27:\\"2026-11-19T16:33:49.968495Z\\";}","batchId":null},"createdAt":1795106029,"delay":null}', 'Error: Typed property App\\Jobs\\RecordBusinessEvent::$sessionId must not be accessed before initialization in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\RecordBusinessEvent.php:47\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\RecordBusinessEvent->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\RecordBusinessEvent))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\RecordBusinessEvent), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\RecordBusinessEvent))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\RecordBusinessEvent))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\RecordBusinessEvent))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:48:12'),
	(6, '2d0a7de8-0b14-4457-9c19-1d7f14a2afed', 'database', 'default', '{"uuid":"2d0a7de8-0b14-4457-9c19-1d7f14a2afed","displayName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"5,15,30,60","timeout":10,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","command":"O:42:\\"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert\\":2:{s:7:\\"orderId\\";i:11;s:15:\\"uniqueLockOwner\\";s:16:\\"8n00exLdSpIhwdiW\\";}","batchId":null},"createdAt":1797435860,"illuminate:log:context":{"data":[],"hidden":{"laravel_unique_job_cache_store":"s:8:\\"database\\";","laravel_unique_job_key":"s:64:\\"laravel_unique_job:App\\\\Jobs\\\\SendTelegramOrderPreparationAlert:11\\";","laravel_unique_job_lock_owner":"s:16:\\"8n00exLdSpIhwdiW\\";"}},"delay":null}', 'RuntimeException: Telegram order preparation notification delivery failed. in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\SendTelegramOrderPreparationAlert.php:78\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\SendTelegramOrderPreparationAlert->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\SendTelegramOrderPreparationAlert), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:49:13'),
	(7, 'dbc3dbd9-186c-4ff8-82f9-cebcadf71c13', 'database', 'default', '{"uuid":"dbc3dbd9-186c-4ff8-82f9-cebcadf71c13","displayName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"5,15,30,60","timeout":10,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","command":"O:42:\\"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert\\":2:{s:7:\\"orderId\\";i:12;s:15:\\"uniqueLockOwner\\";s:16:\\"BfZrue0RWryEwIVK\\";}","batchId":null},"createdAt":1797436272,"illuminate:log:context":{"data":[],"hidden":{"laravel_unique_job_cache_store":"s:8:\\"database\\";","laravel_unique_job_key":"s:64:\\"laravel_unique_job:App\\\\Jobs\\\\SendTelegramOrderPreparationAlert:12\\";","laravel_unique_job_lock_owner":"s:16:\\"BfZrue0RWryEwIVK\\";"}},"delay":null}', 'RuntimeException: Telegram order preparation notification delivery failed. in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\SendTelegramOrderPreparationAlert.php:78\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\SendTelegramOrderPreparationAlert->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\SendTelegramOrderPreparationAlert), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 08:53:09'),
	(8, 'fc2de094-d1ec-4492-b623-984fc0428349', 'database', 'default', '{"uuid":"fc2de094-d1ec-4492-b623-984fc0428349","displayName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"5,15,30,60","timeout":10,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","command":"O:42:\\"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert\\":2:{s:7:\\"orderId\\";i:13;s:15:\\"uniqueLockOwner\\";s:16:\\"jskItnmVX0YWXyGg\\";}","batchId":null},"createdAt":1797437025,"illuminate:log:context":{"data":[],"hidden":{"laravel_unique_job_cache_store":"s:8:\\"database\\";","laravel_unique_job_key":"s:64:\\"laravel_unique_job:App\\\\Jobs\\\\SendTelegramOrderPreparationAlert:13\\";","laravel_unique_job_lock_owner":"s:16:\\"jskItnmVX0YWXyGg\\";"}},"delay":null}', 'RuntimeException: Telegram order preparation notification delivery failed. in D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\app\\Jobs\\SendTelegramOrderPreparationAlert.php:78\nStack trace:\n#0 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): App\\Jobs\\SendTelegramOrderPreparationAlert->handle()\n#1 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#2 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#3 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#4 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#5 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(136): Illuminate\\Container\\Container->call(Array)\n#6 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Bus\\Dispatcher->{closure:Illuminate\\Bus\\Dispatcher::dispatchNow():133}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#7 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#8 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Bus\\Dispatcher.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#9 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(159): Illuminate\\Bus\\Dispatcher->dispatchNow(Object(App\\Jobs\\SendTelegramOrderPreparationAlert), false)\n#10 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(180): Illuminate\\Queue\\CallQueuedHandler->{closure:Illuminate\\Queue\\CallQueuedHandler::dispatchThroughMiddleware():148}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#11 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(137): Illuminate\\Pipeline\\Pipeline->{closure:Illuminate\\Pipeline\\Pipeline::prepareDestination():178}(Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#12 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(148): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#13 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\CallQueuedHandler.php(86): Illuminate\\Queue\\CallQueuedHandler->dispatchThroughMiddleware(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(App\\Jobs\\SendTelegramOrderPreparationAlert))\n#14 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Jobs\\Job.php(102): Illuminate\\Queue\\CallQueuedHandler->call(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Array)\n#15 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(639): Illuminate\\Queue\\Jobs\\Job->fire()\n#16 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(580): Illuminate\\Queue\\Worker->process(\'database\', Object(Illuminate\\Queue\\Jobs\\DatabaseJob), Object(Illuminate\\Queue\\WorkerOptions))\n#17 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Worker.php(289): Illuminate\\Queue\\Worker->runJob(Object(Illuminate\\Queue\\Jobs\\DatabaseJob), \'database\', Object(Illuminate\\Queue\\WorkerOptions))\n#18 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(152): Illuminate\\Queue\\Worker->daemon(\'database\', \'default\', Object(Illuminate\\Queue\\WorkerOptions))\n#19 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Queue\\Console\\WorkCommand.php(135): Illuminate\\Queue\\Console\\WorkCommand->runWorker(\'database\', \'default\')\n#20 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(36): Illuminate\\Queue\\Console\\WorkCommand->handle()\n#21 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Util.php(43): Illuminate\\Container\\BoundMethod::{closure:Illuminate\\Container\\BoundMethod::call():35}()\n#22 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(96): Illuminate\\Container\\Util::unwrapIfClosure(Object(Closure))\n#23 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\BoundMethod.php(35): Illuminate\\Container\\BoundMethod::callBoundMethod(Object(Illuminate\\Foundation\\Application), Array, Object(Closure))\n#24 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Container\\Container.php(803): Illuminate\\Container\\BoundMethod::call(Object(Illuminate\\Foundation\\Application), Array, Array, NULL)\n#25 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(292): Illuminate\\Container\\Container->call(Array)\n#26 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Command\\Command.php(285): Illuminate\\Console\\Command->execute(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#27 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Console\\Command.php(261): Symfony\\Component\\Console\\Command\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Illuminate\\Console\\OutputStyle))\n#28 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(1154): Illuminate\\Console\\Command->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#29 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(380): Symfony\\Component\\Console\\Application->doRunCommand(Object(Illuminate\\Queue\\Console\\WorkCommand), Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#30 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\symfony\\console\\Application.php(219): Symfony\\Component\\Console\\Application->doRun(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#31 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Console\\Kernel.php(205): Symfony\\Component\\Console\\Application->run(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#32 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Application.php(1243): Illuminate\\Foundation\\Console\\Kernel->handle(Object(Symfony\\Component\\Console\\Input\\ArgvInput), Object(Symfony\\Component\\Console\\Output\\ConsoleOutput))\n#33 D:\\Rean\\ReanY4S1\\E-commerce\\ASS\\Project\\clothing_web\\artisan(16): Illuminate\\Foundation\\Application->handleCommand(Object(Symfony\\Component\\Console\\Input\\ArgvInput))\n#34 {main}', '2026-12-16 09:05:42');

-- Dumping structure for table clothing_web.fulfillment_events
CREATE TABLE IF NOT EXISTS `fulfillment_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `payload` json NOT NULL,
  `dispatched_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fulfillment_events_event_id_unique` (`event_id`),
  KEY `fulfillment_events_order_id_foreign` (`order_id`),
  CONSTRAINT `fulfillment_events_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.fulfillment_events: ~4 rows (approximately)
REPLACE INTO `fulfillment_events` (`id`, `event_id`, `order_id`, `payload`, `dispatched_at`, `created_at`, `updated_at`) VALUES
	(1, 'ab65f046-5984-4a8f-b8b7-56f4a133a7f2', 1, '{"items": [{"quantity": 2, "product_id": 19, "variant_id": 244}, {"quantity": 3, "product_id": 20, "variant_id": 259}], "transaction_id": "5299511e-d874-48c4-ac0b-f677a48093b6"}', '2026-12-16 08:47:17', '2026-12-16 08:47:17', '2026-12-16 08:47:17'),
	(2, '61ca114b-5efe-4bb6-938d-b5f672de4372', 3, '{"items": [{"quantity": 1, "product_id": 12, "variant_id": null}], "transaction_id": "f0a5c891-25df-4b51-960c-2791e1900f5c"}', '2026-12-16 08:47:17', '2026-12-16 08:47:17', '2026-12-16 08:47:17'),
	(3, 'bc7c2634-45a9-4138-82e5-bb8c7c699ce4', 4, '{"items": [{"quantity": 1, "product_id": 12, "variant_id": null}], "transaction_id": "523e5a5b-ba08-45c7-82f8-6341ef946b0b"}', '2026-12-16 08:47:17', '2026-12-16 08:47:17', '2026-12-16 08:47:17'),
	(4, 'aa3409c9-d880-459f-b08e-4ea752176e81', 6, '{"items": [{"quantity": 1, "product_id": 12, "variant_id": null}], "transaction_id": "9f2a9f37-583e-4788-a4d8-4a2b470e9fc9"}', '2026-12-16 08:47:17', '2026-12-16 08:47:17', '2026-12-16 08:47:17');

-- Dumping structure for table clothing_web.growth_assignments
CREATE TABLE IF NOT EXISTS `growth_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `campaign_type` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campaign_id` bigint unsigned NOT NULL,
  `subject_type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group_name` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assigned_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `growth_assignment_subject_unique` (`campaign_type`,`campaign_id`,`subject_type`,`subject_id`),
  KEY `growth_assignments_campaign_type_campaign_id_group_name_index` (`campaign_type`,`campaign_id`,`group_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.growth_assignments: ~0 rows (approximately)

-- Dumping structure for table clothing_web.growth_assignment_outcomes
CREATE TABLE IF NOT EXISTS `growth_assignment_outcomes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `growth_assignment_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `growth_assignment_order_unique` (`growth_assignment_id`,`order_id`),
  KEY `growth_assignment_outcomes_order_id_completed_at_index` (`order_id`,`completed_at`),
  CONSTRAINT `growth_assignment_outcomes_growth_assignment_id_foreign` FOREIGN KEY (`growth_assignment_id`) REFERENCES `growth_assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `growth_assignment_outcomes_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.growth_assignment_outcomes: ~0 rows (approximately)

-- Dumping structure for table clothing_web.growth_request_metrics
CREATE TABLE IF NOT EXISTS `growth_request_metrics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `metric_date` date NOT NULL,
  `route_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_class` smallint unsigned NOT NULL,
  `request_count` bigint unsigned NOT NULL DEFAULT '0',
  `error_count` bigint unsigned NOT NULL DEFAULT '0',
  `total_latency_ms` bigint unsigned NOT NULL DEFAULT '0',
  `max_latency_ms` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `growth_request_metric_unique` (`metric_date`,`route_name`,`status_class`),
  KEY `growth_request_metrics_metric_date_index` (`metric_date`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.growth_request_metrics: ~8 rows (approximately)
REPLACE INTO `growth_request_metrics` (`id`, `metric_date`, `route_name`, `status_class`, `request_count`, `error_count`, `total_latency_ms`, `max_latency_ms`, `created_at`, `updated_at`) VALUES
	(1, '2026-12-16', 'admin/growth/creators', 200, 1, 0, 23, 23, '2026-12-16 07:24:36', '2026-12-16 07:24:36'),
	(2, '2026-12-17', 'creators', 200, 1, 0, 77, 77, '2026-12-17 00:21:50', '2026-12-17 00:21:50'),
	(3, '2026-12-18', 'creators', 200, 1, 0, 48, 48, '2026-12-18 00:12:27', '2026-12-18 00:12:27'),
	(4, '2026-12-18', 'creator/application', 200, 1, 0, 36, 36, '2026-12-18 00:12:31', '2026-12-18 00:12:31'),
	(5, '2026-12-18', 'admin/growth', 200, 1, 0, 45, 45, '2026-12-18 00:22:13', '2026-12-18 00:22:13'),
	(6, '2026-12-21', 'offers/local', 200, 1, 0, 29, 29, '2026-12-21 00:22:06', '2026-12-21 00:22:06'),
	(7, '2026-12-22', 'admin/growth', 200, 1, 0, 255, 255, '2026-12-22 00:10:09', '2026-12-22 00:10:09'),
	(8, '2026-12-22', 'admin/growth/local-offers', 200, 1, 0, 69, 69, '2026-12-22 00:10:32', '2026-12-22 00:10:32');

-- Dumping structure for table clothing_web.inventory_reservations
CREATE TABLE IF NOT EXISTS `inventory_reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `order_item_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `variant_id` bigint unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL,
  `expires_at` timestamp NOT NULL,
  `released_at` timestamp NULL DEFAULT NULL,
  `committed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inventory_reservations_order_item_id_unique` (`order_item_id`),
  KEY `inventory_reservations_order_id_foreign` (`order_id`),
  KEY `inventory_reservations_product_id_foreign` (`product_id`),
  KEY `inventory_reservations_variant_id_foreign` (`variant_id`),
  CONSTRAINT `inventory_reservations_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_reservations_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`order_item_id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_reservations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `inventory_reservations_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`variant_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.inventory_reservations: ~12 rows (approximately)
REPLACE INTO `inventory_reservations` (`id`, `order_id`, `order_item_id`, `product_id`, `variant_id`, `quantity`, `expires_at`, `released_at`, `committed_at`, `created_at`, `updated_at`) VALUES
	(2, 1, 2, 20, NULL, 3, '2026-11-22 00:38:13', NULL, '2026-12-16 08:47:15', '2026-11-21 23:38:13', '2026-12-16 08:47:15'),
	(4, 3, 4, 12, NULL, 1, '2026-11-22 02:55:42', NULL, '2026-12-16 08:47:16', '2026-11-22 01:55:42', '2026-12-16 08:47:16'),
	(5, 4, 5, 12, NULL, 1, '2026-11-22 03:38:55', NULL, '2026-12-16 08:47:16', '2026-11-22 02:38:55', '2026-12-16 08:47:16'),
	(6, 5, 6, 12, NULL, 1, '2026-11-22 23:58:08', NULL, NULL, '2026-11-22 22:58:08', '2026-11-22 22:58:08'),
	(7, 6, 7, 12, NULL, 1, '2026-11-22 23:59:10', NULL, '2026-12-16 08:47:16', '2026-11-22 22:59:10', '2026-12-16 08:47:16'),
	(8, 7, 8, 12, NULL, 1, '2026-11-22 23:59:42', NULL, NULL, '2026-11-22 22:59:42', '2026-11-22 22:59:42'),
	(9, 8, 9, 12, NULL, 1, '2026-12-01 02:21:49', NULL, NULL, '2026-12-01 01:21:49', '2026-12-01 01:21:49'),
	(11, 10, 11, 12, NULL, 1, '2026-12-16 08:54:11', NULL, NULL, '2026-12-16 07:54:11', '2026-12-16 07:54:11'),
	(12, 11, 12, 12, NULL, 1, '2026-12-16 09:44:20', NULL, NULL, '2026-12-16 08:44:20', '2026-12-16 08:44:20'),
	(13, 12, 13, 12, NULL, 1, '2026-12-16 09:51:12', NULL, NULL, '2026-12-16 08:51:12', '2026-12-16 08:51:12'),
	(14, 13, 14, 12, NULL, 1, '2026-12-16 10:03:45', NULL, NULL, '2026-12-16 09:03:45', '2026-12-16 09:03:45'),
	(15, 14, 15, 12, NULL, 1, '2026-12-16 10:07:41', NULL, NULL, '2026-12-16 09:07:41', '2026-12-16 09:07:41');

-- Dumping structure for table clothing_web.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=158 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.jobs: ~47 rows (approximately)
REPLACE INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
	(108, 'default', '{"uuid":"50afe92c-06bb-4161-ac34-c060f3ff6545","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"386e279e-0340-4b1e-9ff5-5c3c9d3feb98\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:12;s:8:\\"quantity\\";i:1;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T07:22:49.771525Z\\";s:9:\\"sessionId\\";s:40:\\"qKJKdOrMsj6ek0yOnQjlWOVdbAe6RoQmjDEuwzeU\\";}","batchId":null},"createdAt":1797492169,"delay":null}', 0, NULL, 1797492169, 1797492169),
	(109, 'default', '{"uuid":"62726b95-ef21-49ed-8713-871aed060753","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"1ab7f9e1-4133-49c9-8b8e-36213003c77d\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T07:50:18.001749Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797493818,"delay":null}', 0, NULL, 1797493818, 1797493818),
	(110, 'default', '{"uuid":"3c9b2f6b-3597-4461-ab9c-14ec100c35fa","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"23298d44-f5c6-4a26-b500-5e9a8fd56fe2\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:01:19.611252Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494479,"delay":null}', 0, NULL, 1797494479, 1797494479),
	(111, 'default', '{"uuid":"e0ca5a6c-62fa-41bc-8906-9271ba9583c2","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"90b80d6b-edda-43e4-9e72-8dfb5997f9e3\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:01:53.475586Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494513,"delay":null}', 0, NULL, 1797494513, 1797494513),
	(112, 'default', '{"uuid":"5b29d8f0-a1d9-4b87-be46-44257b67c955","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"03094ed2-2a26-4928-a78b-ffa323b3e774\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:18;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:02:45.531719Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494565,"delay":null}', 0, NULL, 1797494565, 1797494565),
	(113, 'default', '{"uuid":"e81776a2-91de-4216-8c23-e7d90765d4c2","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"016050d5-647c-447f-bdf7-fd33159c1fdc\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:18;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:06:16.965531Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494776,"delay":null}', 0, NULL, 1797494776, 1797494776),
	(114, 'default', '{"uuid":"57b1631e-531d-4b17-88f6-a81c84f57949","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"14a960bf-e16f-44d7-8882-3377298ce75d\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:06:48.389883Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494808,"delay":null}', 0, NULL, 1797494808, 1797494808),
	(115, 'default', '{"uuid":"17ef7eab-302a-4ec4-955c-955d7a26ec59","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"d48d5cb9-f7c0-433c-bd6a-e37be01f3e83\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:5;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T08:09:58.266707Z\\";s:9:\\"sessionId\\";s:40:\\"cnsjlPkLcgB4MsfcVfm01UgItBPJRpUHf9uPDyEN\\";}","batchId":null},"createdAt":1797494998,"delay":null}', 0, NULL, 1797494998, 1797494998),
	(116, 'default', '{"uuid":"041e7f6a-c2d4-4304-a136-c0c1c426ddd9","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"250f1d55-9480-447c-92a5-d92b872af19b\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:38:26.761334Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521906,"delay":null}', 0, NULL, 1797521906, 1797521906),
	(117, 'default', '{"uuid":"756c5f2f-9176-4c1d-9ab1-ec11d04a31bc","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"9edd8e7e-4321-46f5-8755-015561a9f721\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:38:31.917523Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521911,"delay":null}', 0, NULL, 1797521911, 1797521911),
	(118, 'default', '{"uuid":"b0969713-7590-4073-8bb6-f15db57dbd1d","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"b3c92fe4-08c7-45e2-bde6-e3a3edd69df3\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:6;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:39:03.954709Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521943,"delay":null}', 0, NULL, 1797521943, 1797521943),
	(119, 'default', '{"uuid":"8c3db256-e34b-440e-b344-010ad4753559","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"4871b9d3-d4b9-4296-abea-30db1bca1251\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:5;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:39:09.323663Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521949,"delay":null}', 0, NULL, 1797521949, 1797521949),
	(120, 'default', '{"uuid":"b04cdc3d-b662-4193-ac78-82311e7f1c77","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"0b8eadb1-22d4-4283-8af4-f635e8fb4f4f\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:7;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:39:14.797831Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521954,"delay":null}', 0, NULL, 1797521954, 1797521954),
	(121, 'default', '{"uuid":"111bcc0d-61fd-4649-b5af-48504f286239","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"3aa13366-f086-4c95-bc9a-c5deb87761af\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:39:31.535134Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521971,"delay":null}', 0, NULL, 1797521971, 1797521971),
	(122, 'default', '{"uuid":"37c989d9-e358-4b41-b801-fbcf51234b89","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"9f15c88a-d4f3-4b4c-8d7d-4d4b8c6329b0\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:39:54.348651Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797521994,"delay":null}', 0, NULL, 1797521994, 1797521994),
	(123, 'default', '{"uuid":"4a36fb3c-90a8-49bf-88a2-9f6a9d8a02f9","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"494359f2-8934-464b-b628-c3ae0361fe90\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:42:05.637887Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522125,"delay":null}', 0, NULL, 1797522125, 1797522125),
	(124, 'default', '{"uuid":"2b120f40-7961-4341-9d96-dee327542270","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"ccb300c5-c452-4499-9ab1-1399eadecffe\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:43:54.492684Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522234,"delay":null}', 0, NULL, 1797522234, 1797522234),
	(125, 'default', '{"uuid":"0267f2a2-cf26-4c4f-a024-269aab3f6840","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"b74d918c-f264-4188-804d-4c76fce855ac\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:18;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:43:58.521582Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522238,"delay":null}', 0, NULL, 1797522238, 1797522238),
	(126, 'default', '{"uuid":"dc959c3b-f078-4014-a958-805973a73494","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"e45fb03b-f216-41af-a655-6ab14d1647fc\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:44:05.342374Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522245,"delay":null}', 0, NULL, 1797522245, 1797522245),
	(127, 'default', '{"uuid":"05292bae-f074-4028-b7d6-6a56c5d77c32","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"5afcee1c-43f3-4db1-9b1c-b70ff451f660\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:48:01.961450Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522481,"delay":null}', 0, NULL, 1797522481, 1797522481),
	(128, 'default', '{"uuid":"06ee7447-226a-4341-8117-d39104167b03","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"f33ddd94-76e2-4583-87c8-59855ade7975\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:51:54.401335Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522714,"delay":null}', 0, NULL, 1797522714, 1797522714),
	(129, 'default', '{"uuid":"c6318624-b315-4fdd-80a7-5db7b1f2e746","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"4c5271b2-e370-4ed0-8644-f64efb37481e\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:55:20.995182Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522921,"delay":null}', 0, NULL, 1797522921, 1797522921),
	(130, 'default', '{"uuid":"81adb400-43af-4676-9943-b1c42154e53c","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"cf3661dd-2f70-4f73-99b4-8b671368079d\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:55:32.623904Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522932,"delay":null}', 0, NULL, 1797522932, 1797522932),
	(131, 'default', '{"uuid":"d158f7b4-ae95-4fb2-a864-6171db0df181","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"780f8b09-e52a-4a9a-9b85-ec902952d59f\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T15:56:20.733176Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797522980,"delay":null}', 0, NULL, 1797522980, 1797522980),
	(132, 'default', '{"uuid":"f2648052-a52e-45f4-a537-5b50c380db17","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"e0302ce5-f617-4082-857a-be409c685ec5\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:00:31.236721Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523231,"delay":null}', 0, NULL, 1797523231, 1797523231),
	(133, 'default', '{"uuid":"c0c73d32-801d-44ff-a2cb-997642516631","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"e42bd6fd-85ab-4189-adae-a8737a1886b3\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:03:29.680062Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523409,"delay":null}', 0, NULL, 1797523409, 1797523409),
	(134, 'default', '{"uuid":"268361ea-5d62-4a0b-8284-5d0afbc1171f","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"a4600b0c-9b76-45f1-9a87-bebc808ac324\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:04:45.638383Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523485,"delay":null}', 0, NULL, 1797523485, 1797523485),
	(135, 'default', '{"uuid":"0a9a5df8-6ebd-4783-bdd3-42d2b1840eaa","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"51c78580-456c-4195-9157-ae07731f5e39\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:04:54.854247Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523494,"delay":null}', 0, NULL, 1797523494, 1797523494),
	(136, 'default', '{"uuid":"0c835a83-9528-4b58-a08d-5bfa174fd0ae","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"a324691d-a6ff-4e92-bf41-3b17794e177d\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:05:02.871080Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523502,"delay":null}', 0, NULL, 1797523502, 1797523502),
	(137, 'default', '{"uuid":"8a802608-325e-42d0-a801-bde089d685af","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"fa344e47-0b07-4107-bd77-8dc9e962237b\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:18;s:8:\\"quantity\\";i:1;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:06:09.006610Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523569,"delay":null}', 0, NULL, 1797523569, 1797523569),
	(138, 'default', '{"uuid":"587a47f4-7192-440e-a77b-53e824a0c5b1","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"58452801-f6b1-4258-8a7a-973862ab67eb\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:11:\\"cart.remove\\";s:10:\\"product_id\\";i:18;s:8:\\"quantity\\";i:0;}s:10:\\"occurredAt\\";s:27:\\"2026-12-17T16:06:13.019413Z\\";s:9:\\"sessionId\\";s:40:\\"hwLck60lqqxpUk2ZjTbTPglfNsrzFFi0n9SGnt5P\\";}","batchId":null},"createdAt":1797523573,"delay":null}', 0, NULL, 1797523573, 1797523573),
	(139, 'default', '{"uuid":"453fad64-c6ae-4350-b70e-b8a08f7db7bb","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"3894ff28-43bc-476f-a289-62710ee8b095\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T06:59:42.037196Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577182,"delay":null}', 0, NULL, 1797577182, 1797577182),
	(140, 'default', '{"uuid":"e51a70d6-3918-4693-85a8-0c8aed7e1af0","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"ba093aa8-2866-46a3-835d-f03dffb0d2e9\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:06:31.545201Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577591,"delay":null}', 0, NULL, 1797577591, 1797577591),
	(141, 'default', '{"uuid":"b9c85ec0-290a-42db-9296-d58a950579bf","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"bad16b9a-4dc5-46ae-a827-a2e43d5bf17a\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:06:41.507794Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577601,"delay":null}', 0, NULL, 1797577601, 1797577601),
	(142, 'default', '{"uuid":"3e549db8-656d-4817-ac40-fc077fd84c42","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"8bf0e7f9-ab0b-4492-a341-6ac8d875deb9\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:19;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:07:14.822719Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577634,"delay":null}', 0, NULL, 1797577634, 1797577634),
	(143, 'default', '{"uuid":"6de5931a-1546-4cc8-afd0-39728703b256","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"536a6c47-3fab-4d09-9360-e4fa2d618321\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:07:30.630057Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577650,"delay":null}', 0, NULL, 1797577650, 1797577650),
	(144, 'default', '{"uuid":"eec408c0-3a9d-4882-93f4-9612bc1b973e","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"9adf252e-d19a-4073-acf2-86e3995e4c8d\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:07:49.284003Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577669,"delay":null}', 0, NULL, 1797577669, 1797577669),
	(145, 'default', '{"uuid":"194cba83-75bb-451c-a72a-dbe4a1534ddd","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"51e9e105-5280-4a93-bba0-67a1b6ed9f2a\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:17;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:11:48.007987Z\\";s:9:\\"sessionId\\";s:40:\\"QWHAKd7BvVvI8wtf5iVzco4cm57eijnU7IP2pC2S\\";}","batchId":null},"createdAt":1797577908,"delay":null}', 0, NULL, 1797577908, 1797577908),
	(146, 'default', '{"uuid":"8bea4c35-50c6-44de-be2b-2d90bb9ba8c0","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"850e1c85-417e-4131-a706-95cb0bff8eac\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:1;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:23:20.838653Z\\";s:9:\\"sessionId\\";s:40:\\"hVIDYqFI9vwjjFDcUDPweBHCDL00IjTTCp0zjMIn\\";}","batchId":null},"createdAt":1797578600,"delay":null}', 0, NULL, 1797578600, 1797578600),
	(147, 'default', '{"uuid":"96ce0c8e-b3bb-4039-8808-33e0e4959f28","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"7816d90b-2f19-4085-932b-4c206f22e33b\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:1;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:33:12.210947Z\\";s:9:\\"sessionId\\";s:40:\\"hVIDYqFI9vwjjFDcUDPweBHCDL00IjTTCp0zjMIn\\";}","batchId":null},"createdAt":1797579192,"delay":null}', 0, NULL, 1797579192, 1797579192),
	(148, 'default', '{"uuid":"f044ea48-56e9-4525-9d38-a0b32a3ba088","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"fe881a88-540a-4a47-9528-77c19df32eb6\\";s:9:\\"eventName\\";s:14:\\"OrderCompleted\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:2:{s:8:\\"order_id\\";i:14;s:14:\\"transaction_id\\";s:36:\\"97413007-312b-4e7f-af81-4ad1290731f7\\";}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:35:30.129103Z\\";s:9:\\"sessionId\\";N;}","batchId":null},"createdAt":1797579330,"delay":null}', 0, NULL, 1797579330, 1797579330),
	(149, 'default', '{"uuid":"38eef282-3134-458a-bd52-5c835a515803","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"728379cd-8c14-47d5-82d3-f9a5cd44fcf3\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:12;s:8:\\"quantity\\";i:1;}s:10:\\"occurredAt\\";s:27:\\"2026-12-18T07:57:24.102759Z\\";s:9:\\"sessionId\\";s:40:\\"RyC8toF4GnFDgmUaPceO1BbNxD5jwsGdGoSTeYmb\\";}","batchId":null},"createdAt":1797580644,"delay":null}', 0, NULL, 1797580644, 1797580644),
	(150, 'default', '{"uuid":"bd410f83-0014-4bf7-bdcd-55e8ff2f30a5","displayName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"5,15,30,60","timeout":10,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert","command":"O:42:\\"App\\\\Jobs\\\\SendTelegramOrderPreparationAlert\\":2:{s:7:\\"orderId\\";i:15;s:15:\\"uniqueLockOwner\\";s:16:\\"NdIDoYD4vWR3rzHJ\\";}","batchId":null},"createdAt":1797580676,"illuminate:log:context":{"data":[],"hidden":{"laravel_unique_job_cache_store":"s:8:\\"database\\";","laravel_unique_job_key":"s:64:\\"laravel_unique_job:App\\\\Jobs\\\\SendTelegramOrderPreparationAlert:15\\";","laravel_unique_job_lock_owner":"s:16:\\"NdIDoYD4vWR3rzHJ\\";"}},"delay":null}', 0, NULL, 1797580676, 1797580676),
	(151, 'default', '{"uuid":"d74ec775-8925-42c1-b445-ceaf7cd267c6","displayName":"App\\\\Jobs\\\\ProcessOrderSaga","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":4,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,10,20","timeout":30,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\ProcessOrderSaga","command":"O:25:\\"App\\\\Jobs\\\\ProcessOrderSaga\\":2:{s:7:\\"orderId\\";i:15;s:11:\\"afterCommit\\";b:1;}","batchId":null},"createdAt":1797580676,"delay":null}', 0, NULL, 1797580676, 1797580676),
	(152, 'default', '{"uuid":"445ece47-7709-4fc7-8683-adb69b32cc2a","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"51727147-10ff-47cd-823e-e11eaba185d4\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";N;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:12;}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T08:03:31.829965Z\\";s:9:\\"sessionId\\";s:40:\\"IIkV7SsEzMvjHUsmY5oeRqPZgJzI7zMXLkEA9MY2\\";}","batchId":null},"createdAt":1797926611,"delay":null}', 0, NULL, 1797926611, 1797926611),
	(153, 'default', '{"uuid":"2d657c94-56b3-4184-8597-c4eda95b7a9f","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"7fc5f5b7-f181-44ce-9a92-4252d4fa982c\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:1;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T14:29:37.693879Z\\";s:9:\\"sessionId\\";s:40:\\"REuBNDCMWpGZvFPPIQRum2Wxsh7UcXfa5Llty0gI\\";}","batchId":null},"createdAt":1797949777,"delay":null}', 0, NULL, 1797949777, 1797949777),
	(154, 'default', '{"uuid":"e9d9a277-77dc-4297-b590-dee5c990d529","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"d7a28c59-7f32-429b-a175-2d1002519a26\\";s:9:\\"eventName\\";s:15:\\"SearchPerformed\\";s:6:\\"userId\\";i:1;s:7:\\"payload\\";a:1:{s:5:\\"query\\";s:7:\\"T shirt\\";}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T14:29:52.637838Z\\";s:9:\\"sessionId\\";s:40:\\"REuBNDCMWpGZvFPPIQRum2Wxsh7UcXfa5Llty0gI\\";}","batchId":null},"createdAt":1797949792,"delay":null}', 0, NULL, 1797949792, 1797949792),
	(155, 'default', '{"uuid":"330a0a05-6ff1-4fba-b442-b0a60c9a3a6a","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"8b6fd52a-abff-4e69-b4d2-78f8c3c650de\\";s:9:\\"eventName\\";s:15:\\"SearchPerformed\\";s:6:\\"userId\\";i:1;s:7:\\"payload\\";a:1:{s:5:\\"query\\";s:5:\\"shirt\\";}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T14:30:00.623280Z\\";s:9:\\"sessionId\\";s:40:\\"REuBNDCMWpGZvFPPIQRum2Wxsh7UcXfa5Llty0gI\\";}","batchId":null},"createdAt":1797949800,"delay":null}', 0, NULL, 1797949800, 1797949800),
	(156, 'default', '{"uuid":"57963180-8e1c-4119-86d3-bbab01f7e703","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"e8586539-2158-42f5-9ca2-76f0cb39585a\\";s:9:\\"eventName\\";s:13:\\"ProductViewed\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:1:{s:10:\\"product_id\\";i:20;}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T16:28:17.776149Z\\";s:9:\\"sessionId\\";s:40:\\"GwiBRqBxlGwutRnNQfiu8SKc3GuZUrNgkCzQ1uwZ\\";}","batchId":null},"createdAt":1797956897,"delay":null}', 0, NULL, 1797956897, 1797956897),
	(157, 'default', '{"uuid":"02396059-dde6-46ee-af38-46648c3571be","displayName":"App\\\\Jobs\\\\RecordBusinessEvent","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":5,"maxExceptions":null,"failOnTimeout":false,"countCrashesAsExceptions":false,"backoff":"1,5,15,30","timeout":null,"retryUntil":null,"deleteWhenMissingModels":false,"data":{"commandName":"App\\\\Jobs\\\\RecordBusinessEvent","command":"O:28:\\"App\\\\Jobs\\\\RecordBusinessEvent\\":6:{s:7:\\"eventId\\";s:36:\\"145cbd06-6172-4dd1-b679-c9e6b7a07f9e\\";s:9:\\"eventName\\";s:11:\\"CartChanged\\";s:6:\\"userId\\";i:4;s:7:\\"payload\\";a:3:{s:6:\\"action\\";s:8:\\"cart.add\\";s:10:\\"product_id\\";i:20;s:8:\\"quantity\\";i:2;}s:10:\\"occurredAt\\";s:27:\\"2026-12-22T16:28:31.867649Z\\";s:9:\\"sessionId\\";s:40:\\"GwiBRqBxlGwutRnNQfiu8SKc3GuZUrNgkCzQ1uwZ\\";}","batchId":null},"createdAt":1797956911,"delay":null}', 0, NULL, 1797956911, 1797956911);

-- Dumping structure for table clothing_web.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.job_batches: ~0 rows (approximately)

-- Dumping structure for table clothing_web.journals
CREATE TABLE IF NOT EXISTS `journals` (
  `journal_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`journal_id`),
  UNIQUE KEY `journals_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.journals: ~0 rows (approximately)

-- Dumping structure for table clothing_web.local_offers
CREATE TABLE IF NOT EXISTS `local_offers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `local_store_id` bigint unsigned NOT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `offer_type` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `offer_value` decimal(10,2) NOT NULL,
  `starts_at` timestamp NOT NULL,
  `ends_at` timestamp NOT NULL,
  `stock_limit` int unsigned DEFAULT NULL,
  `stock_claimed` int unsigned NOT NULL DEFAULT '0',
  `max_redemptions` int unsigned DEFAULT NULL,
  `redemptions_count` int unsigned NOT NULL DEFAULT '0',
  `holdout_percent` tinyint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `local_offers_local_store_id_foreign` (`local_store_id`),
  KEY `local_offers_is_active_starts_at_ends_at_index` (`is_active`,`starts_at`,`ends_at`),
  CONSTRAINT `local_offers_local_store_id_foreign` FOREIGN KEY (`local_store_id`) REFERENCES `local_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.local_offers: ~0 rows (approximately)

-- Dumping structure for table clothing_web.local_offer_redemptions
CREATE TABLE IF NOT EXISTS `local_offer_redemptions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `local_offer_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `device_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `claim_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'claimed',
  `claimed_at` timestamp NOT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `local_offer_redemptions_claim_code_unique` (`claim_code`),
  KEY `local_offer_redemptions_user_id_foreign` (`user_id`),
  KEY `local_offer_redemptions_local_offer_id_status_expires_at_index` (`local_offer_id`,`status`,`expires_at`),
  CONSTRAINT `local_offer_redemptions_local_offer_id_foreign` FOREIGN KEY (`local_offer_id`) REFERENCES `local_offers` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `local_offer_redemptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.local_offer_redemptions: ~0 rows (approximately)

-- Dumping structure for table clothing_web.local_stores
CREATE TABLE IF NOT EXISTS `local_stores` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `radius_meters` int unsigned NOT NULL DEFAULT '5000',
  `opens_at` time DEFAULT NULL,
  `closes_at` time DEFAULT NULL,
  `timezone` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Asia/Phnom_Penh',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `local_stores_region_is_active_index` (`region`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.local_stores: ~0 rows (approximately)

-- Dumping structure for table clothing_web.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.migrations: ~56 rows (approximately)
REPLACE INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_03_150600_create_categories_table', 1),
	(5, '2026_11_03_150601_create_products_table', 1),
	(6, '2026_11_03_150602_create_addresses_table', 1),
	(7, '2026_11_03_150602_create_variants_table', 1),
	(8, '2026_11_03_150603_create_orders_table', 1),
	(9, '2026_11_03_150604_create_order_items_table', 1),
	(10, '2026_11_03_150605_extend_users_and_add_activity_logs', 1),
	(11, '2026_11_03_150606_add_settings_to_users_table', 1),
	(12, '2026_11_03_150607_add_location_to_users_table', 1),
	(13, '2026_11_03_154900_add_catalog_attributes_to_products_table', 1),
	(14, '2026_11_03_161251_add_gender_to_products_table', 1),
	(15, '2026_11_03_161820_add_gender_and_image_url_to_categories_table', 1),
	(16, '2026_11_04_142707_add_saga_fields_to_orders_table', 1),
	(17, '2026_11_04_142708_create_inventory_reservations_table', 1),
	(18, '2026_11_04_142709_create_c2b_workflow_tables', 1),
	(19, '2026_11_04_142710_create_mobile_sync_tables', 1),
	(20, '2026_11_04_142711_create_analytics_and_webhook_tables', 1),
	(21, '2026_11_04_142712_create_return_requests_table', 1),
	(22, '2026_11_04_143310_create_api_refresh_tokens_table', 1),
	(23, '2026_11_11_000001_create_banners_table', 1),
	(24, '2026_11_11_000002_create_coupons_table', 1),
	(25, '2026_11_11_000003_create_addresses_table', 1),
	(26, '2026_11_11_000004_create_product_images_table', 1),
	(27, '2026_11_11_000005_create_product_reviews_table', 1),
	(28, '2026_11_11_000006_create_wishlists_table', 1),
	(29, '2026_11_11_000007_create_cart_table', 1),
	(30, '2026_11_11_000008_create_cart_items_table', 1),
	(31, '2026_11_11_000009_create_payments_table', 1),
	(32, '2026_11_11_000010_create_deliveries_table', 1),
	(33, '2026_11_11_000011_create_session_tables', 1),
	(34, '2026_11_19_000001_complete_storefront_schema', 2),
	(35, '2026_11_19_000002_add_slug_to_products_table', 3),
	(36, '2026_11_19_000003_convert_user_role_to_string', 4),
	(37, '2026_11_20_000001_extend_banners_for_slideshow', 5),
	(38, '2026_11_20_000002_add_category_active_status', 5),
	(39, '2026_11_20_000003_create_journals_table', 5),
	(40, '2026_11_20_000004_create_contact_messages_table', 5),
	(41, '2026_11_20_000005_create_store_settings_table', 5),
	(42, '2026_11_20_000006_create_reviews_table', 6),
	(43, '2026_11_20_000007_add_idempotency_key_to_orders_table', 6),
	(44, '2026_11_20_000008_create_order_returns_table', 6),
	(45, '2026_11_20_000009_create_user_events_table', 6),
	(46, '2026_11_20_000010_add_privacy_consent_to_users_table', 6),
	(47, '2026_11_20_000011_create_order_status_histories_table', 6),
	(48, '2026_11_20_000012_extend_activity_logs_for_admin_audit', 6),
	(49, '2026_11_22_000001_extend_coupons_and_orders_for_promotions', 7),
	(50, '2026_11_22_000002_add_khqr_md5_to_orders_table', 7),
	(51, '2026_11_22_000003_create_user_addresses_table', 8),
	(52, '2026_11_22_000004_add_shipping_coordinates_to_orders_table', 8),
	(53, '2026_11_22_000005_create_user_follows_table', 9),
	(54, '2026_11_22_000006_create_product_views_table', 9),
	(55, '2026_11_22_000007_add_wallet_balance_to_users_table', 9),
	(56, '2026_11_22_000008_create_wallet_transactions_table', 9),
	(57, '2026_11_22_000009_update_orders_status_column', 10),
	(58, '2026_11_22_000010_create_refund_requests_table', 11),
	(59, '2026_11_22_000011_create_notifications_table', 12),
	(60, '2026_11_23_000001_create_chat_messages_table', 13),
	(61, '2026_11_24_000001_add_google_auth_fields_to_users_table', 14),
	(62, '2026_11_24_000002_add_order_tracking_details_and_timestamps', 15),
	(63, '2026_11_25_000001_add_flash_sale_fields_to_products_table', 16),
	(64, '2026_11_25_000002_add_activity_audit_fields', 16),
	(65, '2026_11_26_000001_add_phone_verified_at_to_users_table', 17),
	(66, '2026_12_16_110503_add_discount_enabled_to_products_table', 18),
	(67, '2026_12_16_112459_create_governed_growth_tables', 18),
	(68, '2026_12_16_112500_add_cost_snapshots_to_products_and_order_items', 18),
	(69, '2026_12_16_120000_add_payment_service_references_to_orders_table', 19),
	(70, '2026_12_16_153123_add_telegram_notified_at_to_orders_table', 20),
	(71, '2026_12_16_161659_make_user_addresses_province_city_nullable', 21),
	(72, '2026_12_17_000001_add_image_url_to_product_variants', 22),
	(73, '2026_12_18_074026_add_delivery_exception_support_to_orders', 23),
	(74, '2026_12_18_074959_add_delivery_attempts_and_exception_replacement_tracking', 23),
	(75, '2026_12_18_094609_make_banner_title_and_link_url_nullable', 24);

-- Dumping structure for table clothing_web.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.notifications: ~10 rows (approximately)
REPLACE INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
	('06b57fab-beab-490b-be2a-e7515629c074', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-YSM3VMKF was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/7","type":"order_placed","order_id":7}', '2026-12-16 01:54:46', '2026-11-22 22:59:42', '2026-12-16 01:54:46'),
	('0f690190-555f-43ea-8118-7780dcd23c82', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-VE7NMSWF was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/11","type":"order_placed","order_id":11}', NULL, '2026-12-16 08:44:20', '2026-12-16 08:44:20'),
	('113955f5-1595-4c35-b6af-6b51bdbe861e', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 4, '{"title":"Order status updated","message":"Your order FAS-KRUDTUEE is now shipped.","url":"http:\\/\\/localhost:8000\\/my-orders\\/14","type":"status_updated","order_id":14}', NULL, '2026-12-18 00:34:30', '2026-12-18 00:34:30'),
	('538d95f4-7d29-43e9-8ec9-c0581e455bfd', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-LCNZHM0B was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/8","type":"order_placed","order_id":8}', '2026-12-16 01:54:46', '2026-12-01 01:21:50', '2026-12-16 01:54:46'),
	('6b750a02-9d4c-449c-a413-53cb883e85a0', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-HWLEFXKE was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/13","type":"order_placed","order_id":13}', NULL, '2026-12-16 09:03:45', '2026-12-16 09:03:45'),
	('6bd10a35-ef8d-4f7c-8d43-04ebde1546f4', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-KB6KZLZ6 was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/15","type":"order_placed","order_id":15}', NULL, '2026-12-18 00:57:56', '2026-12-18 00:57:56'),
	('70568ef7-f762-41ff-8bf4-be8ab256166e', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-KRUDTUEE was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/14","type":"order_placed","order_id":14}', NULL, '2026-12-16 09:07:41', '2026-12-16 09:07:41'),
	('757d7ad1-b26e-4bce-a783-5ff6f2302fba', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 4, '{"title":"Order status updated","message":"Your order FAS-KRUDTUEE is now completed.","url":"http:\\/\\/localhost:8000\\/my-orders\\/14","type":"status_updated","order_id":14}', '2026-12-18 00:57:10', '2026-12-18 00:35:30', '2026-12-18 00:57:10'),
	('8faedc4d-5f3e-4bc3-acec-b956fdba653d', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-SCVCAVNY was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/12","type":"order_placed","order_id":12}', NULL, '2026-12-16 08:51:12', '2026-12-16 08:51:12'),
	('cf2f158e-9f85-4a45-b60f-bbd2aa2065ba', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-W2S3VR3S was placed using cod.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/6","type":"order_placed","order_id":6}', '2026-12-16 01:54:46', '2026-11-22 22:59:10', '2026-12-16 01:54:46'),
	('ef5ff3d1-b9fb-418a-b06b-dc1846510d83', 'App\\Notifications\\OrderActivityNotification', 'App\\Models\\User', 1, '{"title":"New order placed","message":"Order FAS-TITJORVT was placed using khqr.","url":"http:\\/\\/localhost:8000\\/admin\\/orders\\/10","type":"order_placed","order_id":10}', '2026-12-16 08:07:52', '2026-12-16 07:54:11', '2026-12-16 08:07:52');

-- Dumping structure for table clothing_web.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `created_by_staff_id` bigint unsigned DEFAULT NULL,
  `order_type` enum('online','pos') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_slip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stripe_checkout_session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stripe_checkout_url` text COLLATE utf8mb4_unicode_ci,
  `stripe_payment_intent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reservation_expires_at` timestamp NULL DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `shipping_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `idempotency_key` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_verified_at` timestamp NULL DEFAULT NULL,
  `khqr_md5` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_lat` decimal(10,7) DEFAULT NULL,
  `shipping_lng` decimal(10,7) DEFAULT NULL,
  `courier_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `preparing_at` timestamp NULL DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `payment_service_intent_id` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_currency` char(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_amount_minor` bigint unsigned DEFAULT NULL,
  `telegram_notified_at` timestamp NULL DEFAULT NULL,
  `delivery_attempt_count` tinyint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`order_id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  UNIQUE KEY `orders_transaction_id_unique` (`transaction_id`),
  UNIQUE KEY `orders_idempotency_key_unique` (`idempotency_key`),
  UNIQUE KEY `orders_payment_service_intent_id_unique` (`payment_service_intent_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_address_id_foreign` (`address_id`),
  KEY `orders_created_by_staff_id_foreign` (`created_by_staff_id`),
  KEY `orders_khqr_md5_index` (`khqr_md5`),
  CONSTRAINT `orders_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`address_id`) ON DELETE CASCADE,
  CONSTRAINT `orders_created_by_staff_id_foreign` FOREIGN KEY (`created_by_staff_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.orders: ~12 rows (approximately)
REPLACE INTO `orders` (`order_id`, `user_id`, `address_id`, `created_by_staff_id`, `order_type`, `order_date`, `total_amount`, `status`, `order_number`, `transaction_id`, `payment_method`, `payment_status`, `payment_slip`, `stripe_checkout_session_id`, `stripe_checkout_url`, `stripe_payment_intent_id`, `reservation_expires_at`, `subtotal`, `tax`, `delivery_fee`, `total`, `shipping_name`, `shipping_phone`, `shipping_address`, `created_at`, `updated_at`, `idempotency_key`, `coupon_code`, `discount_amount`, `payment_verified_at`, `khqr_md5`, `shipping_lat`, `shipping_lng`, `courier_name`, `tracking_number`, `paid_at`, `preparing_at`, `shipped_at`, `completed_at`, `payment_service_intent_id`, `payment_currency`, `payment_amount_minor`, `telegram_notified_at`, `delivery_attempt_count`) VALUES
	(1, 2, NULL, NULL, 'online', '2026-11-22 06:38:13', 256.50, 'preparing', 'FAS-FL6GXFRF', '5299511e-d874-48c4-ac0b-f677a48093b6', 'cash', 'pending', NULL, NULL, NULL, NULL, '2026-11-22 00:38:13', 254.00, 0.00, 2.50, 256.50, 'Customer User', '010497859', 'phnom penh', '2026-11-21 23:38:13', '2026-12-16 08:47:15', '1c4d88a3-cd6f-4cd6-9d58-9a5adde8ae27', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-16 08:47:15', NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(3, 2, NULL, NULL, 'online', '2026-11-22 08:55:42', 0.01, 'preparing', 'FAS-J8TGU0PR', 'f0a5c891-25df-4b51-960c-2791e1900f5c', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-11-22 02:55:42', 0.01, 0.00, 0.00, 0.01, 'Customer User', '010497859', 'phnom penh', '2026-11-22 01:55:42', '2026-12-16 08:47:16', '29a9beab-80c3-46d4-be5c-c4a4b7dbce6f', NULL, 0.00, '2026-11-22 01:55:42', '7869b091ada2666769853808081ca3a2', NULL, NULL, NULL, NULL, '2026-12-16 08:47:16', '2026-12-16 08:47:16', NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(4, 2, NULL, NULL, 'online', '2026-11-22 09:38:55', 0.01, 'preparing', 'FAS-HAH5JHXT', '523e5a5b-ba08-45c7-82f8-6341ef946b0b', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-11-22 03:38:55', 0.01, 0.00, 0.00, 0.01, 'Customer User', '+85510497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-11-22 02:38:55', '2026-12-16 08:47:16', 'cb07d7b8-d85a-4f6d-aebb-6ce9b319e1a3', NULL, 0.00, '2026-11-22 02:38:55', '4d3c870d90e985952b2ad458d8d7f113', 11.5221471, 104.9072442, NULL, NULL, '2026-12-16 08:47:16', '2026-12-16 08:47:16', NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(5, 2, NULL, NULL, 'online', '2026-11-23 05:58:08', 0.01, 'preparing', 'FAS-KQE0YZ0Y', 'ebb9ca4d-88c4-4609-affb-8214948c3dab', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-11-22 23:58:08', 0.01, 0.00, 0.00, 0.01, 'Customer User', '+85510497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-11-22 22:58:08', '2026-11-22 22:58:08', 'aa59c011-c140-4894-b072-05cb4139b328', NULL, 0.00, '2026-11-22 22:58:08', '0450c3f2398371b52f87dc746f0b9894', 11.5221471, 104.9072442, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(6, 2, NULL, NULL, 'online', '2026-11-23 05:59:10', 0.01, 'preparing', 'FAS-W2S3VR3S', '9f2a9f37-583e-4788-a4d8-4a2b470e9fc9', 'cod', 'pending', NULL, NULL, NULL, NULL, '2026-11-22 23:59:10', 0.01, 0.00, 0.00, 0.01, 'Customer User', '+85510497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-11-22 22:59:10', '2026-12-16 08:47:16', '6d70534e-2675-4484-a999-02463ccb906c', NULL, 0.00, NULL, NULL, 11.5221471, 104.9072442, NULL, NULL, NULL, '2026-12-16 08:47:16', NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(7, 2, NULL, NULL, 'online', '2026-11-23 05:59:42', 0.01, 'preparing', 'FAS-YSM3VMKF', '7a76b8d6-3fae-4e9b-9a36-e3858afab78f', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-11-22 23:59:42', 0.01, 0.00, 0.00, 0.01, 'Customer User', '+85510497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-11-22 22:59:42', '2026-11-22 22:59:42', 'fce3d29c-9465-44da-9559-117f04e27ea3', NULL, 0.00, '2026-11-22 22:59:42', '4391c98eb8b0aed2c773ec5b5e2799f9', 11.5221471, 104.9072442, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(8, 2, NULL, NULL, 'online', '2026-12-01 08:21:49', 0.01, 'preparing', 'FAS-LCNZHM0B', '8f0ec816-894c-4c19-92cb-5eac858b8e65', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-01 02:21:49', 0.01, 0.00, 0.00, 0.01, 'Customer User', '+85510497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-12-01 01:21:49', '2026-12-01 01:21:49', 'c5f6f8e2-318b-4473-920d-d16af53d59af', NULL, 0.00, '2026-12-01 01:21:49', '1fefb3c0118dfea0869e97745ec35cdf', 11.5221471, 104.9072442, NULL, NULL, '2026-12-01 01:21:49', '2026-12-01 01:21:49', NULL, NULL, NULL, NULL, NULL, NULL, 0),
	(10, 4, NULL, NULL, 'online', '2026-12-16 14:54:11', 0.01, 'preparing', 'FAS-TITJORVT', '547aa893-9e96-407e-af21-1170b7969078', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-16 08:54:11', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'cambodia\r\ncambodai', '2026-12-16 07:54:11', '2026-12-16 07:54:11', '993e0a01-3fe8-4044-b904-8e5362365c6a', NULL, 0.00, '2026-12-16 07:54:11', '650076f43764a5e2a1422c5b99b41b21', NULL, NULL, NULL, NULL, '2026-12-16 07:54:11', '2026-12-16 07:54:11', NULL, NULL, NULL, 'USD', 1, NULL, 0),
	(11, 4, NULL, NULL, 'online', '2026-12-16 15:44:20', 0.01, 'preparing', 'FAS-VE7NMSWF', '57dca6a3-c7f5-421a-b510-e28616d51895', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-16 09:44:20', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', '2026-12-16 08:44:20', '2026-12-16 08:44:20', '663f22c5-c06e-409e-b449-8445cb96378c', NULL, 0.00, '2026-12-16 08:44:20', '0cd067a975ecf7e7d58d28aaf8fb388d', 11.5221654, 104.9072107, NULL, NULL, '2026-12-16 08:44:20', '2026-12-16 08:44:20', NULL, NULL, NULL, 'USD', 1, NULL, 0),
	(12, 4, NULL, NULL, 'online', '2026-12-16 15:51:12', 0.01, 'preparing', 'FAS-SCVCAVNY', '901d8817-0d2e-4051-a291-1f2998676c19', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-16 09:51:12', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', '2026-12-16 08:51:12', '2026-12-16 08:51:12', 'e52bec4f-cf04-4d29-b656-432c16443523', NULL, 0.00, '2026-12-16 08:51:12', '1a29817049821782c154c0dae68c49ab', 11.5221786, 104.9072173, NULL, NULL, '2026-12-16 08:51:12', '2026-12-16 08:51:12', NULL, NULL, NULL, 'USD', 1, NULL, 0),
	(13, 4, NULL, NULL, 'online', '2026-12-16 16:03:45', 0.01, 'preparing', 'FAS-HWLEFXKE', '1a569fdf-b406-4ede-a76e-bfc6fca7e1e4', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-16 10:03:45', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', '2026-12-16 09:03:45', '2026-12-16 09:03:45', '0010632d-2252-448a-a8f1-8a4d45bbefa6', NULL, 0.00, '2026-12-16 09:03:45', '2178012aad77de3c7b00df83716e7a81', 11.5221796, 104.9072455, NULL, NULL, '2026-12-16 09:03:45', '2026-12-16 09:03:45', NULL, NULL, NULL, 'USD', 1, NULL, 0),
	(14, 4, NULL, NULL, 'online', '2026-12-16 16:07:41', 0.01, 'completed', 'FAS-KRUDTUEE', '97413007-312b-4e7f-af81-4ad1290731f7', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-16 10:07:41', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', '2026-12-16 09:07:41', '2026-12-18 00:35:30', '174fb0bf-a3d7-43e9-b1b6-ed1bd3cf26f2', NULL, 0.00, '2026-12-16 09:07:41', '88f03e9cd75b0da16ee8f0ad53722d86', 11.5221750, 104.9072127, NULL, NULL, '2026-12-16 09:07:41', '2026-12-16 09:07:41', '2026-12-18 00:34:30', '2026-12-18 00:35:30', NULL, 'USD', 1, '2026-12-16 09:07:43', 0),
	(15, 4, NULL, NULL, 'online', '2026-12-18 07:57:56', 0.01, 'preparing', 'FAS-KB6KZLZ6', '1d10e002-1dc7-4ab6-bc75-2a2f29b28bc1', 'khqr', 'paid', NULL, NULL, NULL, NULL, '2026-12-18 01:57:56', 0.01, 0.00, 0.00, 0.01, 'Xin', '010497859', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia, បឹងទំពុន, Phnom Penh', '2026-12-18 00:57:56', '2026-12-18 00:57:56', '983b3a03-b512-427f-ac8f-591a80425f09', NULL, 0.00, '2026-12-18 00:57:56', '72d3ad93a4e4d464eaed852d5d012e7d', 11.5221623, 104.9072062, NULL, NULL, '2026-12-18 00:57:56', '2026-12-18 00:57:56', NULL, NULL, NULL, 'USD', 1, NULL, 0);

-- Dumping structure for table clothing_web.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_item_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `variant_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `unit_cost` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`order_item_id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_variant_id_foreign` (`variant_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`variant_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.order_items: ~13 rows (approximately)
REPLACE INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price`, `variant_id`, `product_name`, `size`, `color`, `created_at`, `updated_at`, `unit_cost`) VALUES
	(2, 1, 20, 3, 58.00, NULL, 'Women\'s Lightweight Running Jacket', 'S', 'Black', '2026-11-21 23:38:13', '2026-11-21 23:38:13', NULL),
	(4, 3, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Navy', '2026-11-22 01:55:42', '2026-11-22 01:55:42', NULL),
	(5, 4, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Beige', '2026-11-22 02:38:55', '2026-11-22 02:38:55', NULL),
	(6, 5, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Beige', '2026-11-22 22:58:08', '2026-11-22 22:58:08', NULL),
	(7, 6, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Beige', '2026-11-22 22:59:10', '2026-11-22 22:59:10', NULL),
	(8, 7, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Black', '2026-11-22 22:59:42', '2026-11-22 22:59:42', NULL),
	(9, 8, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Black', '2026-12-01 01:21:49', '2026-12-01 01:21:49', NULL),
	(11, 10, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Black', '2026-12-16 07:54:11', '2026-12-16 07:54:11', NULL),
	(12, 11, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Navy', '2026-12-16 08:44:20', '2026-12-16 08:44:20', NULL),
	(13, 12, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'L', 'Navy', '2026-12-16 08:51:12', '2026-12-16 08:51:12', NULL),
	(14, 13, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'M', 'Beige', '2026-12-16 09:03:45', '2026-12-16 09:03:45', NULL),
	(15, 14, 12, 1, 0.01, NULL, 'Women\'s High-Rise Wide-Leg Trousers', 'M', 'Beige', '2026-12-16 09:07:41', '2026-12-16 09:07:41', NULL),
	(16, 15, 12, 1, 0.01, 388, 'Women\'s High-Rise Wide-Leg Trousers', 'M', 'Beige', '2026-12-18 00:57:56', '2026-12-18 00:57:56', NULL);

-- Dumping structure for table clothing_web.order_returns
CREATE TABLE IF NOT EXISTS `order_returns` (
  `order_return_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`order_return_id`),
  UNIQUE KEY `order_returns_order_id_user_id_unique` (`order_id`,`user_id`),
  KEY `order_returns_user_id_foreign` (`user_id`),
  CONSTRAINT `order_returns_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `order_returns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.order_returns: ~0 rows (approximately)

-- Dumping structure for table clothing_web.order_status_histories
CREATE TABLE IF NOT EXISTS `order_status_histories` (
  `order_status_history_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_status_history_id`),
  KEY `order_status_histories_order_id_created_at_index` (`order_id`,`created_at`),
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.order_status_histories: ~26 rows (approximately)
REPLACE INTO `order_status_histories` (`order_status_history_id`, `order_id`, `status`, `reason`, `created_at`) VALUES
	(1, 1, 'pending', NULL, '2026-11-22 06:38:13'),
	(3, 3, 'pending', NULL, '2026-11-22 08:55:42'),
	(4, 4, 'pending', NULL, '2026-11-22 09:38:55'),
	(5, 5, 'pending', NULL, '2026-11-23 05:58:08'),
	(6, 5, 'preparing', NULL, '2026-11-23 05:58:08'),
	(7, 6, 'pending', NULL, '2026-11-23 05:59:10'),
	(8, 7, 'pending', NULL, '2026-11-23 05:59:42'),
	(9, 7, 'preparing', NULL, '2026-11-23 05:59:42'),
	(10, 8, 'pending', NULL, '2026-12-01 08:21:49'),
	(11, 8, 'preparing', NULL, '2026-12-01 08:21:50'),
	(13, 10, 'pending', NULL, '2026-12-16 14:54:11'),
	(14, 10, 'preparing', NULL, '2026-12-16 14:54:11'),
	(15, 11, 'pending', NULL, '2026-12-16 15:44:20'),
	(16, 11, 'preparing', NULL, '2026-12-16 15:44:20'),
	(17, 1, 'preparing', NULL, '2026-12-16 15:47:15'),
	(18, 3, 'preparing', NULL, '2026-12-16 15:47:16'),
	(19, 4, 'preparing', NULL, '2026-12-16 15:47:16'),
	(20, 6, 'preparing', NULL, '2026-12-16 15:47:16'),
	(21, 12, 'pending', NULL, '2026-12-16 15:51:12'),
	(22, 12, 'preparing', NULL, '2026-12-16 15:51:12'),
	(23, 13, 'pending', NULL, '2026-12-16 16:03:45'),
	(24, 13, 'preparing', NULL, '2026-12-16 16:03:45'),
	(25, 14, 'pending', NULL, '2026-12-16 16:07:41'),
	(26, 14, 'preparing', NULL, '2026-12-16 16:07:41'),
	(27, 14, 'shipped', NULL, '2026-12-18 07:34:30'),
	(28, 14, 'completed', NULL, '2026-12-18 07:35:30'),
	(29, 15, 'pending', NULL, '2026-12-18 07:57:56'),
	(30, 15, 'preparing', NULL, '2026-12-18 07:57:56');

-- Dumping structure for table clothing_web.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table clothing_web.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` enum('pending','success','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  KEY `payments_order_id_foreign` (`order_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.payments: ~0 rows (approximately)

-- Dumping structure for table clothing_web.processed_webhook_events
CREATE TABLE IF NOT EXISTS `processed_webhook_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `processed_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `processed_webhook_events_provider_event_id_unique` (`provider`,`event_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.processed_webhook_events: ~0 rows (approximately)

-- Dumping structure for table clothing_web.products
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `discount_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `stock_quantity` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `sku` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sizes` json DEFAULT NULL,
  `colors` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flash_sale_price` decimal(10,2) DEFAULT NULL,
  `flash_sale_ends_at` timestamp NULL DEFAULT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`product_id`),
  UNIQUE KEY `products_sku_unique` (`sku`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_gender_index` (`gender`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.products: ~11 rows (approximately)
REPLACE INTO `products` (`product_id`, `category_id`, `product_name`, `description`, `price`, `discount_price`, `discount_enabled`, `stock_quantity`, `created_at`, `name`, `stock`, `sku`, `gender`, `image`, `sizes`, `colors`, `is_active`, `updated_at`, `slug`, `flash_sale_price`, `flash_sale_ends_at`, `cost_price`) VALUES
	(2, 6, 'Women\'s Boxy Cotton Crop T-Shirt', 'A breathable cotton jersey crop tee with a clean neckline and a softly structured silhouette.', 20.00, NULL, 1, 54, '2026-11-19 09:23:49', 'Women\'s Boxy Cotton Crop T-Shirt', 54, 'KAKA-TS-002', 'women', 'products/OlbhuBuVwJWd5ahZdx9YlCCdXoI9iGu8Ss0BuXMX.avif', '["S", "M", "L", "XL"]', '["White", "Black", "Beige"]', 1, '2026-12-16 23:58:34', 'womens-boxy-cotton-crop-t-shirt-2', NULL, NULL, NULL),
	(3, 2, 'Men\'s Classic Oxford Button-Down', 'A versatile cotton Oxford with a button-down collar, subtle texture, and a comfortable regular fit.', 42.00, 36.00, 1, 60, '2026-11-19 09:23:49', 'Men\'s Classic Oxford Button-Down', 60, 'KAKA-SH-001', 'men', 'products/qnkqhR6DiHYKscpQDtW5MrLHPMF9LqtaBxJFxysS.png', '["S", "M", "L", "XL", "XXL"]', '["White", "Navy", "Light Blue"]', 1, '2026-12-21 00:14:53', 'mens-classic-oxford-button-down-3', NULL, NULL, NULL),
	(4, 7, 'Women\'s Linen-Blend Relaxed Shirt', 'A lightweight linen-blend shirt with a gently relaxed drape, ideal for warm-weather layering.', 38.00, NULL, 1, 48, '2026-11-19 09:23:49', 'Women\'s Linen-Blend Relaxed Shirt', 48, 'KAKA-SH-002', 'women', 'products/aRrQSd7V3iug1Nx5jYRmqag1O3XKbfY23rLWt8iL.png', '["S", "M", "L", "XL"]', '["White", "Beige", "Olive"]', 1, '2026-12-21 00:15:16', 'womens-linen-blend-relaxed-shirt-4', NULL, NULL, NULL),
	(7, 3, 'Men\'s Heavyweight Fleece Hoodie', 'A warm heavyweight fleece pullover with a roomy hood, ribbed trim, and a soft brushed interior.', 62.00, 54.00, 1, 45, '2026-11-19 09:23:49', 'Men\'s Heavyweight Fleece Hoodie', 45, 'KAKA-HD-001', 'men', 'products/9rUUZYw52YBi1IG8Kx6sFQPoBOIvLpacqYVEMuR1.png', '["S", "M", "L", "XL", "XXL"]', '["Black", "Navy", "Gray"]', 1, '2026-12-21 00:15:49', 'mens-heavyweight-fleece-hoodie-7', NULL, NULL, NULL),
	(8, 8, 'Women\'s Cropped Zip Hoodie', 'A soft zip-through layer with a modern cropped shape, adjustable hood, and practical front pockets.', 52.00, NULL, 1, 39, '2026-11-19 09:23:49', 'Women\'s Cropped Zip Hoodie', 39, 'KAKA-HD-002', 'women', 'products/JZ7KSMaasjHQpw4EGSUzrERQq69KbjkS9U6jSp1B.png', '["S", "M", "L", "XL"]', '["Beige", "Black", "Gray"]', 1, '2026-12-21 00:16:11', 'womens-cropped-zip-hoodie-8', NULL, NULL, NULL),
	(12, 9, 'Women\'s High-Rise Wide-Leg Trousers', 'Fluid wide legs and a flattering high rise bring easy movement and a refined look to these trousers.', 0.01, NULL, 1, 25, '2026-11-19 09:23:50', 'Women\'s High-Rise Wide-Leg Trousers', 25, 'KAKA-PT-002', 'women', 'products/S6i0SebFdftSTIdjIKqS8SZqwY37fHm3Rl3wqZO8.png', '["S", "M", "L", "XL"]', '["Black", "Beige", "Navy"]', 1, '2026-12-17 00:00:39', 'womens-high-rise-wide-leg-trousers-12', NULL, NULL, NULL),
	(13, 4, 'Men\'s Cargo Streetwear Pants', 'Durable cotton-blend cargo pants with utility pockets, an adjustable waist, and a relaxed streetwear fit.', 58.00, 51.00, 1, 45, '2026-11-19 09:23:50', 'Men\'s Cargo Streetwear Pants', 45, 'KAKA-PT-003', 'men', 'products/Ufq0zZPczXKHfHyDJbP04B8EKQnw1HfjjTWkkiL1.png', '["S", "M", "L", "XL", "XXL"]', '["Olive", "Black", "Khaki"]', 1, '2026-12-21 00:10:59', 'mens-cargo-streetwear-pants-13', NULL, NULL, NULL),
	(14, 19, 'Women\'s Straight-Leg Denim Jeans', 'Classic straight-leg jeans in comfortable denim with a timeless wash and versatile everyday styling.', 56.00, NULL, 1, 75, '2026-11-19 09:23:50', 'Women\'s Straight-Leg Denim Jeans', 75, 'KAKA-PT-004', 'women', 'products/VMWEcpe94jnIOkJMorRkCIGOlq8xlehs9vNeFfGh.png', '["S", "M", "L", "XL"]', '["Blue", "Black", "Light Blue"]', 1, '2026-12-21 00:11:33', 'womens-straight-leg-denim-jeans-14', NULL, NULL, NULL),
	(16, 10, 'Women\'s High-Waisted Training Leggings', 'Supportive stretch leggings with a high-rise waistband and smooth fabric for training or everyday wear.', 42.00, NULL, 1, 84, '2026-11-19 09:23:50', 'Women\'s High-Waisted Training Leggings', 84, 'KAKA-SP-002', 'women', 'products/2GSgrlMriGhFNbALMhkGiSebWbCccrMooF558YN4.png', '["S", "M", "L", "XL"]', '["Black", "Navy", "Olive"]', 1, '2026-12-21 00:12:27', 'womens-high-waisted-training-leggings-16', NULL, NULL, NULL),
	(18, 13, 'Women\'s Studio Support Sports Bra', 'A comfortable medium-support sports bra with smooth stretch fabric and a secure studio-ready fit.', 32.00, NULL, 1, 57, '2026-11-19 09:23:50', 'Women\'s Studio Support Sports Bra', 57, 'KAKA-SP-004', 'women', 'products/c6tOsGXkDGM9QNeEW61MYa8GnfRdXUDWY7z5CxbG.png', '["S", "M", "L", "XL"]', '["Black", "White", "Pink"]', 1, '2026-12-21 00:13:19', 'womens-studio-support-sports-bra-18', NULL, NULL, NULL),
	(20, 11, 'Women\'s Lightweight Running Jacket', 'A lightweight, packable running layer with a breathable feel and practical full-zip coverage.', 65.00, 58.00, 1, 30, '2026-11-19 09:23:50', 'Women\'s Lightweight Running Jacket', 30, 'KAKA-SP-006', 'women', 'products/cjGIa3PK3QO0fQH1U8rC8zoisqMikHyXNdV7r89Z.png', '["S", "M", "L", "XL"]', '["Black", "Navy", "Olive"]', 1, '2026-12-21 00:13:58', 'womens-lightweight-running-jacket-20', NULL, NULL, NULL);

-- Dumping structure for table clothing_web.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `image_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`image_id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.product_images: ~0 rows (approximately)

-- Dumping structure for table clothing_web.product_reviews
CREATE TABLE IF NOT EXISTS `product_reviews` (
  `review_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `product_reviews_product_id_foreign` (`product_id`),
  KEY `product_reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.product_reviews: ~0 rows (approximately)

-- Dumping structure for table clothing_web.product_views
CREATE TABLE IF NOT EXISTS `product_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `viewed_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_views_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `product_views_product_id_foreign` (`product_id`),
  KEY `product_views_user_id_viewed_at_index` (`user_id`,`viewed_at`),
  CONSTRAINT `product_views_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `product_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.product_views: ~2 rows (approximately)
REPLACE INTO `product_views` (`id`, `user_id`, `product_id`, `viewed_at`) VALUES
	(3, 2, 20, '2026-11-22 23:19:14');

-- Dumping structure for table clothing_web.referral_attributions
CREATE TABLE IF NOT EXISTS `referral_attributions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `referral_code_id` bigint unsigned NOT NULL,
  `creator_campaign_id` bigint unsigned NOT NULL,
  `creator_profile_id` bigint unsigned NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `device_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'attributed',
  `attributed_at` timestamp NOT NULL,
  `expires_at` timestamp NOT NULL,
  `correlation_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `referral_attributions_order_id_unique` (`order_id`),
  KEY `referral_attributions_referral_code_id_foreign` (`referral_code_id`),
  KEY `referral_attributions_creator_campaign_id_foreign` (`creator_campaign_id`),
  KEY `referral_attributions_creator_profile_id_foreign` (`creator_profile_id`),
  KEY `referral_attributions_user_id_foreign` (`user_id`),
  KEY `referral_attributions_device_hash_attributed_at_index` (`device_hash`,`attributed_at`),
  KEY `referral_attributions_status_expires_at_index` (`status`,`expires_at`),
  CONSTRAINT `referral_attributions_creator_campaign_id_foreign` FOREIGN KEY (`creator_campaign_id`) REFERENCES `creator_campaigns` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `referral_attributions_creator_profile_id_foreign` FOREIGN KEY (`creator_profile_id`) REFERENCES `creator_profiles` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `referral_attributions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE SET NULL,
  CONSTRAINT `referral_attributions_referral_code_id_foreign` FOREIGN KEY (`referral_code_id`) REFERENCES `referral_codes` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `referral_attributions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.referral_attributions: ~0 rows (approximately)

-- Dumping structure for table clothing_web.referral_codes
CREATE TABLE IF NOT EXISTS `referral_codes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `creator_campaign_id` bigint unsigned NOT NULL,
  `code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `referral_codes_code_unique` (`code`),
  KEY `referral_codes_creator_campaign_id_foreign` (`creator_campaign_id`),
  CONSTRAINT `referral_codes_creator_campaign_id_foreign` FOREIGN KEY (`creator_campaign_id`) REFERENCES `creator_campaigns` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.referral_codes: ~0 rows (approximately)

-- Dumping structure for table clothing_web.refund_requests
CREATE TABLE IF NOT EXISTS `refund_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `solution_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `proof_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refund_amount` decimal(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `idempotency_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `refund_requests_idempotency_key_unique` (`idempotency_key`),
  KEY `refund_requests_user_id_status_index` (`user_id`,`status`),
  KEY `refund_requests_order_id_status_index` (`order_id`,`status`),
  CONSTRAINT `refund_requests_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `refund_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.refund_requests: ~0 rows (approximately)

-- Dumping structure for table clothing_web.return_requests
CREATE TABLE IF NOT EXISTS `return_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `return_requests_order_id_user_id_unique` (`order_id`,`user_id`),
  KEY `return_requests_user_id_foreign` (`user_id`),
  CONSTRAINT `return_requests_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  CONSTRAINT `return_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.return_requests: ~0 rows (approximately)

-- Dumping structure for table clothing_web.reviews
CREATE TABLE IF NOT EXISTS `reviews` (
  `review_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`review_id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_product_id_status_index` (`product_id`,`status`),
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.reviews: ~0 rows (approximately)

-- Dumping structure for table clothing_web.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_foreign` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`),
  CONSTRAINT `sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.sessions: ~12 rows (approximately)
REPLACE INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('1t8EB3KblYlj6AQBL505uKdhvAQuq85U8g3tnDCv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJrUmVvSlJkNDU4ZjBYOW1CM1MyYmIxdnE2dm5VRzNvb2J3bk1KYm0wIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwibG9jYWxlIjoiZW4ifQ==', 1797837732),
	('4apimtZEpS2pRSu77TM0BVhiVyZsAEMW42iPP2tF', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJBTzUwZ2hTcmtiaHRVMG5wTThqcXRMd1RSQW56RVRhckVxWXk1TzlkIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2F1dGhcL2dvb2dsZSIsInJvdXRlIjoiYXV0aC5nb29nbGUifSwic3RhdGUiOiJxME8zeEZaWXJKbEw5RjJob2p4UUhtRzF1YWdFOWc2ekJqUXloWHUxIn0=', 1797956867),
	('6xKVFAtwtZmhOCxC3zfqFdeNJOsmv80Fr3JgWmET', NULL, '127.0.0.1', 'curl/8.23.0', 'eyJfdG9rZW4iOiJ0a2k4TWNYV3RtWDFEZTMzTGFRSEhtUmU5VkVOWVRtWEJZM0FFZ3JwIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797498496),
	('DSaEOqJd1rXGf2h9aIXFHCIMptVb7xWz0Cv9sXfn', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIweU92TzFodEhOWlI4NnhuOEcyeWNEVVdENjJPRmUzR2VUdnJnR2NRIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL25vdGlmaWNhdGlvbnNcL3VucmVhZCIsInJvdXRlIjoibm90aWZpY2F0aW9ucy51bnJlYWQifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiOTMxY2ZjYjc3YjYzMmQ3NGVkMTViNjUzZDgyYTc2ZTlmNjMxZjAxZDU1ZjQ4NjM1MGU0NjcwM2ZlNjZlMjZiNyIsImNhcnQiOltdLCJfY2FydF9zeW5jZWRfdXNlcl9pZCI6MiwibG9jYWxlIjoiZW4ifQ==', 1795682858),
	('E5w2EWhHTaa6comUPenziJW6t8Nu8DrsnniAXVLq', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJwekYzdm0xWTdJbWt0TkJ1MnltVEVFa3JIYUtSVmswTkJmdkJXSXBrIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9ub3RpZmljYXRpb25zXC91bnJlYWQiLCJyb3V0ZSI6Im5vdGlmaWNhdGlvbnMudW5yZWFkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2I1NzI5ZWZmZTc0NjhjMzZkNTk3ODAxYzc2OWI0Mjc2MzM0N2Y4Yjk3MGU3NGRmNmViNWQ2MDljNjY3NGU1NCIsImNhcnQiOltdLCJfY2FydF9zeW5jZWRfdXNlcl9pZCI6MX0=', 1797412234),
	('EcGBpES8DglP12c1jEKN94XRDZPYMfxSXFEudrLP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxcm9obUk4eDdOS1pCM0ladG5hNHRIQ2xCTm1KaGE3TzFMVXNNOWUwIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9LCJhbmFseXRpY3NfY29uc2VudCI6dHJ1ZX0=', 1796114265),
	('FSuN9piB7tMweUnhmQqR8J8XIWuufgC9pYDvBWnd', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5c2xLWGQ0TmR2MGJwb2dEZWJaMUJ2bXF0U2hrcnBQcnJsZ2NuT2tGIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2F1dGhcL2dvb2dsZVwvY2FsbGJhY2s/YXV0aHVzZXI9MCZjb2RlPTQlMkYwQWJjbzZVbHlteVlQeGpKUlQxbVpaTy1UcENBVHYzb21leVZCWVRHelZEaVpnWWdlVmdka3VuLWRKdDg4NEl1eUhqektJdyZpc3M9aHR0cHMlM0ElMkYlMkZhY2NvdW50cy5nb29nbGUuY29tJnByb21wdD1ub25lJnNjb3BlPWVtYWlsJTIwcHJvZmlsZSUyMGh0dHBzJTNBJTJGJTJGd3d3Lmdvb2dsZWFwaXMuY29tJTJGYXV0aCUyRnVzZXJpbmZvLmVtYWlsJTIwb3BlbmlkJTIwaHR0cHMlM0ElMkYlMkZ3d3cuZ29vZ2xlYXBpcy5jb20lMkZhdXRoJTJGdXNlcmluZm8ucHJvZmlsZSZzdGF0ZT1kN1FrS2ZGOGVIRWNPeVIyNkxBSUtrM3VXZ0JjSE1zeHZkYmN0bnFYIiwicm91dGUiOiJhdXRoLmdvb2dsZS5jYWxsYmFjayJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NCwicGFzc3dvcmRfaGFzaF93ZWIiOiJlZDFkOWY5NmRlNTg2ZjI0OTIxNDQ0ODc1YTZmZjY1NWU5MTY4ZDA1Y2QwYTRlNDJmZTkxNjNlY2ZkYTI0OGM4IiwiY2FydCI6eyIxMjoyOTgiOjF9LCJfY2FydF9zeW5jZWRfdXNlcl9pZCI6NH0=', 1797521876),
	('ijljWgCGm7Czg6dg3CTLH7wSIhZnyZ9XeK853tF0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJwUFpLZjExRzlwRWhzSGZtMzdsTjV3UmRCMmdWOGRJV3FEWVZHNVlQIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9ub3RpZmljYXRpb25zXC91bnJlYWQiLCJyb3V0ZSI6Im5vdGlmaWNhdGlvbnMudW5yZWFkIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795504895),
	('MhrZBh7JL67R0CFSvZJWMYb3lGtjFDXsutw0bgBg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKVVZ0cFhGa25HNUlMVWowOXRmcVBxUVZYMmRMSklGVDJhWTFMOGtIIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL25vdGlmaWNhdGlvbnNcL3VucmVhZCIsInJvdXRlIjoibm90aWZpY2F0aW9ucy51bnJlYWQifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2I1NzI5ZWZmZTc0NjhjMzZkNTk3ODAxYzc2OWI0Mjc2MzM0N2Y4Yjk3MGU3NGRmNmViNWQ2MDljNjY3NGU1NCJ9', 1797957497),
	('t8PP9kiEJxCDPcLwutftYjct607jPi757Q8EWJ5I', NULL, '127.0.0.1', 'curl/8.23.0', 'eyJfdG9rZW4iOiJHQXlZaVl3bUxoeUdIQTllakRjYmVTNUFHc0E3NDRKcTdhS1NNbHlLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1797499020),
	('xslMx2l5uWed97aGbBTbic8h1OLs0zNPHWP3arM1', NULL, '127.0.0.1', 'curl/8.23.0', 'eyJfdG9rZW4iOiJnQmwzUnNFanQ2YzZVZm45RGp5cHJuRWticEtFVEdBRVhnYWZGYlNBIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797498483),
	('ZYoHKrU4ikntgdQIMdvAcqC8vHOc8ELzOODp2pcZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJyU2lGRG15RldLV0RoQzdPUm81Y2hFbnVxZ1F4c3NkSzh2Q2ZrOUNTIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3Nob3AiLCJyb3V0ZSI6ImNhdGFsb2cuaW5kZXgifSwiYW5hbHl0aWNzX2NvbnNlbnQiOmZhbHNlfQ==', 1797492892);

-- Dumping structure for table clothing_web.store_settings
CREATE TABLE IF NOT EXISTS `store_settings` (
  `setting_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `store_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.store_settings: ~18 rows (approximately)
REPLACE INTO `store_settings` (`setting_id`, `key`, `value`, `created_at`, `updated_at`) VALUES
	(1, 'delivery_fee', '2.50', '2026-11-22 01:33:28', '2026-11-22 01:33:28'),
	(2, 'free_delivery_enabled', '1', '2026-11-22 01:33:28', '2026-11-22 01:33:28'),
	(3, 'free_delivery_min_order', '50.00', '2026-11-22 01:33:28', '2026-11-22 01:33:28'),
	(4, 'delivery_estimated_text', '1-2 business days in Phnom Penh, 2-4 days for provinces', '2026-11-22 01:33:28', '2026-11-22 01:33:28'),
	(5, 'store_name', 'Fashion', '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(6, 'favicon_url', 'settings/qughChZuwbMIlbEOs04rzcxA6zFWBvHBqYaVpZSg.ico', '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(7, 'about_content', NULL, '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(8, 'footer_text', NULL, '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(9, 'contact_email', 'jahnang31@gmail.com', '2026-12-22 00:14:44', '2026-12-22 00:16:26'),
	(10, 'contact_phone', '010497859', '2026-12-22 00:14:44', '2026-12-22 00:16:26'),
	(11, 'contact_address', 'NIB', '2026-12-22 00:14:44', '2026-12-22 00:16:26'),
	(12, 'currency_symbol', '$', '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(13, 'currency_exchange_rate', '4100.0001', '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(14, 'tax_rate', '0', '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(15, 'bank_transfer_bank_name', 'Fashion', '2026-12-22 00:14:44', '2026-12-22 00:21:58'),
	(16, 'bank_transfer_account_name', 'HOUT NANG', '2026-12-22 00:14:44', '2026-12-22 00:21:58'),
	(17, 'bank_transfer_account_number', NULL, '2026-12-22 00:14:44', '2026-12-22 00:14:44'),
	(18, 'privacy_consent_policy', NULL, '2026-12-22 00:14:44', '2026-12-22 00:14:44');

-- Dumping structure for table clothing_web.tailoring_bids
CREATE TABLE IF NOT EXISTS `tailoring_bids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `custom_clothing_request_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proposal` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tailoring_bids_custom_clothing_request_id_user_id_unique` (`custom_clothing_request_id`,`user_id`),
  KEY `tailoring_bids_user_id_foreign` (`user_id`),
  CONSTRAINT `tailoring_bids_custom_clothing_request_id_foreign` FOREIGN KEY (`custom_clothing_request_id`) REFERENCES `custom_clothing_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tailoring_bids_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.tailoring_bids: ~0 rows (approximately)

-- Dumping structure for table clothing_web.users
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `settings` json DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `privacy_consent_at` timestamp NULL DEFAULT NULL,
  `analytics_consent` tinyint(1) NOT NULL DEFAULT '0',
  `wallet_balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_verified_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_google_id_index` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.users: ~3 rows (approximately)
REPLACE INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `phone_number`, `password_hash`, `gender`, `date_of_birth`, `role`, `created_at`, `name`, `phone`, `password`, `profile_image`, `status`, `settings`, `country`, `city`, `email_verified_at`, `remember_token`, `updated_at`, `privacy_consent_at`, `analytics_consent`, `wallet_balance`, `google_id`, `avatar`, `phone_verified_at`) VALUES
	(1, 'Admin', '', 'admin@fashion.com', NULL, '$2y$12$bJfC0Q7g0myfvGSxfE/Vue8kBt90.V3s7apRC7cbnGvVAWbpGjE76', NULL, NULL, 'admin', '2026-11-19 09:58:46', 'Admin', NULL, '$2y$12$bJfC0Q7g0myfvGSxfE/Vue8kBt90.V3s7apRC7cbnGvVAWbpGjE76', NULL, 'active', NULL, NULL, NULL, NULL, 'PieCUSg33Pb7mE80yNwiWfsJ81M4pfDd3qA0XpOsc89KinoxqMjkFk3OK8mv', '2026-11-22 00:09:18', NULL, 1, 0.00, NULL, NULL, NULL),
	(2, 'Customer', 'User', 'user@fashion.com', '+85510497859', '$2y$12$o70aHQ85erYwW4aWCaO67.V4kxpqykTWI3MAK/JXIHhWuA1bTolJC', 'male', '2005-11-11', 'user', '2026-11-19 09:59:36', 'Customer User', '+85510497859', '$2y$12$o70aHQ85erYwW4aWCaO67.V4kxpqykTWI3MAK/JXIHhWuA1bTolJC', 'profiles/DPrkqkGVDOCtQhUHYAnrgF7F41yJinxc8AdH6sxZ.jpg', 'active', '{"language": "Khmer", "offers_sms": false, "offers_push": false, "offers_email": false, "offers_whatsapp": false}', NULL, 'phnom penh', NULL, 'ILExhxGiPS9wcPyseycnWzyCjgXgD0bfChrlMAcPM4q03bK47pwENxl4Yj2I', '2026-11-26 00:41:22', NULL, 1, 0.00, NULL, NULL, NULL),
	(3, 'Jah', 'Nang', 'jahnang31@gmail.com', NULL, '$2y$12$93gHp5a7lFy2W0FvJI0deOErayqMZ8rEtecx2OIq7bTDymVMdppBa', NULL, NULL, 'customer', '2026-11-24 00:17:50', 'Jah Nang', NULL, '$2y$12$93gHp5a7lFy2W0FvJI0deOErayqMZ8rEtecx2OIq7bTDymVMdppBa', 'profiles/z6CT3vM45FB2DHWrhBzxZzejC8s07dHoCiNMIhTU.jpg', 'active', NULL, NULL, NULL, '2026-11-24 00:17:49', 'y356qlK40h24xJCXd628aRYh8dksQdm6yUpAlPF0aKy0byW8b4zVuo6uxYAo', '2026-11-24 01:45:02', NULL, 0, 0.00, '107509925850366438580', 'https://lh3.googleusercontent.com/a/ACg8ocLtyeRKaOQwkowGA03DDOueXZekWYqnxdzkZiWZ-7tzK-6YRw=s96-c', NULL),
	(4, 'Xin', '', 'anhnang493@gmail.com', NULL, '$2y$12$CaTeeb9b2xZUKwC0wVjEpuC36GgjybmWiMEwIyOk97cV8fAtFJWUC', 'male', '2005-11-11', 'customer', '2026-12-08 01:40:53', 'Xin', NULL, '$2y$12$CaTeeb9b2xZUKwC0wVjEpuC36GgjybmWiMEwIyOk97cV8fAtFJWUC', 'profiles/I4ebH6f1I6Hxqz8j77wWF7asfNHFDznJBJkQMrSw.jpg', 'active', '{"language": "English", "offers_sms": false, "offers_push": false, "offers_email": false, "offers_whatsapp": false}', NULL, 'Phnom Penh', '2026-12-08 01:40:53', 'GPEod4hjf3Ao3ybpCIR3rmKZuyPw1UMZmb3wlMuAcKJXrdUZEM47PLc4ow8L', '2026-12-17 23:54:52', NULL, 1, 0.00, '104356751583823154816', 'https://lh3.googleusercontent.com/a/ACg8ocKo_AqlttuyarVnouOgvYPjgtYmOJtAYIRJC15aIQpjyu2xXnTPng=s96-c', NULL),
	(5, 'chilla', 'sava', 'chilla@staff.com', '0123456789', '$2y$12$/McLLD6AzoIAozAlRXuMWuZOWXngQlUAC1Xk6dqOtft7XR4r/rflK', 'female', NULL, 'staff', '2026-12-17 00:10:29', 'chilla sava', '0123456789', '$2y$12$/McLLD6AzoIAozAlRXuMWuZOWXngQlUAC1Xk6dqOtft7XR4r/rflK', NULL, 'active', NULL, 'Cambodia', 'phnom penh', NULL, 'Tr9F9dQu0kT1VrexSczFR5KANjENFDjdDtQ5P69wDpo3olRAGoGBhxyIn1F7', '2026-12-17 00:22:11', NULL, 1, 0.00, NULL, NULL, NULL),
	(6, 'Boii', 'SAD', 'boiisad1303@gmail.com', NULL, '$2y$12$XxEx3HMwe8CptGGsiXGCpOsRYWIrndfZ/.YsTomBJyjDfiflZKVR6', NULL, NULL, 'customer', '2026-12-17 09:06:33', 'Boii SAD', NULL, '$2y$12$XxEx3HMwe8CptGGsiXGCpOsRYWIrndfZ/.YsTomBJyjDfiflZKVR6', NULL, 'active', NULL, NULL, NULL, '2026-12-17 09:06:33', 'EFleHxagwRgxLzvur0Ibtx0wHwkBnSiot5HDYCt5VyceoxCb95cSpk5SV5cn', '2026-12-17 09:06:33', NULL, 0, 0.00, '105719913417937722048', 'https://lh3.googleusercontent.com/a/ACg8ocJAqvYiAyWxSUVlgsGBbBZITIjgopSfujqE2Uahu1veuD0fjbM=s96-c', NULL);

-- Dumping structure for table clothing_web.user_addresses
CREATE TABLE IF NOT EXISTS `user_addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province_city` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district_khan` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_addresses_user_id_is_default_index` (`user_id`,`is_default`),
  CONSTRAINT `user_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.user_addresses: ~1 rows (approximately)
REPLACE INTO `user_addresses` (`id`, `user_id`, `label`, `recipient_name`, `phone`, `province_city`, `district_khan`, `address_line`, `latitude`, `longitude`, `is_default`, `created_at`, `updated_at`) VALUES
	(1, 2, 'Home', 'Customer User', '+85510497859', 'Phnom Penh', 'បឹងទំពុន', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', 11.5221471, 104.9072442, 1, '2026-11-22 02:12:48', '2026-11-22 02:12:48'),
	(3, 4, 'Home', 'Xin', '010497859', 'Phnom Penh', 'បឹងទំពុន', 'New York Street, Tnaut Chrum 3 Community, បឹងទំពុន, Sangkat Boeng Tumpun 2, Khan Mean Chey, Phnom Penh, 120606, Cambodia', 11.5221623, 104.9072062, 1, '2026-12-16 09:32:21', '2026-12-16 09:32:21');

-- Dumping structure for table clothing_web.user_events
CREATE TABLE IF NOT EXISTS `user_events` (
  `user_event_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` json NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_event_id`),
  UNIQUE KEY `user_events_event_id_unique` (`event_id`),
  KEY `user_events_user_id_foreign` (`user_id`),
  KEY `user_events_event_name_created_at_index` (`event_name`,`created_at`),
  KEY `user_events_session_id_index` (`session_id`),
  CONSTRAINT `user_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.user_events: ~46 rows (approximately)
REPLACE INTO `user_events` (`user_event_id`, `event_id`, `user_id`, `session_id`, `event_name`, `payload`, `created_at`) VALUES
	(1, '2c1a72c5-547d-4dd8-91f2-82814ef174a7', NULL, 'hJZtK1H7T9o6lkYtkTvI425OUb1wcU3tTH3UAs47', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 15}', '2026-11-20 08:12:18'),
	(2, '2f3028a9-0673-4dcc-b7ae-6132d1726ba3', NULL, 'hJZtK1H7T9o6lkYtkTvI425OUb1wcU3tTH3UAs47', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-20 08:40:36'),
	(3, 'f1cba52a-53c7-4f93-9915-e68b88c376a5', NULL, 'hJZtK1H7T9o6lkYtkTvI425OUb1wcU3tTH3UAs47', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-20 08:40:45'),
	(4, '4e2d15f2-2743-48b5-9cc9-4d74675bc6d1', NULL, 'hJZtK1H7T9o6lkYtkTvI425OUb1wcU3tTH3UAs47', 'ProductViewed', '{"product_id": 20}', '2026-11-20 08:42:22'),
	(5, 'c93c28a2-13f7-4cee-b715-74b752eba02a', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'ProductViewed', '{"product_id": 20}', '2026-11-20 08:58:08'),
	(6, '20bfa55e-6654-4f79-9cd9-731fe2a0c0bb', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-20 08:58:14'),
	(7, 'b9d9354b-d025-48bd-8b66-1b126db46316', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'ProductViewed', '{"product_id": 20}', '2026-11-20 09:00:18'),
	(8, '9a47f4d0-4124-4666-abad-c0ef405f1f49', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-20 09:00:20'),
	(9, '1aad3360-7fb0-4e6c-bdb6-2c8dc0d0e261', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'ProductViewed', '{"product_id": 20}', '2026-11-20 09:02:33'),
	(10, 'e7cd9c7e-65f4-435f-a7be-a2a358186130', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'ProductViewed', '{"product_id": 20}', '2026-11-20 09:02:36'),
	(11, '4f225b1e-b1a1-4efe-9d5e-f0fc219346b1', NULL, 'RmKMirZvyXAqVADEb5FDI9Qismbrew6YBeTG3rjX', 'ProductViewed', '{"product_id": 20}', '2026-11-20 09:06:09'),
	(12, '215f7a3f-7151-41fa-b7ac-8cdedff93e4c', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 22:56:26'),
	(13, '9bb5428e-b351-4dc7-933d-bc35273e5bf0', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-21 23:02:55'),
	(14, 'f0b8247e-37bf-4204-b7f6-21d8a96a85aa', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 23:03:04'),
	(15, '6d78dc14-e6c3-441c-b49d-9d1fde8c0a8b', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-21 23:07:32'),
	(16, '5417ca00-9a76-4f38-a500-a39c0c25f554', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-21 23:07:41'),
	(17, 'd487a643-bd6b-49f6-b748-ce86b8357ce1', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'ProductViewed', '{"product_id": 20}', '2026-11-22 00:09:32'),
	(18, '9c2fe122-b7d2-4ec0-bcc7-2b47e796ef29', 2, 'CGh6LOVXOqxxYZ8JpDcrwi3mjBpi1aUisi83rGTp', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 00:09:35'),
	(19, '80545562-3b3b-4b17-bf9c-578dd45f0e56', 2, '47S0080CaEM0VukwpFv3mgU4T4SZ86XYKRwmGEBz', 'ProductViewed', '{"product_id": 12}', '2026-11-22 01:16:45'),
	(20, 'c90b80ca-d81c-4848-8a62-cfbedfa62d72', 2, '47S0080CaEM0VukwpFv3mgU4T4SZ86XYKRwmGEBz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:16:51'),
	(21, 'ddeae6fd-bd95-4cfd-a5f5-a219dbc9928b', NULL, 'Er2mf8ZsWHiBskCT0jCYmB9zIELBzleh4xt1h0jv', 'SearchPerformed', '{"query": "shirt"}', '2026-11-22 01:23:10'),
	(22, '7cf47d3d-0bb4-4869-b0fc-659f90dab2a3', 1, 'iZfAzwKZlSKFR1wOo7Wu4Tchh5b7kTuI8OA4bqFw', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:33:37'),
	(23, '32ab3246-93b5-44e6-b977-c9fb6428b347', 2, '1siMwH2351agQlMGqcDgcFwGL9J0mwIx51n4cKjl', 'ProductViewed', '{"product_id": 12}', '2026-11-22 01:34:03'),
	(24, 'e2cfddf3-d70f-4d99-bf67-95d00e337706', 2, '1siMwH2351agQlMGqcDgcFwGL9J0mwIx51n4cKjl', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 01:34:16'),
	(25, 'ff90b2cd-001f-464f-8a93-e488f08aabbd', 2, '1siMwH2351agQlMGqcDgcFwGL9J0mwIx51n4cKjl', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 02:30:12'),
	(26, '7d24c75e-d7d9-4fda-8a9b-78f6ac5c2364', 2, '1siMwH2351agQlMGqcDgcFwGL9J0mwIx51n4cKjl', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 02:39:12'),
	(27, '9d71afd3-a07e-4d53-8624-c25a1e0fcc6c', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 07:59:58'),
	(28, 'ab244d0e-2a66-4c05-93c3-ccbcb4e09c34', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.set", "quantity": 2, "product_id": 12}', '2026-11-22 09:26:50'),
	(29, 'da89a2dc-b073-4ebb-9a11-8ae7c9ea506c', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 09:46:59'),
	(30, '43dcd2b8-9e39-4c36-ae6f-996b2716243a', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 09:47:02'),
	(31, '9d857185-0a84-4b6c-943d-26b85bf042dd', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 19}', '2026-11-22 09:47:07'),
	(32, '933c3cca-0500-4cd5-83c3-959e6df9e777', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.set", "quantity": 1, "product_id": 12}', '2026-11-22 22:57:08'),
	(33, 'b6d111df-84df-4ed4-8320-c6e46ddc7c7b', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.remove", "quantity": 0, "product_id": 19}', '2026-11-22 22:57:20'),
	(34, '4ed54590-7339-432a-8d7d-92c904bfbef1', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:22'),
	(35, '9d53a580-849d-45d9-aecb-377487755b13', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:22'),
	(36, 'cbc99135-b422-4b8c-8d38-e0357a2314a5', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.set", "quantity": 1, "product_id": 20}', '2026-11-22 22:57:24'),
	(37, '1b136ce8-05b5-46f0-b848-48b8d945d1bd', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.remove", "quantity": 0, "product_id": 20}', '2026-11-22 22:57:26'),
	(38, '8ddbeca1-0ca4-47a3-9298-d5922728f638', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 22:59:04'),
	(39, '53dece20-b1b2-4aa9-af9c-da74497bcc55', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-11-22 22:59:22'),
	(40, '6051e6dc-ab1e-4924-948a-3f012f18331a', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 23:05:31'),
	(41, 'b5a394f1-0c83-4a30-b206-7555f8df2948', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 20}', '2026-11-22 23:15:32'),
	(42, '3e9fd572-9a5f-4d30-878b-bf2cec5417ab', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'CartChanged', '{"action": "cart.remove", "quantity": 0, "product_id": 20}', '2026-11-22 23:15:41'),
	(43, 'b1e45797-c229-4f49-85e2-a181beeea8b1', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'ProductViewed', '{"product_id": 20}', '2026-11-22 23:19:14'),
	(44, '4248ce6e-4b6f-44d2-8e2b-d004d92e8dac', 2, 'yg3GdDNrsfhrbdMaWDHx6oau0SIVpONOSYDrgPlz', 'ProductViewed', '{"product_id": 19}', '2026-11-22 23:19:20'),
	(45, 'be6ff653-f2c9-425f-b839-61860b074664', 4, 'uXYrJDmWThymJQ7qHfqv75QS8ngPBJaMbOXfXVLe', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 07:52:26'),
	(46, 'a64633e5-0114-4b40-ae01-e9d235671e2d', 4, 'RAPOSJGJVPSA2X4eS6euF8JzP8h9bZTiskhVth1R', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 08:43:27'),
	(47, '03b34f23-7fc0-4c67-817a-9fb959489314', 4, 'RAPOSJGJVPSA2X4eS6euF8JzP8h9bZTiskhVth1R', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 08:50:34'),
	(48, '44429e4d-77ec-4327-8bb7-c11a58c0f631', 4, 'RAPOSJGJVPSA2X4eS6euF8JzP8h9bZTiskhVth1R', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:03:14'),
	(49, '2732284d-858a-4cfb-a6bf-af79a8a02101', 4, 'RAPOSJGJVPSA2X4eS6euF8JzP8h9bZTiskhVth1R', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:07:13'),
	(50, '255c169c-a920-49f2-9fc8-efeca3e96320', 4, 'RAPOSJGJVPSA2X4eS6euF8JzP8h9bZTiskhVth1R', 'CartChanged', '{"action": "cart.add", "quantity": 1, "product_id": 12}', '2026-12-16 09:08:41');

-- Dumping structure for table clothing_web.user_follows
CREATE TABLE IF NOT EXISTS `user_follows` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `followable_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `followable_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_follows_user_id_followable_type_followable_id_unique` (`user_id`,`followable_type`,`followable_id`),
  CONSTRAINT `user_follows_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.user_follows: ~0 rows (approximately)

-- Dumping structure for table clothing_web.variants
CREATE TABLE IF NOT EXISTS `variants` (
  `variant_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `size` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`variant_id`),
  UNIQUE KEY `variants_product_id_size_color_unique` (`product_id`,`size`,`color`),
  CONSTRAINT `variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=721 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.variants: ~156 rows (approximately)
REPLACE INTO `variants` (`variant_id`, `product_id`, `size`, `color`, `stock`, `price`, `image_url`, `created_at`, `updated_at`) VALUES
	(334, 2, 'L', 'Beige', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(335, 2, 'L', 'Black', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(336, 2, 'L', 'White', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(337, 2, 'M', 'Beige', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(338, 2, 'M', 'Black', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(339, 2, 'M', 'White', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(340, 2, 'S', 'Beige', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(341, 2, 'S', 'Black', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(342, 2, 'S', 'White', 5, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(343, 2, 'XL', 'Beige', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(344, 2, 'XL', 'Black', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(345, 2, 'XL', 'White', 4, NULL, NULL, '2026-12-16 23:58:34', '2026-12-16 23:58:34'),
	(385, 12, 'L', 'Beige', 0, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(386, 12, 'L', 'Black', 0, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(387, 12, 'L', 'Navy', 0, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(388, 12, 'M', 'Beige', 1, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(389, 12, 'M', 'Black', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(390, 12, 'M', 'Navy', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(391, 12, 'S', 'Beige', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(392, 12, 'S', 'Black', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(393, 12, 'S', 'Navy', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(394, 12, 'XL', 'Beige', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(395, 12, 'XL', 'Black', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(396, 12, 'XL', 'Navy', 3, NULL, NULL, '2026-12-17 00:00:39', '2026-12-17 00:00:39'),
	(574, 13, 'L', 'Black', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(575, 13, 'L', 'Khaki', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(576, 13, 'L', 'Olive', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(577, 13, 'M', 'Black', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(578, 13, 'M', 'Khaki', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(579, 13, 'M', 'Olive', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(580, 13, 'S', 'Black', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(581, 13, 'S', 'Khaki', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(582, 13, 'S', 'Olive', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(583, 13, 'XL', 'Black', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(584, 13, 'XL', 'Khaki', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(585, 13, 'XL', 'Olive', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(586, 13, 'XXL', 'Black', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(587, 13, 'XXL', 'Khaki', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(588, 13, 'XXL', 'Olive', 3, NULL, NULL, '2026-12-21 00:10:59', '2026-12-21 00:10:59'),
	(589, 14, 'L', 'Black', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(590, 14, 'L', 'Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(591, 14, 'L', 'Light Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(592, 14, 'M', 'Black', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(593, 14, 'M', 'Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(594, 14, 'M', 'Light Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(595, 14, 'S', 'Black', 7, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(596, 14, 'S', 'Blue', 7, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(597, 14, 'S', 'Light Blue', 7, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(598, 14, 'XL', 'Black', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(599, 14, 'XL', 'Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(600, 14, 'XL', 'Light Blue', 6, NULL, NULL, '2026-12-21 00:11:33', '2026-12-21 00:11:33'),
	(616, 16, 'L', 'Black', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(617, 16, 'L', 'Navy', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(618, 16, 'L', 'Olive', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(619, 16, 'M', 'Black', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(620, 16, 'M', 'Navy', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(621, 16, 'M', 'Olive', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(622, 16, 'S', 'Black', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(623, 16, 'S', 'Navy', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(624, 16, 'S', 'Olive', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(625, 16, 'XL', 'Black', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(626, 16, 'XL', 'Navy', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(627, 16, 'XL', 'Olive', 7, NULL, NULL, '2026-12-21 00:12:27', '2026-12-21 00:12:27'),
	(628, 18, 'L', 'Black', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(629, 18, 'L', 'Pink', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(630, 18, 'L', 'White', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(631, 18, 'M', 'Black', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(632, 18, 'M', 'Pink', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(633, 18, 'M', 'White', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(634, 18, 'S', 'Black', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(635, 18, 'S', 'Pink', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(636, 18, 'S', 'White', 5, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(637, 18, 'XL', 'Black', 4, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(638, 18, 'XL', 'Pink', 4, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(639, 18, 'XL', 'White', 4, NULL, NULL, '2026-12-21 00:13:19', '2026-12-21 00:13:19'),
	(640, 20, 'L', 'Black', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(641, 20, 'L', 'Navy', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(642, 20, 'L', 'Olive', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(643, 20, 'M', 'Black', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(644, 20, 'M', 'Navy', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(645, 20, 'M', 'Olive', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(646, 20, 'S', 'Black', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(647, 20, 'S', 'Navy', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(648, 20, 'S', 'Olive', 3, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(649, 20, 'XL', 'Black', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(650, 20, 'XL', 'Navy', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(651, 20, 'XL', 'Olive', 2, NULL, NULL, '2026-12-21 00:13:58', '2026-12-21 00:13:58'),
	(667, 3, 'L', 'Light Blue', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(668, 3, 'L', 'Navy', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(669, 3, 'L', 'White', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(670, 3, 'M', 'Light Blue', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(671, 3, 'M', 'Navy', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(672, 3, 'M', 'White', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(673, 3, 'S', 'Light Blue', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(674, 3, 'S', 'Navy', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(675, 3, 'S', 'White', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(676, 3, 'XL', 'Light Blue', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(677, 3, 'XL', 'Navy', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(678, 3, 'XL', 'White', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(679, 3, 'XXL', 'Light Blue', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(680, 3, 'XXL', 'Navy', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(681, 3, 'XXL', 'White', 4, NULL, NULL, '2026-12-21 00:14:53', '2026-12-21 00:14:53'),
	(682, 4, 'L', 'Beige', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(683, 4, 'L', 'Olive', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(684, 4, 'L', 'White', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(685, 4, 'M', 'Beige', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(686, 4, 'M', 'Olive', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(687, 4, 'M', 'White', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(688, 4, 'S', 'Beige', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(689, 4, 'S', 'Olive', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(690, 4, 'S', 'White', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(691, 4, 'XL', 'Beige', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(692, 4, 'XL', 'Olive', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(693, 4, 'XL', 'White', 4, NULL, NULL, '2026-12-21 00:15:16', '2026-12-21 00:15:16'),
	(694, 7, 'L', 'Black', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(695, 7, 'L', 'Gray', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(696, 7, 'L', 'Navy', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(697, 7, 'M', 'Black', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(698, 7, 'M', 'Gray', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(699, 7, 'M', 'Navy', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(700, 7, 'S', 'Black', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(701, 7, 'S', 'Gray', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(702, 7, 'S', 'Navy', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(703, 7, 'XL', 'Black', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(704, 7, 'XL', 'Gray', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(705, 7, 'XL', 'Navy', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(706, 7, 'XXL', 'Black', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(707, 7, 'XXL', 'Gray', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(708, 7, 'XXL', 'Navy', 3, NULL, NULL, '2026-12-21 00:15:49', '2026-12-21 00:15:49'),
	(709, 8, 'L', 'Beige', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(710, 8, 'L', 'Black', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(711, 8, 'L', 'Gray', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(712, 8, 'M', 'Beige', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(713, 8, 'M', 'Black', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(714, 8, 'M', 'Gray', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(715, 8, 'S', 'Beige', 4, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(716, 8, 'S', 'Black', 4, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(717, 8, 'S', 'Gray', 4, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(718, 8, 'XL', 'Beige', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(719, 8, 'XL', 'Black', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11'),
	(720, 8, 'XL', 'Gray', 3, NULL, NULL, '2026-12-21 00:16:11', '2026-12-21 00:16:11');

-- Dumping structure for table clothing_web.wallet_transactions
CREATE TABLE IF NOT EXISTS `wallet_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `khqr_md5` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_verified_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallet_transactions_khqr_md5_unique` (`khqr_md5`),
  KEY `wallet_transactions_user_id_created_at_index` (`user_id`,`created_at`),
  CONSTRAINT `wallet_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.wallet_transactions: ~0 rows (approximately)

-- Dumping structure for table clothing_web.wishlists
CREATE TABLE IF NOT EXISTS `wishlists` (
  `wishlist_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`wishlist_id`),
  KEY `wishlists_user_id_foreign` (`user_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.wishlists: ~0 rows (approximately)

-- Dumping structure for table clothing_web.wishlist_items
CREATE TABLE IF NOT EXISTS `wishlist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlist_items_user_id_product_id_unique` (`user_id`,`product_id`),
  KEY `wishlist_items_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlist_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table clothing_web.wishlist_items: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
