<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.major_code, m.major_name,
                       COUNT(DISTINCT c.class_code) AS class_count,
                       COUNT(DISTINCT s.student_id) AS student_count
                FROM majors m
                LEFT JOIN classes c ON m.major_code = c.major_code
                LEFT JOIN students s ON c.class_code = s.class_code
                GROUP BY m.major_code, m.major_name
                ORDER BY m.major_name ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        $pdo = $this->db->getConnection();
        return (int)$pdo->query("SELECT COUNT(*) FROM majors")->fetchColumn();
    }

    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:code, :name)");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :name WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $major_name, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        $stmt->bindValue(':code', $major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
