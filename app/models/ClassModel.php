<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.class_code, c.class_name, c.major_code, m.major_name,
                       COUNT(s.student_id) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                LEFT JOIN students s ON c.class_code = s.class_code
                GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        $pdo = $this->db->getConnection();
        return (int)$pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    }

    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                WHERE c.class_code = :code
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :name, :major_code)");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes SET class_name = :name, major_code = :major_code WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
