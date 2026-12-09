<?php
// app/controllers/DashboardController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/StudentModel.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
require_once __DIR__ . '/../models/SubjectModel.php';
require_once __DIR__ . '/../models/GradeModel.php';
require_once __DIR__ . '/../models/UserModel.php';
class DashboardController {
    private $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
    }

    public function index() {
        $studentModel = new StudentModel($this->db);
        $classModel   = new ClassModel($this->db);
        $majorModel   = new MajorModel($this->db);
        $subjectModel = new SubjectModel($this->db);
        $gradeModel   = new GradeModel($this->db);
        $userModel    = new UserModel($this->db);

        $stats = [
            'students' => $studentModel->countAll(),
            'classes'  => $classModel->countAll(),
            'majors'   => $majorModel->countAll(),
            'subjects' => $subjectModel->countAll(),
            'users'    => $userModel->countAll(),
        ];

        $majors      = $majorModel->all();
        $classes     = $classModel->all();
        $topStudents = $gradeModel->topStudents(5);

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
