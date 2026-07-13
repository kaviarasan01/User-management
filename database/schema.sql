-- --------------------------------------------------------------
-- Unique User Management API — Database Schema
-- renamed/expanded for standalone user-account management.
-- Note: no `session` table needed — JWTs are stateless.
-- --------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS user_mgmt_api
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE user_mgmt_api;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `username`    VARCHAR(45)  NOT NULL,
  `email`       VARCHAR(100) NOT NULL,
  `password`    VARCHAR(255) NOT NULL COMMENT 'bcrypt hash',
  `active`      TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username_UNIQUE` (`username`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
