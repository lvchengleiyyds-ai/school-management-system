-- =============================================================================
-- St Alphonsus Primary School - Full database export (use this file for one-step import)
-- Import instructions: see DATABASE_IMPORT.md
-- Command line: mysql -u root -p < full_export.sql
-- phpMyAdmin: select this file then click "Go"
-- =============================================================================

CREATE DATABASE IF NOT EXISTS st_alphonsus_school;
USE st_alphonsus_school;

-- Source: schema.sql + sample_data.sql (see those files for structure)

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
use st_alphonsus_school;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `pupil_parent`;
DROP TABLE IF EXISTS `pupils`;
DROP TABLE IF EXISTS `classes`;
DROP TABLE IF EXISTS `teachers`;
DROP TABLE IF EXISTS `parents`;

CREATE TABLE `teachers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `annual_salary` DECIMAL(10,2) DEFAULT NULL,
  `background_check` ENUM('pending','passed','failed') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `classes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `capacity` INT UNSIGNED NOT NULL DEFAULT 30,
  `teacher_id` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_teacher_id` (`teacher_id`),
  CONSTRAINT `fk_classes_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `parents` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `telephone` VARCHAR(20) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pupils` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `medical_info` TEXT DEFAULT NULL,
  `class_id` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_pupils_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `pupil_parent` (
  `pupil_id` INT UNSIGNED NOT NULL,
  `parent_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`pupil_id`, `parent_id`),
  CONSTRAINT `fk_pp_pupil` FOREIGN KEY (`pupil_id`) REFERENCES `pupils` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pp_parent` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','teacher','parent','pupil') NOT NULL,
  `role_id` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username_role` (`username`, `role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `teachers` (`name`, `address`, `phone`, `annual_salary`, `background_check`) VALUES
('Mrs Sarah Jones', '10 Oak Lane, Manchester', '0161 555 1001', 32000.00, 'passed'),
('Mr David Smith', '22 Elm Street, Manchester', '0161 555 1002', 33500.00, 'passed'),
('Miss Emma Wilson', '5 Maple Road, Manchester', '0161 555 1003', 31000.00, 'passed'),
('Mr James Brown', '8 Cedar Close, Manchester', '0161 555 1004', 32800.00, 'passed'),
('Mrs Lisa Taylor', '15 Birch Avenue, Manchester', '0161 555 1005', 32200.00, 'passed'),
('Mr Paul Davies', '3 Willow Way, Manchester', '0161 555 1006', 33000.00, 'passed'),
('Mrs Anna Evans', '12 Pine Street, Manchester', '0161 555 1007', 31800.00, 'passed');

INSERT INTO `classes` (`name`, `capacity`, `teacher_id`) VALUES
('Reception Year', 25, 1),
('Year One', 30, 2),
('Year Two', 30, 3),
('Year Three', 30, 4),
('Year Four', 30, 5),
('Year Five', 30, 6),
('Year Six', 30, 7);

INSERT INTO `parents` (`name`, `address`, `email`, `telephone`) VALUES
('John Williams', '1 Church Road, Manchester', 'j.williams@email.com', '07700 900101'),
('Mary Williams', '1 Church Road, Manchester', 'm.williams@email.com', '07700 900102'),
('Robert Clark', '7 Park Lane, Manchester', 'r.clark@email.com', '07700 900103'),
('Susan Clark', '7 Park Lane, Manchester', 's.clark@email.com', '07700 900104'),
('Michael Lewis', '9 High Street, Manchester', 'm.lewis@email.com', '07700 900105');

INSERT INTO `pupils` (`name`, `address`, `medical_info`, `class_id`) VALUES
('Tom Williams', '1 Church Road, Manchester', 'None', 1),
('Lucy Williams', '1 Church Road, Manchester', 'Asthma - inhaler in bag', 2),
('Jack Clark', '7 Park Lane, Manchester', 'None', 1),
('Emily Clark', '7 Park Lane, Manchester', 'Nut allergy', 3),
('Oliver Lewis', '9 High Street, Manchester', 'None', 2);

INSERT INTO `pupil_parent` (`pupil_id`, `parent_id`) VALUES
(1, 1), (1, 2),
(2, 1), (2, 2),
(3, 3), (3, 4),
(4, 3), (4, 4),
(5, 5);

-- Login users: default password for all is 123456
-- After import, to set password to 123456 run: php database/set_default_password_123456.php
-- (Hash below may be from a previous export; the script ensures 123456 works.)
-- admin / teacher1 / parent1 / pupil1
INSERT INTO `users` (`username`, `password_hash`, `role`, `role_id`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL),
('teacher1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 1),
('parent1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 1),
('pupil1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pupil', 1);
