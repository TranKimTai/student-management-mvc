<?php
// app/models/SubjectModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class SubjectModel {
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT sb.subject_code, sb.subject_name, sb.credits,
                       COUNT(g.id) AS grade_count
                FROM subjects sb
                LEFT JOIN grades g ON sb.subject_code = g.subject_code
                GROUP BY sb.subject_code, sb.subject_name, sb.credits
                ORDER BY sb.subject_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll() {
        $pdo = $this->db->getConnection();
        return (int)$pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    }

    public function countGrades($subject_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM grades WHERE subject_code = :code");
        $stmt->bindValue(':code', $subject_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findById($subject_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM subjects WHERE subject_code = :code LIMIT 1");
        $stmt->bindValue(':code', $subject_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($subject_code, $subject_name, $credits) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO subjects (subject_code, subject_name, credits) VALUES (:code, :name, :credits)");
        $stmt->bindValue(':code', $subject_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $subject_name, PDO::PARAM_STR);
        $stmt->bindValue(':credits', (int)$credits, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function update($subject_code, $subject_name, $credits) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE subjects SET subject_name = :name, credits = :credits WHERE subject_code = :code");
        $stmt->bindValue(':code', $subject_code, PDO::PARAM_STR);
        $stmt->bindValue(':name', $subject_name, PDO::PARAM_STR);
        $stmt->bindValue(':credits', (int)$credits, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($subject_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE subject_code = :code");
        $stmt->bindValue(':code', $subject_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
