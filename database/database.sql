-- Khoi tao CSDL quan ly sinh vien (MariaDB/MySQL) - Phien ban mo rong MVC
-- Chay file nay khi cai dat moi tren CSDL trong.
CREATE DATABASE IF NOT EXISTS `student_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student_db`;

CREATE TABLE IF NOT EXISTS `users` (
  `username` VARCHAR(50) NOT NULL PRIMARY KEY,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `majors` (
  `major_code` VARCHAR(5) NOT NULL PRIMARY KEY,
  `major_name` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `classes` (
  `class_code` VARCHAR(15) NOT NULL PRIMARY KEY,
  `class_name` VARCHAR(100) NOT NULL,
  `major_code` VARCHAR(5) NOT NULL,
  CONSTRAINT `fk_classes_majors` FOREIGN KEY (`major_code`) REFERENCES `majors` (`major_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `students` (
  `student_id` VARCHAR(9) NOT NULL PRIMARY KEY,
  `fullname` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `class_code` VARCHAR(15) NOT NULL,
  `avatar` VARCHAR(255) NULL DEFAULT NULL,
  CONSTRAINT `fk_students_classes` FOREIGN KEY (`class_code`) REFERENCES `classes` (`class_code`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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

-- Mat khau mac dinh cho cac tai khoan mau ben duoi la: 123456
INSERT IGNORE INTO `users` (`username`, `password`, `role`) VALUES
('admin', '$2y$10$tu2/OFTNZ9Z6rJIlbOf3oe0Fa97MpH/vHdx/mqaOzrKxjCYe09.9u', 'admin'),
('user1', '$2y$10$nbZkNZaoKSqLG.pNlnJt3OnpmZZm49Fq9ZU3nALVl0PqkudzCeUci', 'user');

INSERT IGNORE INTO `majors` (`major_code`, `major_name`) VALUES
('CNTT', 'Công nghệ Thông tin'),
('QTKD', 'Quản trị Kinh doanh');

INSERT IGNORE INTO `classes` (`class_code`, `class_name`, `major_code`) VALUES
('DA23TTB', 'Đại học Công nghệ thông tin B 2023', 'CNTT'),
('DA23TTD', 'Đại học Công nghệ thông tin D 2023', 'CNTT'),
('DA23QKA', 'Đại học Quản trị kinh doanh A 2023', 'QTKD');

INSERT IGNORE INTO `students` (`student_id`, `fullname`, `email`, `phone`, `class_code`, `avatar`) VALUES
('110123001', 'Nguyễn Văn An', 'an.nguyen@gmail.com', '0901234567', 'DA23TTB', NULL),
('110123002', 'Trần Thị Bình', 'binh.tran@gmail.com', '0912345678', 'DA23TTB', NULL),
('210723001', 'Lê Hoàng Cường', 'cuong.le@gmail.com', '0923456789', 'DA23TTD', NULL);

INSERT IGNORE INTO `subjects` (`subject_code`, `subject_name`, `credits`) VALUES
('PHP01', 'Lập trình Web PHP & MySQL', 3),
('CSDL01', 'Hệ quản trị Cơ sở dữ liệu', 3),
('MMT01', 'Mạng máy tính cơ bản', 3),
('QTKD01', 'Nguyên lý Quản trị kinh doanh', 3);

INSERT IGNORE INTO `grades` (`student_id`, `subject_code`, `process_score`, `final_score`, `total_score`) VALUES
('110123001', 'PHP01', 8.50, 9.00, 8.80),
('110123001', 'CSDL01', 8.00, 7.50, 7.70),
('110123002', 'PHP01', 7.50, 8.00, 7.80),
('110123002', 'MMT01', 6.50, 7.00, 6.80),
('210723001', 'PHP01', 9.00, 9.50, 9.30),
('210723001', 'CSDL01', 8.00, 8.50, 8.30);
