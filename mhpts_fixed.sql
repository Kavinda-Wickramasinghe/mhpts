-- =============================================
-- MENTAL HEALTH SUPPORT & PROGRESS TRACKING SYSTEM (mhpts)
-- Complete Database Script with Sample Data
-- =============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. Roles
-- --------------------------------------------------------
CREATE TABLE `roles` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `role_name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'Admin'),
(2, 'Counselor'),
(3, 'Receptionist'),
(4, 'Client');

-- --------------------------------------------------------
-- 2. Users (Central Authentication)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(50) NOT NULL,
  `last_name` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role_id` INT(11) NOT NULL,
  `profile_picture` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Active','Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Users
INSERT INTO `users` (`first_name`, `last_name`, `email`, `password`, `role_id`) VALUES
('Admin', 'User', 'admin@mhpts.com', '$2y$10$examplehashedpasswordforadmin', 1),
('Dr. Sunil', 'Karunarathna', 'sunil.counselor@gmail.com', '$2y$10$examplehashedpassword', 2),
('Nuwanthi', 'Bandara', 'nuwanthi.recep@gmail.com', '$2y$10$examplehashedpassword', 3),
('Kamal', 'Muthukuda', 'kamal.client@gmail.com', '$2y$10$examplehashedpassword', 4),
('Sumi', 'Nirmala', 'sumi.client@gmail.com', '$2y$10$P6DhUI2OA/.i.bsv4tBUxuR2BtOzykqkChgGrUGa2iW0w6gM2z9yy', 4);

-- --------------------------------------------------------
-- 3. Counselors
-- --------------------------------------------------------
CREATE TABLE `counselors` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(20) NOT NULL,
  `specialization` TEXT DEFAULT NULL,
  `qualifications` TEXT DEFAULT NULL,
  `experience_years` INT DEFAULT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `nic` VARCHAR(20) NOT NULL UNIQUE,
  `mobile` VARCHAR(20) NOT NULL,
  `status` VARCHAR(20) DEFAULT 'Active',
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `counselors` (`user_id`, `title`, `specialization`, `experience_years`, `gender`, `nic`, `mobile`) VALUES
(2, 'Dr.', 'Clinical Psychology, Anxiety & Depression', 12, 'Male', '956101962V', '0778136533');

-- --------------------------------------------------------
-- 4. Clients / Patients
-- --------------------------------------------------------
CREATE TABLE `clients` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(10) NOT NULL,
  `address` TEXT NOT NULL,
  `district` VARCHAR(100) NOT NULL,
  `nic` VARCHAR(20) NOT NULL UNIQUE,
  `telephone` VARCHAR(20) DEFAULT NULL,
  `mobile` VARCHAR(20) NOT NULL,
  `gender` VARCHAR(20) NOT NULL,
  `dob` DATE DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clients` (`user_id`, `title`, `address`, `district`, `nic`, `mobile`, `gender`, `dob`) VALUES
(4, 'Mr', 'Bandaragama, Haltota', 'Colombo', '956101962V', '0779424134', 'Male', '1995-06-15'),
(5, 'Ms', 'Colombo', 'Gampaha', '856101962V', '0716998508', 'Female', '1998-03-22');

-- --------------------------------------------------------
-- 5. Services
-- --------------------------------------------------------
CREATE TABLE `services` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `service_name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) DEFAULT NULL,
  `duration` INT DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `status` VARCHAR(20) DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `services` (`service_name`, `price`, `duration`, `description`) VALUES
('Individual Counseling', 3000.00, 60, 'One-on-one session'),
('Family Counseling', 5000.00, 90, 'For family members'),
('Online Counseling', 2500.00, 60, 'Via Zoom or similar'),
('Stress Management', 2500.00, 45, 'Short focused session');

-- --------------------------------------------------------
-- 6. Counselor Schedules
-- --------------------------------------------------------
CREATE TABLE `counselor_schedules` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `counselor_id` INT(11) NOT NULL,
  `schedule_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `max_clients` INT DEFAULT 1,
  `status` ENUM('Available','Booked','Cancelled') DEFAULT 'Available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`counselor_id`) REFERENCES `counselors`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `counselor_schedules` (`counselor_id`, `schedule_date`, `start_time`, `end_time`, `status`) VALUES
(1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '10:00:00', 'Available'),
(1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:30:00', '11:30:00', 'Available');

-- --------------------------------------------------------
-- 7. Bookings / Appointments
-- --------------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `counselor_id` INT(11) NOT NULL,
  `service_id` INT(11) NOT NULL,
  `schedule_id` INT(11) DEFAULT NULL,
  `booking_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `status` ENUM('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  `concern` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`),
  FOREIGN KEY (`counselor_id`) REFERENCES `counselors`(`id`),
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 8. Progress Records
-- --------------------------------------------------------
CREATE TABLE `progress_records` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `counselor_id` INT(11) NOT NULL,
  `session_date` DATE NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `mood_score` INT DEFAULT NULL CHECK (mood_score BETWEEN 1 AND 10),
  `progress_level` ENUM('Low','Medium','High') DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`),
  FOREIGN KEY (`counselor_id`) REFERENCES `counselors`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `progress_records` (`client_id`, `counselor_id`, `session_date`, `notes`, `mood_score`, `progress_level`) VALUES
(1, 1, '2026-07-10', 'Patient showed good improvement in anxiety management.', 7, 'Medium');

-- --------------------------------------------------------
-- 9. Tasks & Activities
-- --------------------------------------------------------
CREATE TABLE `tasks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `assigned_by` INT(11) NOT NULL,
  `due_date` DATE DEFAULT NULL,
  `status` ENUM('Pending','In_Progress','Completed') DEFAULT 'Pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `task_assignments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `task_id` INT(11) NOT NULL,
  `client_id` INT(11) NOT NULL,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tasks` (`title`, `description`, `assigned_by`, `due_date`) VALUES
('Daily Mindfulness Exercise', 'Practice 10 minutes of breathing exercise every morning', 2, '2026-07-20');

-- --------------------------------------------------------
-- 10. Reminders
-- --------------------------------------------------------
CREATE TABLE `reminders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT DEFAULT NULL,
  `reminder_date` DATETIME NOT NULL,
  `is_sent` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 11. Emotional Resources & Questionnaires
-- --------------------------------------------------------
CREATE TABLE `emotional_resources` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `type` ENUM('Post','Questionnaire','Technique','Game') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `emotional_resources` (`title`, `content`, `type`) VALUES
('Deep Breathing Technique', 'Inhale for 4 seconds, hold 4, exhale 4...', 'Technique');

CREATE TABLE `questionnaire_responses` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `resource_id` INT(11) DEFAULT NULL,
  `responses` TEXT NOT NULL,
  `score` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 12. Case Assignments
-- --------------------------------------------------------
CREATE TABLE `case_assignments` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `client_id` INT(11) NOT NULL,
  `counselor_id` INT(11) NOT NULL,
  `assigned_by` INT(11) NOT NULL,
  `severity_level` ENUM('Low','Medium','High','Crisis') NOT NULL,
  `primary_concern` VARCHAR(100) DEFAULT NULL,
  `intake_notes` TEXT DEFAULT NULL,
  `status` ENUM('Pending','Active','Completed','Referred','Dropped') DEFAULT 'Pending',
  `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`),
  FOREIGN KEY (`counselor_id`) REFERENCES `counselors`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 13. Admin Navigation Modules & Role Permissions
-- --------------------------------------------------------
CREATE TABLE `modules` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `module_name` VARCHAR(100) NOT NULL,
  `url` VARCHAR(255) DEFAULT NULL,
  `module_url` VARCHAR(255) DEFAULT NULL,
  `parent_id` INT(11) DEFAULT NULL,
  `action` VARCHAR(30) DEFAULT NULL,
  `module_index` INT(11) DEFAULT 0,
  `ismenu` TINYINT(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`parent_id`) REFERENCES `modules`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `role_permissions` (
  `role_id` INT(11) NOT NULL,
  `module_id` INT(11) NOT NULL,
  PRIMARY KEY (`role_id`, `module_id`),
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`module_id`) REFERENCES `modules`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `modules` (`module_name`, `url`, `module_url`, `module_index`, `ismenu`) VALUES
('Dashboard', 'dashboard.php', 'dashboard.php', 1, 1),
('Users', 'users.php', 'users.php', 2, 1),
('Counselors', 'counselors.php', 'counselors.php', 3, 1),
('Clients', 'clients.php', 'clients.php', 4, 1),
('Schedules', 'schedules.php', 'schedules.php', 5, 1),
('Case Assignments', 'case-assignments.php', 'case-assignments.php', 6, 1),
('Roles', 'roles.php', 'roles.php', 7, 1),
('Modules', 'modules.php', 'modules.php', 8, 1),
('Permissions', 'permissions.php', 'permissions.php', 9, 1);

INSERT INTO `role_permissions` (`role_id`, `module_id`)
SELECT 1, id FROM `modules`;

COMMIT;

-- =============================================
-- Utility / Cleanup Queries
-- =============================================

-- View all tables
SHOW TABLES;

-- Check sample data
SELECT 'Users' AS table_name, COUNT(*) AS count FROM users
UNION ALL
SELECT 'Counselors', COUNT(*) FROM counselors
UNION ALL
SELECT 'Clients', COUNT(*) FROM clients
UNION ALL
SELECT 'Bookings', COUNT(*) FROM bookings;

-- Optional: Reset auto-increment if needed
-- ALTER TABLE users AUTO_INCREMENT = 1;
