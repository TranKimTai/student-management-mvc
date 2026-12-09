<?php
// app/models/GradeModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class GradeModel {
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public static function classify($score) {
        if ($score === null || $score === '') {
            return ['label' => 'Chưa có', 'badge' => 'bg-secondary'];
        }
        $s = (float)$score;
        if ($s >= 8.5) return ['label' => 'Giỏi (A)', 'badge' => 'bg-success'];
        if ($s >= 7.0) return ['label' => 'Khá (B)', 'badge' => 'bg-primary'];
        if ($s >= 5.5) return ['label' => 'Trung bình (C)', 'badge' => 'bg-info text-dark'];
        if ($s >= 4.0) return ['label' => 'Yếu (D)', 'badge' => 'bg-warning text-dark'];
        return ['label' => 'Kém (F)', 'badge' => 'bg-danger'];
    }

    private function buildFilterQuery($filters) {
        $conditions = [];
        $params = [];

        if (!empty($filters['class_code'])) {
            $conditions[] = "s.class_code = :class_code";
            $params[':class_code'] = $filters['class_code'];
        }
        if (!empty($filters['subject_code'])) {
            $conditions[] = "g.subject_code = :subject_code";
            $params[':subject_code'] = $filters['subject_code'];
        }
        if (!empty($filters['keyword'])) {
            $kw = '%' . $filters['keyword'] . '%';
            $conditions[] = "(s.student_id LIKE :kw1 OR s.fullname LIKE :kw2 OR sb.subject_name LIKE :kw3)";
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
        }

        $where = empty($conditions) ? '' : ' WHERE ' . implode(' AND ', $conditions);
        return [$where, $params];
    }

    public function countFiltered($filters = []) {
        $pdo = $this->db->getConnection();
        list($where, $params) = $this->buildFilterQuery($filters);
        $sql = "SELECT COUNT(*)
                FROM grades g
                JOIN students s ON g.student_id = s.student_id
                JOIN subjects sb ON g.subject_code = sb.subject_code" . $where;
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function filter($filters = [], $limit = null, $offset = 0) {
        $pdo = $this->db->getConnection();
        list($where, $params) = $this->buildFilterQuery($filters);
        $sql = "SELECT g.*, s.fullname, s.class_code, c.class_name, sb.subject_name, sb.credits
                FROM grades g
                JOIN students s ON g.student_id = s.student_id
                JOIN classes c ON s.class_code = c.class_code
                JOIN subjects sb ON g.subject_code = sb.subject_code" . $where . "
                ORDER BY g.id DESC";
        if ($limit !== null) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        if ($limit !== null) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByStudent($student_id) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT g.*, sb.subject_name, sb.credits
                FROM grades g
                JOIN subjects sb ON g.subject_code = sb.subject_code
                WHERE g.student_id = :sid
                ORDER BY sb.subject_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sid', $student_id, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function topStudents($limit = 5) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT s.student_id, s.fullname, s.class_code, c.class_name,
                       COUNT(g.id) AS subject_count,
                       ROUND(SUM(g.total_score * sb.credits) / NULLIF(SUM(sb.credits), 0), 2) AS gpa
                FROM students s
                JOIN classes c ON s.class_code = c.class_code
                JOIN grades g ON s.student_id = g.student_id
                JOIN subjects sb ON g.subject_code = sb.subject_code
                GROUP BY s.student_id, s.fullname, s.class_code, c.class_name
                ORDER BY gpa DESC, s.fullname ASC
                LIMIT :limit";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT g.*, s.fullname, sb.subject_name, sb.credits
                FROM grades g
                JOIN students s ON g.student_id = s.student_id
                JOIN subjects sb ON g.subject_code = sb.subject_code
                WHERE g.id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function exists($student_id, $subject_code, $excludeId = null) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT id FROM grades WHERE student_id = :sid AND subject_code = :sub";
        if ($excludeId !== null) {
            $sql .= " AND id != :eid";
        }
        $sql .= " LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sid', $student_id, PDO::PARAM_STR);
        $stmt->bindValue(':sub', $subject_code, PDO::PARAM_STR);
        if ($excludeId !== null) {
            $stmt->bindValue(':eid', (int)$excludeId, PDO::PARAM_INT);
        }
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function create($student_id, $subject_code, $process_score, $final_score) {
        $pdo = $this->db->getConnection();
        $total = round(((float)$process_score * 0.4) + ((float)$final_score * 0.6), 2);
        $sql = "INSERT INTO grades (student_id, subject_code, process_score, final_score, total_score)
                VALUES (:sid, :sub, :ps, :fs, :ts)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':sid', $student_id, PDO::PARAM_STR);
        $stmt->bindValue(':sub', $subject_code, PDO::PARAM_STR);
        $stmt->bindValue(':ps', $process_score);
        $stmt->bindValue(':fs', $final_score);
        $stmt->bindValue(':ts', $total);
        return $stmt->execute();
    }

    public function update($id, $process_score, $final_score) {
        $pdo = $this->db->getConnection();
        $total = round(((float)$process_score * 0.4) + ((float)$final_score * 0.6), 2);
        $sql = "UPDATE grades
                SET process_score = :ps, final_score = :fs, total_score = :ts
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->bindValue(':ps', $process_score);
        $stmt->bindValue(':fs', $final_score);
        $stmt->bindValue(':ts', $total);
        return $stmt->execute();
    }

    public function delete($id) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM grades WHERE id = :id");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
