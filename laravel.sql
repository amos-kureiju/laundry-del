USE laundry_del;

-- 1. Tabel USERS (untuk Login dan Admin Role)
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` TINYINT(1) NOT NULL DEFAULT '0', -- Kolom kunci untuk menentukan peran (0=User, 1=Admin)
  `remember_token` VARCHAR(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

---

-- 2. Tabel ORDERS (untuk Data Laundry)
CREATE TABLE `orders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL, -- Foreign key ke tabel users
  `customer_name` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dormitory` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `clothing_list` TEXT COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` DECIMAL(8,2) NOT NULL,
  `status` VARCHAR(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu', -- Status: Menunggu, Diproses, Selesai
  `total_amount` DECIMAL(8,2) DEFAULT '0.00', -- Kolom optional, jika Anda ingin menghitung biaya
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

---

-- 3. Tabel MIGRATIONS (Wajib ada di Laravel)
CREATE TABLE `migrations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (NAME, email, PASSWORD, is_admin, created_at, updated_at) 
VALUES (
  'Super Admin',
  'admin@laundrydel.com',
  '$2y$10$wT0XQ4D7lH/B/Q.Y1J0eL.E8o/k2w9tP/V1S6J.E8C/xT.x6z.V.', -- HASH untuk 'Admin123!'
  1,
  NOW(),
  NOW()
);

ALTER TABLE users ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER PASSWORD;

ALTER TABLE users ADD COLUMN nim VARCHAR(15) NULL AFTER email;
-- Tambahkan nim jika tidak ada (Penting untuk Fitur Profil)
ALTER TABLE users ADD COLUMN nim VARCHAR(15) NULL AFTER email;