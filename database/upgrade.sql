-- Chay script nay trong phpMyAdmin neu ban da co san CSDL student_db va muon giu nguyen du lieu cu.
USE `student_db`;

ALTER TABLE `students` ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) NULL DEFAULT NULL AFTER `class_code`;

CREATE TABLE IF NOT EXISTS `subjects` (
  `subject_code` VARCHAR(10) NOT NULL PRIMARY KEY,
  `subject_name` VARCHAR(100) NOT NULL,
  `credits` INT NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `grades` (
  `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `student_id` VARCHAR(9) NOT NULL,
  `subject_code` VARCHAR(10) NOT NULL,
  `process_score` DECIMAL(4,2) NOT NULL DEFAULT 0.00,
  `final_score` DECIMAL(4,2) NOT NULL DEFAULT 0.00,
  `total_score` DECIMAL(4,2) NOT NULL DEFAULT 0.00,
  UNIQUE KEY `uq_student_subject` (`student_id`, `subject_code`),
  CONSTRAINT `fk_grades_students` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_grades_subjects` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `subjects` (`subject_code`, `subject_name`, `credits`) VALUES
('PHP01', 'Lập trình Web PHP & MySQL', 3),
('CSDL01', 'Hệ quản trị Cơ sở dữ liệu', 3),
('MMT01', 'Mạng máy tính cơ bản', 3),
('QTKD01', 'Nguyên lý Quản trị kinh doanh', 3);
