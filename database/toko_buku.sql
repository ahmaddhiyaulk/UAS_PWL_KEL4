-- =============================================================
-- Database SQL: TB. Nusantara Ilmu (Toko Buku + Payment Gateway)
-- Generated: 2026-11-27 21:51:52
-- Compatible with MySQL 8.0+ / MariaDB 10.4+ (Laragon / XAMPP)
-- =============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `toko_buku` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `toko_buku`;

DROP TABLE IF EXISTS `transaction_items`;
DROP TABLE IF EXISTS `transactions`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

create table `users` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `email_verified_at` timestamp null, `password` varchar(255) not null, `remember_token` varchar(100) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `users` add unique `users_email_unique`(`email`);
create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `sessions` add index `sessions_user_id_index`(`user_id`);
alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);
create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `cache` add index `cache_expiration_index`(`expiration`);
create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `cache_locks` add index `cache_locks_expiration_index`(`expiration`);
create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` smallint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `jobs` add index `jobs_queue_index`(`queue`);
create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` varchar(255) not null, `queue` varchar(255) not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `failed_jobs` add index `failed_jobs_connection_queue_failed_at_index`(`connection`, `queue`, `failed_at`);
alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);
alter table `users` add `role` varchar(255) not null default 'pembeli' after `password`;
alter table `users` add `phone` varchar(255) null;
alter table `users` add `is_active` tinyint(1) not null default '1';
create table `categories` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `description` text null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `categories` add unique `categories_name_unique`(`name`);
alter table `categories` add `code_prefix` varchar(10) null after `name`;
alter table `categories` add unique `categories_code_prefix_unique`(`code_prefix`);
create table `books` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(255) not null, `title` varchar(255) not null, `author` varchar(255) not null, `publisher` varchar(255) null, `year` smallint unsigned null, `category_id` bigint unsigned not null, `buy_price` bigint unsigned not null default '0', `sell_price` bigint unsigned not null default '0', `stock` int unsigned not null default '0', `cover` varchar(255) null, `description` text null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `books` add constraint `books_category_id_foreign` foreign key (`category_id`) references `categories` (`id`) on delete restrict;
alter table `books` add unique `books_code_unique`(`code`);
create table `transactions` (`id` bigint unsigned not null auto_increment primary key, `invoice_no` varchar(255) not null, `user_id` bigint unsigned null, `cashier_id` bigint unsigned null, `channel` varchar(255) not null default 'kasir', `customer_name` varchar(255) null, `total` bigint unsigned not null default '0', `paid_amount` bigint unsigned not null default '0', `change_amount` bigint unsigned not null default '0', `payment_method` varchar(255) not null default 'cash', `payment_detail` varchar(255) null, `payment_status` varchar(255) not null default 'pending', `order_status` varchar(255) not null default 'selesai', `pickup_method` varchar(255) null, `note` text null, `snap_token` varchar(255) null, `paid_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `transactions` add constraint `transactions_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `transactions` add constraint `transactions_cashier_id_foreign` foreign key (`cashier_id`) references `users` (`id`) on delete set null;
alter table `transactions` add unique `transactions_invoice_no_unique`(`invoice_no`);
create table `transaction_items` (`id` bigint unsigned not null auto_increment primary key, `transaction_id` bigint unsigned not null, `book_id` bigint unsigned null, `title` varchar(255) not null, `price` bigint unsigned not null, `qty` int unsigned not null, `subtotal` bigint unsigned not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci';
alter table `transaction_items` add constraint `transaction_items_transaction_id_foreign` foreign key (`transaction_id`) references `transactions` (`id`) on delete cascade;
alter table `transaction_items` add constraint `transaction_items_book_id_foreign` foreign key (`book_id`) references `books` (`id`) on delete set null;

-- Data untuk tabel `migrations`
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4, '2026_11_24_000001_add_fields_to_users_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5, '2026_11_24_000002_create_categories_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6, '2026_11_24_000003_create_books_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7, '2026_11_24_000004_create_transactions_table', 1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8, '2026_11_29_000001_add_code_prefix_to_categories_table', 1);

-- Data untuk tabel `users`
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `is_active`) VALUES (1, 'Admin Toko', 'admin@toko.test', NULL, '$2y$12$HDDPMROsoV2hBg7.tmoSdOfe1xKvXTFBNbghxE8ZN9fqSoJ7XWLFC', NULL, '2026-11-27 21:51:50', '2026-11-27 21:51:50', 'admin', '081200000001', 1);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `is_active`) VALUES (2, 'Dhiya Kasir', 'kasir@toko.test', NULL, '$2y$12$u4ctrflaFIpruTK7g6zfDukIUZH2DgsYTRZS6c.v35hdBzY4FrxGm', NULL, '2026-11-27 21:51:51', '2026-11-27 21:51:51', 'kasir', '081200000002', 1);
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `phone`, `is_active`) VALUES (3, 'Resta Pembeli', 'pembeli@toko.test', NULL, '$2y$12$Q.e8l1F2gfyoJM8nbGdOn.eOB/n7KBY1jAaIRsl/EDdqvd02ADq42', NULL, '2026-11-27 21:51:51', '2026-11-27 21:51:51', 'pembeli', '081200000003', 1);





SET FOREIGN_KEY_CHECKS = 1;
