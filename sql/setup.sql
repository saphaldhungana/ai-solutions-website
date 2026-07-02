-- FILE: sql/setup.sql
-- PURPOSE: Complete database initialization for AI-Solutions
-- Import this file in phpMyAdmin to set up the full schema

CREATE DATABASE IF NOT EXISTS ai_solutions_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ai_solutions_db;

CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `company_name` VARCHAR(100) NOT NULL,
  `country` VARCHAR(100) NOT NULL,
  `job_title` VARCHAR(100) NOT NULL,
  `job_details` TEXT NOT NULL,
  `submitted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(150) NOT NULL DEFAULT '' UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `article_categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `slug` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT(11) DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `summary` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `featured_image` VARCHAR(500) NOT NULL,
  `author_name` VARCHAR(100) NOT NULL,
  `author_role` VARCHAR(100) DEFAULT NULL,
  `author_avatar` VARCHAR(10) DEFAULT NULL,
  `published_at` DATE NOT NULL,
  `read_time` INT(11) NOT NULL DEFAULT 5,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_articles_category` FOREIGN KEY (`category_id`) REFERENCES `article_categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customer_feedback` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `company_name` VARCHAR(100) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `rating` TINYINT(1) NOT NULL,
  `message` TEXT NOT NULL,
  `is_approved` TINYINT(1) NOT NULL DEFAULT 0,
  `submitted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `events` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT NOT NULL,
  `event_date` DATE NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `capacity` INT(11) NOT NULL DEFAULT 100,
  `registered_count` INT(11) NOT NULL DEFAULT 0,
  `status` ENUM('upcoming','past','cancelled') NOT NULL DEFAULT 'upcoming',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `event_registrations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `event_id` INT(11) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `company` VARCHAR(100) DEFAULT NULL,
  `country` VARCHAR(100) NOT NULL,
  `job_title` VARCHAR(100) DEFAULT NULL,
  `registered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_reg_event` FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `image_url` VARCHAR(500) NOT NULL,
  `category` ENUM('conferences','workshops','exhibitions','launches','innovation') NOT NULL,
  `caption` TEXT DEFAULT NULL,
  `event_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `case_studies` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `client_name` VARCHAR(100) NOT NULL,
  `industry` VARCHAR(100) NOT NULL,
  `featured_image` VARCHAR(500) NOT NULL,
  `problem_statement` TEXT NOT NULL,
  `proposed_solution` TEXT NOT NULL,
  `development_process` TEXT NOT NULL,
  `technologies_used` TEXT NOT NULL,
  `measurable_results` TEXT NOT NULL,
  `client_feedback` TEXT NOT NULL,
  `success_metrics` TEXT DEFAULT NULL,
  `client_since` YEAR DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `software_solutions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `short_description` TEXT NOT NULL,
  `icon_class` VARCHAR(80) DEFAULT 'fa-solid fa-microchip',
  `hero_title` VARCHAR(255) DEFAULT NULL,
  `hero_subtitle` TEXT DEFAULT NULL,
  `overview` TEXT DEFAULT NULL,
  `features` TEXT DEFAULT NULL,
  `benefits` TEXT DEFAULT NULL,
  `implementation_process` TEXT DEFAULT NULL,
  `industries_served` TEXT DEFAULT NULL,
  `success_metrics` TEXT DEFAULT NULL,
  `client_outcomes` TEXT DEFAULT NULL,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `status` ENUM('draft','published') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample inquiries
INSERT IGNORE INTO `inquiries` (`full_name`, `email`, `phone`, `company_name`, `country`, `job_title`, `job_details`) VALUES
('Sarah Bellingham', 's.bellingham@northtech.co.uk', '+44 191 123 4567', 'NorthTech Solutions', 'United Kingdom', 'Operations Director', 'We are looking to automate our internal HR onboarding process. Currently it takes 2 weeks to get a new starter fully provisioned. We need an AI solution that can speed this up and provide a better employee experience.'),
('David Harrison', 'david.h@sunderlandmarine.com', '+44 191 987 6543', 'Sunderland Marine', 'United Kingdom', 'IT Manager', 'Interested in the Digital Experience Monitoring tool. We have a remote workforce of 500+ and need better visibility into their software performance and connectivity issues.'),
('James Wilson', 'j.wilson@globalecom.ie', '+353 1 234 5678', 'Global E-com Ltd', 'Ireland', 'Head of Customer Success', 'We want to integrate an AI helper into our internal service desk to handle routine IT queries like password resets and software access requests.');

-- Default admin: admin@ai-solutions.co.uk / Admin@1234
-- Password hash is set automatically on first page load via includes/migrate.php
INSERT IGNORE INTO `admin_users` (`username`, `email`, `password_hash`) VALUES
('admin', 'admin@ai-solutions.co.uk', '$2y$10$placeholder.hash.will.be.updated.on.first.load');

-- NOTE: Seed data for articles, solutions, case studies, events, gallery, and feedback
-- is automatically inserted on first page load via includes/migrate.php
