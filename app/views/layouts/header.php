<?php
$currentAction = isset($_GET['action']) ? $_GET['action'] : 'students';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=dashboard">QLSV MVC</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <?php if (isset($_SESSION['user'])): ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentAction === 'dashboard' ? 'active fw-bold' : '' ?>" href="index.php?action=dashboard">Tổng quan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentAction, 'student') ? 'active fw-bold' : '' ?>" href="index.php?action=students">Sinh viên</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentAction, 'class') ? 'active fw-bold' : '' ?>" href="index.php?action=classes">Lớp học</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentAction, 'major') ? 'active fw-bold' : '' ?>" href="index.php?action=majors">Chuyên ngành</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentAction, 'subject') ? 'active fw-bold' : '' ?>" href="index.php?action=subjects">Môn học</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($currentAction, 'grade') ? 'active fw-bold' : '' ?>" href="index.php?action=grades">Bảng điểm</a>
                    </li>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($currentAction, 'user') ? 'active fw-bold' : '' ?>" href="index.php?action=users">Tài khoản</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center text-white gap-2 flex-wrap">
                    <span class="small">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username'], ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars($_SESSION['user']['role'], ENT_QUOTES, 'UTF-8') ?>)</span>
                    <a href="index.php?action=change-password" class="btn btn-outline-light btn-sm">Đổi mật khẩu</a>
                    <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mb-5">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
    <div class="row">
