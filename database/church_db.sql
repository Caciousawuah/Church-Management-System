-- ============================================================
-- CHURCH MANAGEMENT SYSTEM - DATABASE SCHEMA
-- Developed by: Awuah Cacious Atta
-- Course: ICT243 Web Programming
-- Institution: AAMUSTED
-- ============================================================

CREATE DATABASE IF NOT EXISTS `church_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `church_db`;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `username` VARCHAR(80) NOT NULL UNIQUE,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: members
-- ============================================================
CREATE TABLE IF NOT EXISTS `members` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_code` VARCHAR(20) NOT NULL UNIQUE,
    `first_name` VARCHAR(80) NOT NULL,
    `last_name` VARCHAR(80) NOT NULL,
    `gender` ENUM('Male','Female') NOT NULL,
    `date_of_birth` DATE DEFAULT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(150) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `occupation` VARCHAR(100) DEFAULT NULL,
    `marital_status` ENUM('Single','Married','Divorced','Widowed') DEFAULT NULL,
    `join_date` DATE NOT NULL,
    `baptism_date` DATE DEFAULT NULL,
    `status` ENUM('Active','Inactive','Transferred') NOT NULL DEFAULT 'Active',
    `photo` VARCHAR(255) DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: departments
-- ============================================================
CREATE TABLE IF NOT EXISTS `departments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `leader_id` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`leader_id`) REFERENCES `members`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: member_departments (pivot)
-- ============================================================
CREATE TABLE IF NOT EXISTS `member_departments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `department_id` INT NOT NULL,
    `joined_at` DATE DEFAULT NULL,
    UNIQUE KEY `unique_member_dept` (`member_id`, `department_id`),
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: events
-- ============================================================
CREATE TABLE IF NOT EXISTS `events` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `event_date` DATE NOT NULL,
    `event_time` TIME DEFAULT NULL,
    `venue` VARCHAR(200) DEFAULT NULL,
    `type` ENUM('Service','Meeting','Outreach','Conference','Other') NOT NULL DEFAULT 'Service',
    `status` ENUM('Upcoming','Ongoing','Completed','Cancelled') NOT NULL DEFAULT 'Upcoming',
    `created_by` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: attendance
-- ============================================================
CREATE TABLE IF NOT EXISTS `attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT NOT NULL,
    `event_id` INT DEFAULT NULL,
    `attendance_date` DATE NOT NULL,
    `service_type` ENUM('Sunday Service','Midweek Service','Prayer Meeting','Special Event','Other') NOT NULL DEFAULT 'Sunday Service',
    `status` ENUM('Present','Absent','Excused') NOT NULL DEFAULT 'Present',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: offerings
-- ============================================================
CREATE TABLE IF NOT EXISTS `offerings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `member_id` INT DEFAULT NULL,
    `offering_date` DATE NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL,
    `type` ENUM('Tithe','General Offering','Special Offering','Pledge','Building Fund','Missions','Other') NOT NULL DEFAULT 'General Offering',
    `payment_method` ENUM('Cash','Mobile Money','Bank Transfer','Cheque') NOT NULL DEFAULT 'Cash',
    `description` TEXT DEFAULT NULL,
    `received_by` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`member_id`) REFERENCES `members`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`received_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA: Default Admin User
-- Password: admin123 (bcrypt hashed)
-- ============================================================
INSERT INTO `users` (`full_name`, `username`, `email`, `password`, `role`) VALUES
('Church Administrator', 'admin', 'admin@church.com', '$2y$12$cqFqbZ/qEKjFWt7ZXzPAru2kzYd9IlXFBjC8RuFYJVBL9lT7o7x82', 'admin');

-- ============================================================
-- SEED DATA: Sample Departments
-- ============================================================
INSERT INTO `departments` (`name`, `description`) VALUES
('Choir & Worship', 'Responsible for leading the congregation in praise and worship during services'),
('Ushering Ministry', 'Welcomes and guides members and visitors during church services'),
('Youth Ministry', 'Engages and mentors young people in the church'),
('Prayer Warriors', 'Dedicated intercessors who cover the church in prayer'),
('Children Ministry', 'Cares for and teaches children during church services'),
('Media & Technology', 'Manages audio, visual, and technical aspects of church services'),
('Welfare & Evangelism', 'Supports church members in need and reaches out to the community');

-- ============================================================
-- SEED DATA: Sample Members
-- ============================================================
INSERT INTO `members` (`member_code`, `first_name`, `last_name`, `gender`, `date_of_birth`, `phone`, `email`, `address`, `occupation`, `marital_status`, `join_date`, `status`) VALUES
('MBR-001', 'Kwame', 'Asante', 'Male', '1985-03-15', '0244123456', 'kwame.asante@email.com', 'Kumasi, Ashanti', 'Teacher', 'Married', '2015-01-04', 'Active'),
('MBR-002', 'Abena', 'Mensah', 'Female', '1990-07-22', '0233987654', 'abena.mensah@email.com', 'Accra, Greater Accra', 'Nurse', 'Single', '2016-03-06', 'Active'),
('MBR-003', 'Kofi', 'Boateng', 'Male', '1978-11-08', '0201456789', 'kofi.boateng@email.com', 'Kumasi, Ashanti', 'Businessman', 'Married', '2014-06-01', 'Active'),
('MBR-004', 'Ama', 'Osei', 'Female', '1995-01-30', '0271234567', NULL, 'Sunyani, Bono', 'Student', 'Single', '2020-09-13', 'Active'),
('MBR-005', 'Yaw', 'Darko', 'Male', '1982-05-18', '0208765432', 'yaw.darko@email.com', 'Kumasi, Ashanti', 'Engineer', 'Married', '2013-02-03', 'Active'),
('MBR-006', 'Akosua', 'Frimpong', 'Female', '1992-09-12', '0244567890', NULL, 'Accra, Greater Accra', 'Accountant', 'Single', '2018-08-05', 'Active'),
('MBR-007', 'Nana', 'Adjei', 'Male', '1970-12-25', '0209876543', 'nana.adjei@email.com', 'Kumasi, Ashanti', 'Pastor', 'Married', '2010-01-03', 'Active'),
('MBR-008', 'Efua', 'Quaye', 'Female', '1988-04-05', '0233321654', NULL, 'Accra, Greater Accra', 'Trader', 'Married', '2017-04-09', 'Active');

-- ============================================================
-- SEED DATA: Sample Events
-- ============================================================
INSERT INTO `events` (`title`, `description`, `event_date`, `event_time`, `venue`, `type`, `status`) VALUES
('Sunday Worship Service', 'Regular Sunday morning worship service', '2026-07-20', '08:00:00', 'Main Sanctuary', 'Service', 'Upcoming'),
('Midweek Bible Study', 'In-depth study of the Word of God', '2026-07-22', '18:00:00', 'Fellowship Hall', 'Meeting', 'Upcoming'),
('Youth Revival Night', 'A night of prayer and revival for the youth', '2026-07-25', '19:00:00', 'Main Sanctuary', 'Service', 'Upcoming'),
('Community Outreach', 'Evangelism and community support programme', '2026-07-27', '09:00:00', 'Asokwa Community', 'Outreach', 'Upcoming'),
('Annual Thanksgiving', 'Church annual thanksgiving service', '2026-08-02', '09:00:00', 'Main Sanctuary', 'Conference', 'Upcoming');

-- ============================================================
-- SEED DATA: Sample Offerings
-- ============================================================
INSERT INTO `offerings` (`member_id`, `offering_date`, `amount`, `type`, `payment_method`) VALUES
(1, '2026-07-13', 200.00, 'Tithe', 'Cash'),
(2, '2026-07-13', 50.00, 'General Offering', 'Mobile Money'),
(3, '2026-07-13', 500.00, 'Tithe', 'Mobile Money'),
(4, '2026-07-13', 20.00, 'General Offering', 'Cash'),
(5, '2026-07-06', 300.00, 'Tithe', 'Bank Transfer'),
(NULL, '2026-07-06', 150.00, 'General Offering', 'Cash'),
(6, '2026-07-06', 100.00, 'Special Offering', 'Cash'),
(7, '2026-07-20', 1000.00, 'Building Fund', 'Bank Transfer');
