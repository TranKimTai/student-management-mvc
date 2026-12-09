<?php
// app/controllers/GradeController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/GradeModel.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/SubjectModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
class GradeController {
    private $db;
    private $gradeModel;
    private $studentModel;
    private $subjectModel;
    private $classModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->gradeModel = new GradeModel($this->db);
        $this->studentModel = new StudentModel($this->db);
        $this->subjectModel = new SubjectModel($this->db);
        $this->classModel = new ClassModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3><p style='text-align:center;'><a href='index.php?action=grades'>Quay lại</a></p>");
        }
    }

    private function getFiltersFromRequest() {
        return [
            'class_code'   => trim($_GET['class_code'] ?? ''),
            'subject_code' => trim($_GET['subject_code'] ?? ''),
            'keyword'      => trim($_GET['keyword'] ?? ''),
        ];
    }

    public function index() {
        $filters = $this->getFiltersFromRequest();
        $perPage = 8;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalGrades = $this->gradeModel->countFiltered($filters);
        $totalPages = max(1, (int)ceil($totalGrades / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        $grades   = $this->gradeModel->filter($filters, $perPage, $offset);
        $classes  = $this->classModel->all();
        $subjects = $this->subjectModel->all();

        require_once __DIR__ . '/../views/grades/index.php';
    }

    public function exportCsv() {
        $filters = $this->getFiltersFromRequest();
        $grades = $this->gradeModel->filter($filters, null, 0);

        $filename = 'bang-diem-sinh-vien-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fwrite($out, "ï»¿");
        fputcsv($out, ['MSSV', 'Họ và Tên', 'Lớp', 'Mã môn', 'Tên môn học', 'Tín chỉ', 'Điểm QT (40%)', 'Điểm CK (60%)', 'Tổng kết', 'Xếp loại']);
        foreach ($grades as $g) {
            $rank = GradeModel::classify($g['total_score']);
            fputcsv($out, [
                $g['student_id'],
                $g['fullname'],
                $g['class_code'],
                $g['subject_code'],
                $g['subject_name'],
                $g['credits'],
                number_format((float)$g['process_score'], 2),
                number_format((float)$g['final_score'], 2),
                number_format((float)$g['total_score'], 2),
                $rank['label']
            ]);
        }
        fclose($out);
        exit();
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        $selectedStudent = trim($_GET['student_id'] ?? '');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id    = trim($_POST['student_id'] ?? '');
            $subject_code  = trim($_POST['subject_code'] ?? '');
            $process_score = $_POST['process_score'] ?? '';
            $final_score   = $_POST['final_score'] ?? '';
            $selectedStudent = $student_id;

            if ($student_id === '' || $subject_code === '' || $process_score === '' || $final_score === '') {
                $error = "Vui lòng nhập đầy đủ thông tin điểm!";
            } elseif (!is_numeric($process_score) || !is_numeric($final_score)) {
                $error = "Điểm phải là giá trị số hợp lệ!";
            } elseif ((float)$process_score < 0 || (float)$process_score > 10 || (float)$final_score < 0 || (float)$final_score > 10) {
                $error = "Điểm quá trình và điểm cuối kỳ phải nằm trong khoảng 0 đến 10!";
            } elseif ($this->gradeModel->exists($student_id, $subject_code)) {
                $error = "Sinh viên này đã có điểm môn học này! Hãy chọn chức năng Sửa để cập nhật.";
            } else {
                if ($this->gradeModel->create($student_id, $subject_code, (float)$process_score, (float)$final_score)) {
                    $_SESSION['flash_success'] = "Nhập điểm cho sinh viên '" . $student_id . "' thành công!";
                    header("Location: index.php?action=grades");
                    exit();
                }
                $error = "Lưu điểm thất bại!";
            }
        }
        $students = $this->studentModel->all();
        $subjects = $this->subjectModel->all();
        require_once __DIR__ . '/../views/grades/create.php';
    }

    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id || !($grade = $this->gradeModel->findById($id))) {
            $_SESSION['flash_error'] = "Không tìm thấy bản ghi điểm!";
            header("Location: index.php?action=grades");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $process_score = $_POST['process_score'] ?? '';
            $final_score   = $_POST['final_score'] ?? '';

            if (!is_numeric($process_score) || !is_numeric($final_score)) {
                $error = "Điểm phải là giá trị số hợp lệ!";
            } elseif ((float)$process_score < 0 || (float)$process_score > 10 || (float)$final_score < 0 || (float)$final_score > 10) {
                $error = "Điểm phải nằm trong khoảng 0 đến 10!";
            } else {
                if ($this->gradeModel->update($id, (float)$process_score, (float)$final_score)) {
                    $_SESSION['flash_success'] = "Cập nhật điểm thành công!";
                    header("Location: index.php?action=grades");
                    exit();
                }
                $error = "Cập nhật điểm thất bại!";
            }
            $grade['process_score'] = $process_score;
            $grade['final_score'] = $final_score;
        }
        require_once __DIR__ . '/../views/grades/edit.php';
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if ($id) {
            if ($this->gradeModel->delete($id)) {
                $_SESSION['flash_success'] = "Đã xóa bản ghi điểm!";
            } else {
                $_SESSION['flash_error'] = "Xóa bản ghi điểm thất bại!";
            }
        }
        header("Location: index.php?action=grades");
        exit();
    }
}
