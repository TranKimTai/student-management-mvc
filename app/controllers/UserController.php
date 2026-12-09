<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $db;
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center; margin-top:40px;'>Truy cập bị từ chối: Chỉ admin mới được quản lý tài khoản!</h3><p style='text-align:center;'><a href='index.php?action=students'>Quay lại</a></p>");
        }
        $this->db = new DataBase();
        $this->userModel = new UserModel($this->db);
    }

    public function index() {
        $users = $this->userModel->all();
        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role     = trim($_POST['role'] ?? 'user');

            if ($username === '' || $password === '') {
                $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
            } elseif (strlen($username) > 50) {
                $error = "Tên đăng nhập tối đa 50 ký tự!";
            } elseif (strlen($password) < 6) {
                $error = "Mật khẩu phải có ít nhất 6 ký tự!";
            } elseif (!in_array($role, ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findByUsername($username)) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } else {
                if ($this->userModel->create($username, $password, $role)) {
                    $_SESSION['flash_success'] = "Thêm tài khoản '" . $username . "' thành công!";
                    header("Location: index.php?action=users");
                    exit();
                }
                $error = "Thêm mới tài khoản thất bại!";
            }
        }
        require_once __DIR__ . '/../views/users/create.php';
    }

    public function edit($id = null) {
        if (!$id || !($userItem = $this->userModel->findByUsername($id))) {
            $_SESSION['flash_error'] = "Không tìm thấy tài khoản!";
            header("Location: index.php?action=users");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role        = trim($_POST['role'] ?? 'user');
            $newPassword = trim($_POST['password'] ?? '');

            if (!in_array($role, ['admin', 'user'], true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($id === $_SESSION['user']['username'] && $role !== 'admin') {
                $error = "Không thể tự hạ quyền tài khoản đang đăng nhập!";
            } elseif ($newPassword !== '' && strlen($newPassword) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            } else {
                if ($this->userModel->update($id, $role, $newPassword !== '' ? $newPassword : null)) {
                    $_SESSION['flash_success'] = "Cập nhật tài khoản '" . $id . "' thành công!";
                    header("Location: index.php?action=users");
                    exit();
                }
                $error = "Cập nhật tài khoản thất bại!";
            }
            $userItem['role'] = $role;
        }
        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function delete($id = null) {
        if ($id) {
            if ($id === $_SESSION['user']['username']) {
                $_SESSION['flash_error'] = "Không thể xóa tài khoản đang đăng nhập!";
            } elseif ($this->userModel->delete($id)) {
                $_SESSION['flash_success'] = "Đã xóa tài khoản '" . $id . "'!";
            } else {
                $_SESSION['flash_error'] = "Xóa tài khoản thất bại!";
            }
        }
        header("Location: index.php?action=users");
        exit();
    }
}
