<?php
// app/controllers/AuthController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class AuthController {
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $db = new DataBase();
        $this->userModel = new UserModel($db);
    }

    public function login() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php?action=students");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $user = $this->userModel->authenticate($username, $password);
            if ($user) {
                $_SESSION['user'] = [
                    'username' => $user['username'],
                    'role'     => $user['role']
                ];
                header("Location: index.php?action=dashboard");
                exit();
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu không chính xác!";
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function changePassword() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword     = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $username        = $_SESSION['user']['username'];

            if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                $error = "Vui lòng nhập đầy đủ các trường mật khẩu!";
            } elseif (!$this->userModel->authenticate($username, $currentPassword)) {
                $error = "Mật khẩu hiện tại không chính xác!";
            } elseif (strlen($newPassword) < 6) {
                $error = "Mật khẩu mới phải có ít nhất 6 ký tự!";
            } elseif ($newPassword !== $confirmPassword) {
                $error = "Xác nhận mật khẩu mới không khớp!";
            } elseif ($newPassword === $currentPassword) {
                $error = "Mật khẩu mới không được trùng với mật khẩu hiện tại!";
            } else {
                if ($this->userModel->changePassword($username, $newPassword)) {
                    $_SESSION['flash_success'] = "Đổi mật khẩu thành công!";
                    header("Location: index.php?action=change-password");
                    exit();
                } else {
                    $error = "Đổi mật khẩu thất bại, vui lòng thử lại!";
                }
            }
        }
        require_once __DIR__ . '/../views/auth/change_password.php';
    }

    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}
