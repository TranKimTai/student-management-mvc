<?php
// app/models/StudentModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class StudentModel {
    public $student_id;
    public $fullname;
    public $email;
    public $phone;
    public $class_code;
    public $avatar;
    public $class_name;
    public $major_code;
    public $major_name;
    public $avg_score;
    private $db;

    public function __construct(DataBase $db, $id = null, $fullname = '', $email = '', $phone = '', $class_code = '', $avatar = null) {
        $this->db = $db;
        $this->student_id = $id;
        $this->fullname = $fullname;
        $this->email = $email;
        $this->phone = $phone;
        $this->class_code = $class_code;
        $this->avatar = $avatar;
    }

    private function buildFilterQuery($filters) {
        $conditions = [];
        $params = [];

        if (!empty($filters['class_code'])) {
            $conditions[] = "s.class_code = :class_code";
            $params[':class_code'] = $filters['class_code'];
        }
        if (!empty($filters['major_code'])) {
            $conditions[] = "c.major_code = :major_code";
            $params[':major_code'] = $filters['major_code'];
        }
        if (!empty($filters['keyword'])) {
            $kw = '%' . $filters['keyword'] . '%';
            $conditions[] = "(s.student_id LIKE :kw1 OR s.fullname LIKE :kw2 OR s.email LIKE :kw3 OR s.phone LIKE :kw4)";
            $params[':kw1'] = $kw;
            $params[':kw2'] = $kw;
            $params[':kw3'] = $kw;
            $params[':kw4'] = $kw;
        }

        $where = empty($conditions) ? '' : ' WHERE ' . implode(' AND ', $conditions);
        return [$where, $params];
    }

    public function countFiltered($filters = []) {
        $pdo = $this->db->getConnection();
        list($where, $params) = $this->buildFilterQuery($filters);
        $sql = "SELECT COUNT(*)
                FROM students s
                JOIN classes c ON s.class_code = c.class_code
                JOIN majors m ON c.major_code = m.major_code" . $where;
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function countAll() {
        $pdo = $this->db->getConnection();
        return (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    }

    public function filter($filters = [], $limit = null, $offset = 0) {
        $pdo = $this->db->getConnection();
        list($where, $params) = $this->buildFilterQuery($filters);
        $sql = "SELECT s.*, c.class_name, c.major_code, m.major_name,
                       (SELECT ROUND(AVG(g.total_score), 2) FROM grades g WHERE g.student_id = s.student_id) AS avg_score
                FROM students s
                JOIN classes c ON s.class_code = c.class_code
                JOIN majors m ON c.major_code = m.major_code" . $where . "
                ORDER BY s.student_id DESC";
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
        $rows = $stmt->fetchAll();
        $list = [];
        foreach ($rows as $row) {
            $st = new StudentModel(
                $this->db,
                $row['student_id'],
                $row['fullname'],
                $row['email'],
                $row['phone'],
                $row['class_code'],
                $row['avatar'] ?? null
            );
            $st->class_name = $row['class_name'];
            $st->major_code = $row['major_code'];
            $st->major_name = $row['major_name'];
            $st->avg_score  = $row['avg_score'];
            $list[] = $st;
        }
        return $list;
    }

    public function all($class_code_filter = null) {
        $filters = [];
        if ($class_code_filter) {
            $filters['class_code'] = $class_code_filter;
        }
        return $this->filter($filters, null, 0);
    }

    public function findById($id) {
        $pdo = $this->db->getConnection();
        $sql = "SELECT s.*, c.class_name, c.major_code, m.major_name,
                       (SELECT ROUND(AVG(g.total_score), 2) FROM grades g WHERE g.student_id = s.student_id) AS avg_score
                FROM students s
                JOIN classes c ON s.class_code = c.class_code
                JOIN majors m ON c.major_code = m.major_code
                WHERE s.student_id = :id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) return null;
        $st = new StudentModel(
            $this->db,
            $row['student_id'],
            $row['fullname'],
            $row['email'],
            $row['phone'],
            $row['class_code'],
            $row['avatar'] ?? null
        );
        $st->class_name = $row['class_name'];
        $st->major_code = $row['major_code'];
        $st->major_name = $row['major_name'];
        $st->avg_score  = $row['avg_score'];
        return $st;
    }

    public function save($is_update = false) {
        $pdo = $this->db->getConnection();
        if ($is_update) {
            $sql = "UPDATE students
                    SET fullname = :fullname, email = :email, phone = :phone, class_code = :class_code, avatar = :avatar
                    WHERE student_id = :id";
        } else {
            $sql = "INSERT INTO students (student_id, fullname, email, phone, class_code, avatar)
                    VALUES (:id, :fullname, :email, :phone, :class_code, :avatar)";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $this->student_id, PDO::PARAM_STR);
        $stmt->bindValue(':fullname', $this->fullname, PDO::PARAM_STR);
        $stmt->bindValue(':email', $this->email, PDO::PARAM_STR);
        $stmt->bindValue(':phone', $this->phone, PDO::PARAM_STR);
        $stmt->bindValue(':class_code', $this->class_code, PDO::PARAM_STR);
        if ($this->avatar === null || $this->avatar === '') {
            $stmt->bindValue(':avatar', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':avatar', $this->avatar, PDO::PARAM_STR);
        }
        return $stmt->execute();
    }

    public function delete() {
        if (!$this->student_id) return false;
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = :id");
        $stmt->bindValue(':id', $this->student_id, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
