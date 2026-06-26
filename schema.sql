-- Database schema for Sesca.me URL shortener
-- Only the table definition, no data
DROP TABLE IF EXISTS `urls`;
CREATE TABLE `urls` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `long_url` TEXT NOT NULL,
  `short_code` VARCHAR(50) NOT NULL UNIQUE,
  `clicks` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
