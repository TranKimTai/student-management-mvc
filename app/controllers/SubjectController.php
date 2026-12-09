<?php
// app/controllers/SubjectController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/SubjectModel.php';
class SubjectController {
    private $db;
    private $subjectModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->subjectModel = new SubjectModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3><p style='text-align:center;'><a href='index.php?action=subjects'>Quay lại</a></p>");
        }
    }

    public function index() {
        $subjects = $this->subjectModel->all();
        require_once __DIR__ . '/../views/subjects/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject_code = strtoupper(trim($_POST['subject_code'] ?? ''));
            $subject_name = trim($_POST['subject_name'] ?? '');
            $credits      = (int)($_POST['credits'] ?? 0);

            if ($subject_code === '' || $subject_name === '') {
                $error = "Vui lòng nhập đầy đủ mã và tên môn học!";
            } elseif (strlen($subject_code) > 10) {
                $error = "Mã môn học tối đa 10 ký tự!";
            } elseif ($credits < 1 || $credits > 10) {
                $error = "Số tín chỉ phải từ 1 đến 10!";
            } elseif ($this->subjectModel->findById($subject_code)) {
                $error = "Mã môn học này đã tồn tại!";
            } else {
                if ($this->subjectModel->create($subject_code, $subject_name, $credits)) {
                    $_SESSION['flash_success'] = "Thêm môn học '" . $subject_name . "' thành công!";
                    header("Location: index.php?action=subjects");
                    exit();
                }
                $error = "Thêm mới môn học thất bại!";
            }
        }
        require_once __DIR__ . '/../views/subjects/create.php';
    }

    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id || !($subject = $this->subjectModel->findById($id))) {
            $_SESSION['flash_error'] = "Không tìm thấy môn học!";
            header("Location: index.php?action=subjects");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $subject_name = trim($_POST['subject_name'] ?? '');
            $credits      = (int)($_POST['credits'] ?? 0);

            if ($subject_name === '') {
                $error = "Vui lòng nhập tên môn học!";
            } elseif ($credits < 1 || $credits > 10) {
                $error = "Số tín chỉ phải từ 1 đến 10!";
            } else {
                if ($this->subjectModel->update($id, $subject_name, $credits)) {
                    $_SESSION['flash_success'] = "Cập nhật môn học '" . $id . "' thành công!";
                    header("Location: index.php?action=subjects");
                    exit();
                }
                $error = "Cập nhật môn học thất bại!";
            }
            $subject['subject_name'] = $subject_name;
            $subject['credits'] = $credits;
        }
        require_once __DIR__ . '/../views/subjects/edit.php';
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if ($id) {
            $gradeCount = $this->subjectModel->countGrades($id);
            if ($gradeCount > 0) {
                $_SESSION['flash_error'] = "Không thể xóa môn học '" . $id . "' vì đã có " . $gradeCount . " bản ghi điểm của sinh viên!";
            } elseif ($this->subjectModel->delete($id)) {
                $_SESSION['flash_success'] = "Đã xóa môn học '" . $id . "'!";
            } else {
                $_SESSION['flash_error'] = "Xóa môn học thất bại!";
            }
        }
        header("Location: index.php?action=subjects");
        exit();
    }
}
