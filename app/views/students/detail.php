<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$parts = preg_split('/\s+/', trim($student->fullname));
$initial = mb_strtoupper(mb_substr(end($parts), 0, 1, 'UTF-8'), 'UTF-8');
?>
<div class="col-md-10 offset-md-1">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">THÔNG TIN CHI TIẾT SINH VIÊN</h4>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?action=student-edit&id=<?= urlencode($student->student_id) ?>" class="btn btn-warning btn-sm">Sửa thông tin</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <?php if (!empty($student->avatar)): ?>
                        <img src="<?= htmlspecialchars($student->avatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" class="avatar-lg shadow-sm">
                    <?php else: ?>
                        <div class="avatar-placeholder avatar-placeholder-lg mx-auto shadow-sm"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <div class="mt-2 fw-bold"><?= htmlspecialchars($student->fullname, ENT_QUOTES, 'UTF-8') ?></div>
                    <span class="badge bg-secondary"><?= htmlspecialchars($student->student_id, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="col-md-9">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th width="30%">Mã số sinh viên</th>
                            <td><strong><?= htmlspecialchars($student->student_id, ENT_QUOTES, 'UTF-8') ?></strong></td>
                        </tr>
                        <tr>
                            <th>Họ và Tên</th>
                            <td><?= htmlspecialchars($student->fullname, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($student->email, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <tr>
                            <th>Số điện thoại</th>
                            <td><?= htmlspecialchars($student->phone, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <tr>
                            <th>Lớp học</th>
                            <td><?= htmlspecialchars($student->class_name, ENT_QUOTES, 'UTF-8') ?> (Mã: <?= htmlspecialchars($student->class_code, ENT_QUOTES, 'UTF-8') ?>)</td>
                        </tr>
                        <tr>
                            <th>Ngành đào tạo</th>
                            <td><?= htmlspecialchars($student->major_name, ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                        <tr>
                            <th>Điểm trung bình (GPA)</th>
                            <td>
                                <?php if ($gpa !== null): ?>
                                    <strong><?= number_format($gpa, 2) ?></strong>
                                    <span class="badge <?= $rank['badge'] ?> ms-2"><?= $rank['label'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Chưa có điểm</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span class="fw-bold">BẢNG ĐIỂM HỌC TẬP</span>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?action=grade-create&student_id=<?= urlencode($student->student_id) ?>" class="btn btn-success btn-sm">+ Nhập điểm môn</a>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã môn</th>
                            <th>Tên môn học</th>
                            <th class="text-center">Tín chỉ</th>
                            <th class="text-center">Quá trình (40%)</th>
                            <th class="text-center">Cuối kỳ (60%)</th>
                            <th class="text-center">Tổng kết</th>
                            <th class="text-center">Xếp loại</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grades)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Sinh viên chưa có điểm môn học nào.</td></tr>
                        <?php else: ?>
                            <?php foreach ($grades as $g): ?>
                                <?php $gr = GradeModel::classify($g['total_score']); ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($g['subject_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td><?= htmlspecialchars($g['subject_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-center"><?= (int)$g['credits'] ?></td>
                                    <td class="text-center"><?= number_format((float)$g['process_score'], 2) ?></td>
                                    <td class="text-center"><?= number_format((float)$g['final_score'], 2) ?></td>
                                    <td class="text-center fw-bold"><?= number_format((float)$g['total_score'], 2) ?></td>
                                    <td class="text-center"><span class="badge <?= $gr['badge'] ?>"><?= $gr['label'] ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-secondary">Quay lại danh sách</a>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
