<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $db;
    private $classModel;
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3><p style='text-align:center;'><a href='index.php?action=classes'>Quay lại</a></p>");
        }
    }

    public function index() {
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');

            if ($class_code === '' || $class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } elseif (strlen($class_code) > 15) {
                $error = "Mã lớp tối đa 15 ký tự!";
            } elseif ($this->classModel->findById($class_code)) {
                $error = "Mã lớp này đã tồn tại!";
            } else {
                if ($this->classModel->create($class_code, $class_name, $major_code)) {
                    $_SESSION['flash_success'] = "Thêm lớp học '" . $class_code . "' thành công!";
                    header("Location: index.php?action=classes");
                    exit();
                }
                $error = "Thêm mới lớp học thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }

    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id || !($classItem = $this->classModel->findById($id))) {
            $_SESSION['flash_error'] = "Không tìm thấy lớp học!";
            header("Location: index.php?action=classes");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');
            if ($class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } else {
                if ($this->classModel->update($id, $class_name, $major_code)) {
                    $_SESSION['flash_success'] = "Cập nhật lớp học '" . $id . "' thành công!";
                    header("Location: index.php?action=classes");
                    exit();
                }
                $error = "Cập nhật lớp học thất bại!";
            }
            $classItem['class_name'] = $class_name;
            $classItem['major_code'] = $major_code;
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if ($id) {
            $studentCount = $this->classModel->countStudents($id);
            if ($studentCount > 0) {
                $_SESSION['flash_error'] = "Không thể xóa lớp '" . $id . "' vì vẫn còn " . $studentCount . " sinh viên đang thuộc lớp này. Vui lòng chuyển lớp hoặc xóa sinh viên trước!";
            } elseif ($this->classModel->delete($id)) {
                $_SESSION['flash_success'] = "Đã xóa lớp học '" . $id . "'!";
            } else {
                $_SESSION['flash_error'] = "Xóa lớp học thất bại!";
            }
        }
        header("Location: index.php?action=classes");
        exit();
    }
}
