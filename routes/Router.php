<?php
// routes/Router.php
class Router {
    private $routes = [];
    public function __construct() {
        // --- 1. Nhóm Xác thực (Auth) ---
        $this->addRoute('login',           'AuthController', 'login');
        $this->addRoute('logout',          'AuthController', 'logout');
        $this->addRoute('change-password', 'AuthController', 'changePassword');

        // --- 2. Trang Tổng quan (Dashboard) ---
        $this->addRoute('dashboard',       'DashboardController', 'index');

        // --- 3. Nhóm Quản lý Sinh viên ---
        $this->addRoute('students',        'StudentController', 'index');
        $this->addRoute('student-detail',  'StudentController', 'detail');
        $this->addRoute('student-create',  'StudentController', 'create');
        $this->addRoute('student-edit',    'StudentController', 'edit');
        $this->addRoute('student-delete',  'StudentController', 'delete');
        $this->addRoute('student-export',  'StudentController', 'exportCsv');

        // --- 4. Nhóm Quản lý Lớp học ---
        $this->addRoute('classes',         'ClassController', 'index');
        $this->addRoute('class-create',    'ClassController', 'create');
        $this->addRoute('class-edit',      'ClassController', 'edit');
        $this->addRoute('class-delete',    'ClassController', 'delete');

        // --- 5. Nhóm Quản lý Chuyên ngành ---
        $this->addRoute('majors',          'MajorController', 'index');
        $this->addRoute('major-create',    'MajorController', 'create');
        $this->addRoute('major-edit',      'MajorController', 'edit');
        $this->addRoute('major-delete',    'MajorController', 'delete');

        // --- 6. Nhóm Quản lý Môn học ---
        $this->addRoute('subjects',        'SubjectController', 'index');
        $this->addRoute('subject-create',  'SubjectController', 'create');
        $this->addRoute('subject-edit',    'SubjectController', 'edit');
        $this->addRoute('subject-delete',  'SubjectController', 'delete');

        // --- 7. Nhóm Quản lý Bảng điểm ---
        $this->addRoute('grades',          'GradeController', 'index');
        $this->addRoute('grade-create',    'GradeController', 'create');
        $this->addRoute('grade-edit',      'GradeController', 'edit');
        $this->addRoute('grade-delete',    'GradeController', 'delete');
        $this->addRoute('grade-export',    'GradeController', 'exportCsv');

        // --- 8. Nhóm Quản lý Tài khoản ---
        $this->addRoute('users',           'UserController', 'index');
        $this->addRoute('user-create',     'UserController', 'create');
        $this->addRoute('user-edit',       'UserController', 'edit');
        $this->addRoute('user-delete',     'UserController', 'delete');
    }

    private function addRoute($action, $controller, $method) {
        $this->routes[$action] = [
            'controller' => $controller,
            'method'     => $method
        ];
    }

    public function dispatch() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'students';
        if (array_key_exists($action, $this->routes)) {
            $controllerName = $this->routes[$action]['controller'];
            $methodName     = $this->routes[$action]['method'];
            $controllerFile = __DIR__ . "/../app/controllers/" . $controllerName . ".php";
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controllerObject = new $controllerName();
                $id = isset($_GET['id']) ? $_GET['id'] : null;
                if ($id !== null) {
                    $controllerObject->$methodName($id);
                } else {
                    $controllerObject->$methodName();
                }
            } else {
                die("Lỗi hệ thống: Không tìm thấy file Controller: " . $controllerName);
            }
        } else {
            http_response_code(404);
            echo "<h1 style='text-align:center; margin-top:50px;'>404 - Trang bạn yêu cầu không tồn tại!</h1>";
        }
    }
}
