<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $db;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3><p style='text-align:center;'><a href='index.php?action=majors'>Quay lại</a></p>");
        }
    }

    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code'] ?? ''));
            $major_name = trim($_POST['major_name'] ?? '');

            if ($major_code === '' || $major_name === '') {
                $error = "Vui lòng nhập đầy đủ thông tin chuyên ngành!";
            } elseif (strlen($major_code) > 5) {
                $error = "Mã chuyên ngành tối đa 5 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã chuyên ngành này đã tồn tại!";
            } else {
                if ($this->majorModel->create($major_code, $major_name)) {
                    $_SESSION['flash_success'] = "Thêm chuyên ngành '" . $major_name . "' thành công!";
                    header("Location: index.php?action=majors");
                    exit();
                }
                $error = "Thêm mới chuyên ngành thất bại!";
            }
        }
        require_once __DIR__ . '/../views/majors/create.php';
    }

    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id || !($major = $this->majorModel->findById($id))) {
            $_SESSION['flash_error'] = "Không tìm thấy chuyên ngành!";
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name = trim($_POST['major_name'] ?? '');
            if ($major_name === '') {
                $error = "Vui lòng nhập tên chuyên ngành!";
            } else {
                if ($this->majorModel->update($id, $major_name)) {
                    $_SESSION['flash_success'] = "Cập nhật chuyên ngành '" . $id . "' thành công!";
                    header("Location: index.php?action=majors");
                    exit();
                }
                $error = "Cập nhật chuyên ngành thất bại!";
            }
            $major['major_name'] = $major_name;
        }
        require_once __DIR__ . '/../views/majors/edit.php';
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if ($id) {
            $classCount = $this->majorModel->countClasses($id);
            if ($classCount > 0) {
                $_SESSION['flash_error'] = "Không thể xóa chuyên ngành '" . $id . "' vì vẫn còn " . $classCount . " lớp học trực thuộc. Vui lòng chuyển hoặc xóa lớp trước!";
            } elseif ($this->majorModel->delete($id)) {
                $_SESSION['flash_success'] = "Đã xóa chuyên ngành '" . $id . "'!";
            } else {
                $_SESSION['flash_error'] = "Xóa chuyên ngành thất bại!";
            }
        }
        header("Location: index.php?action=majors");
        exit();
    }
}
