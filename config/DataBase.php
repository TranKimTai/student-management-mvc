<?php
// config/DataBase.php
class DataBase {
    private $pdo;
    public function __construct() {
        try {
            $dsn = "mysql:host=localhost;dbname=student_db;charset=utf8mb4";
            $this->pdo = new PDO($dsn, "root", "", [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]);
            $this->ensureExtendedSchema();
        } catch (PDOException $e) {
            die("Lỗi kết nối cơ sở dữ liệu: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->pdo;
    }

    /**
     * Tự động bổ sung cột avatar và các bảng mở rộng (subjects, grades)
     * nếu người dùng đang chạy trên CSDL bản cũ chưa chạy lại database.sql.
     */
    private function ensureExtendedSchema() {
        if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['schema_v2_checked'])) {
            return;
        }
        try {
            $hasStudents = $this->pdo->query("SHOW TABLES LIKE 'students'")->fetch();
            if (!$hasStudents) {
                return;
            }

            $hasAvatar = $this->pdo->query("SHOW COLUMNS FROM `students` LIKE 'avatar'")->fetch();
            if (!$hasAvatar) {
                $this->pdo->exec("ALTER TABLE `students` ADD COLUMN `avatar` VARCHAR(255) NULL DEFAULT NULL AFTER `class_code`");
            }

            $hasSubjects = $this->pdo->query("SHOW TABLES LIKE 'subjects'")->fetch();
            if (!$hasSubjects) {
                $this->pdo->exec("
                    CREATE TABLE IF NOT EXISTS `subjects` (
                        `subject_code` VARCHAR(10) NOT NULL PRIMARY KEY,
                        `subject_name` VARCHAR(100) NOT NULL,
                        `credits` INT NOT NULL DEFAULT 3
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");
                $this->pdo->exec("
                    INSERT IGNORE INTO `subjects` (`subject_code`, `subject_name`, `credits`) VALUES
                    ('PHP01', 'Lập trình Web PHP & MySQL', 3),
                    ('CSDL01', 'Hệ quản trị Cơ sở dữ liệu', 3),
                    ('MMT01', 'Mạng máy tính cơ bản', 3),
                    ('QTKD01', 'Nguyên lý Quản trị kinh doanh', 3)
                ");
            }

            $hasGrades = $this->pdo->query("SHOW TABLES LIKE 'grades'")->fetch();
            if (!$hasGrades) {
                $this->pdo->exec("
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
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                ");

                $existingStudents = $this->pdo->query("SELECT student_id FROM students ORDER BY student_id ASC LIMIT 3")->fetchAll();
                $sampleSets = [
                    ['PHP01', 8.5, 9.0, 8.8],
                    ['CSDL01', 7.5, 8.0, 7.8],
                    ['MMT01', 6.5, 7.0, 6.8],
                ];
                $insertStmt = $this->pdo->prepare("
                    INSERT IGNORE INTO `grades` (`student_id`, `subject_code`, `process_score`, `final_score`, `total_score`)
                    VALUES (:sid, :sub, :ps, :fs, :ts)
                ");
                foreach ($existingStudents as $idx => $stRow) {
                    $s1 = $sampleSets[$idx % count($sampleSets)];
                    $insertStmt->execute([
                        ':sid' => $stRow['student_id'],
                        ':sub' => $s1[0],
                        ':ps'  => $s1[1],
                        ':fs'  => $s1[2],
                        ':ts'  => $s1[3],
                    ]);
                    $s2 = $sampleSets[($idx + 1) % count($sampleSets)];
                    $insertStmt->execute([
                        ':sid' => $stRow['student_id'],
                        ':sub' => $s2[0],
                        ':ps'  => max(4.0, $s2[1] - 0.5),
                        ':fs'  => max(4.5, $s2[2] - 0.5),
                        ':ts'  => round(max(4.0, $s2[1] - 0.5) * 0.4 + max(4.5, $s2[2] - 0.5) * 0.6, 2),
                    ]);
                }
            }

            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['schema_v2_checked'] = true;
            }
        } catch (PDOException $e) {
            // Bỏ qua lỗi tự động nâng cấp để không gián đoạn kết nối chính
        }
    }
}
