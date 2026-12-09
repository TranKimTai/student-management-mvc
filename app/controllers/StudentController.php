<?php
// app/controllers/StudentController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
require_once __DIR__ . '/../models/GradeModel.php';
class StudentController {
    private $db;
    private $studentModel;
    private $classModel;
    private $majorModel;
    private $gradeModel;
    private $uploadDir;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->studentModel = new StudentModel($this->db);
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
        $this->gradeModel = new GradeModel($this->db);
        $this->uploadDir = __DIR__ . '/../../public/uploads/avatars/';
    }

    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3><p style='text-align:center;'><a href='index.php?action=students'>Quay lại</a></p>");
        }
    }

    private function handleAvatarUpload($student_id, $oldAvatar = null, &$error = '') {
        if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
            return $oldAvatar;
        }
        if ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $error = "Tải ảnh đại diện thất bại (mã lỗi: " . $_FILES['avatar']['error'] . ").";
            return false;
        }
        if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $error = "Ảnh đại diện không được vượt quá 2MB!";
            return false;
        }
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            $error = "Chỉ chấp nhận ảnh định dạng JPG, JPEG, PNG hoặc WEBP!";
            return false;
        }
        $imgInfo = @getimagesize($_FILES['avatar']['tmp_name']);
        if ($imgInfo === false) {
            $error = "Tệp tải lên không phải là ảnh hợp lệ!";
            return false;
        }
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
        $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', $student_id);
        $fileName = 'sv_' . $safeId . '_' . time() . '.' . $ext;
        $targetPath = $this->uploadDir . $fileName;
        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], $targetPath)) {
            $error = "Không thể lưu ảnh đại diện vào máy chủ!";
            return false;
        }
        if (!empty($oldAvatar)) {
            $oldPath = $this->uploadDir . basename($oldAvatar);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }
        return 'uploads/avatars/' . $fileName;
    }

    private function removeAvatarFile($avatar) {
        if (!empty($avatar)) {
            $path = $this->uploadDir . basename($avatar);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    private function getFiltersFromRequest() {
        return [
            'class_code' => trim($_GET['class_code'] ?? ''),
            'major_code' => trim($_GET['major_code'] ?? ''),
            'keyword'    => trim($_GET['keyword'] ?? ''),
        ];
    }

    public function index() {
        $filters = $this->getFiltersFromRequest();
        $perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 5;
        if (!in_array($perPage, [5, 10, 20, 50], true)) {
            $perPage = 5;
        }
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

        $totalStudents = $this->studentModel->countFiltered($filters);
        $totalPages = max(1, (int)ceil($totalStudents / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        $students = $this->studentModel->filter($filters, $perPage, $offset);
        $classes  = $this->classModel->all();
        $majors   = $this->majorModel->all();

        require_once __DIR__ . '/../views/students/index.php';
    }

    public function exportCsv() {
        $filters = $this->getFiltersFromRequest();
        $students = $this->studentModel->filter($filters, null, 0);

        $filename = 'danh-sach-sinh-vien-' . date('Ymd-His') . '.csv';
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // UTF-8 BOM để Excel hiển thị đúng tiếng Việt
        fwrite($out, "ï»¿");
        fputcsv($out, ['MSSV', 'Họ và Tên', 'Email', 'Số điện thoại', 'Mã lớp', 'Tên lớp', 'Chuyên ngành', 'Điểm TB']);
        foreach ($students as $st) {
            fputcsv($out, [
                $st->student_id,
                $st->fullname,
                $st->email,
                $st->phone,
                $st->class_code,
                $st->class_name,
                $st->major_name,
                $st->avg_score !== null ? number_format((float)$st->avg_score, 2) : 'Chưa có'
            ]);
        }
        fclose($out);
        exit();
    }

    public function detail($id = null) {
        if (!$id) {
            header("Location: index.php?action=students");
            exit();
        }
        $student = $this->studentModel->findById($id);
        if (!$student) {
            $_SESSION['flash_error'] = "Không tìm thấy sinh viên!";
            header("Location: index.php?action=students");
            exit();
        }
        $grades = $this->gradeModel->getByStudent($id);
        $weightedSum = 0;
        $totalCredits = 0;
        foreach ($grades as $g) {
            $weightedSum += ((float)$g['total_score'] * (int)$g['credits']);
            $totalCredits += (int)$g['credits'];
        }
        $gpa = ($totalCredits > 0) ? round($weightedSum / $totalCredits, 2) : null;
        $rank = GradeModel::classify($gpa);

        require_once __DIR__ . '/../views/students/detail.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student_id = trim($_POST['student_id'] ?? '');
            $fullname   = trim($_POST['fullname'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $phone      = trim($_POST['phone'] ?? '');
            $class_code = trim($_POST['class_code'] ?? '');

            $existing = $this->studentModel->findById($student_id);
            if ($student_id === '' || $fullname === '' || $email === '' || $phone === '' || $class_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin sinh viên!";
            } elseif (strlen($student_id) > 9) {
                $error = "Mã số sinh viên tối đa 9 ký tự!";
            } elseif ($existing) {
                $error = "Mã số sinh viên này đã tồn tại!";
            } else {
                $avatarPath = $this->handleAvatarUpload($student_id, null, $error);
                if ($avatarPath !== false) {
                    $newStudent = new StudentModel($this->db, $student_id, $fullname, $email, $phone, $class_code, $avatarPath);
                    if ($newStudent->save(false)) {
                        $_SESSION['flash_success'] = "Thêm sinh viên '" . $fullname . "' thành công!";
                        header("Location: index.php?action=students&class_code=" . urlencode($class_code));
                        exit();
                    } else {
                        $this->removeAvatarFile($avatarPath);
                        $error = "Thêm mới sinh viên thất bại!";
                    }
                }
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/create.php';
    }

    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id) {
            header("Location: index.php?action=students");
            exit();
        }
        $student = $this->studentModel->findById($id);
        if (!$student) {
            $_SESSION['flash_error'] = "Không tìm thấy sinh viên cần sửa!";
            header("Location: index.php?action=students");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $student->fullname   = trim($_POST['fullname'] ?? '');
            $student->email      = trim($_POST['email'] ?? '');
            $student->phone      = trim($_POST['phone'] ?? '');
            $student->class_code = trim($_POST['class_code'] ?? '');
            $removeAvatar        = !empty($_POST['remove_avatar']);

            $avatarPath = $student->avatar;
            if ($removeAvatar) {
                $this->removeAvatarFile($student->avatar);
                $avatarPath = null;
            }
            $uploaded = $this->handleAvatarUpload($student->student_id, $avatarPath, $error);
            if ($uploaded !== false) {
                $student->avatar = $uploaded;
                if ($student->save(true)) {
                    $_SESSION['flash_success'] = "Cập nhật thông tin sinh viên '" . $student->fullname . "' thành công!";
                    header("Location: index.php?action=students&class_code=" . urlencode($student->class_code));
                    exit();
                } else {
                    $error = "Cập nhật sinh viên thất bại!";
                }
            }
        }
        $classes = $this->classModel->all();
        require_once __DIR__ . '/../views/students/edit.php';
    }

    public function delete($id = null) {
        $this->requireAdmin();
        if ($id) {
            $student = $this->studentModel->findById($id);
            if ($student) {
                $class_code = $student->class_code;
                $fullname   = $student->fullname;
                $avatar     = $student->avatar;
                if ($student->delete()) {
                    $this->removeAvatarFile($avatar);
                    $_SESSION['flash_success'] = "Đã xóa sinh viên '" . $fullname . "'!";
                } else {
                    $_SESSION['flash_error'] = "Xóa sinh viên thất bại!";
                }
                header("Location: index.php?action=students&class_code=" . urlencode($class_code));
                exit();
            }
        }
        header("Location: index.php?action=students");
        exit();
    }
}
