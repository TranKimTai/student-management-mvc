<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">TỔNG QUAN HỆ THỐNG QUẢN LÝ SINH VIÊN</h4>
        <a href="index.php?action=students" class="btn btn-primary btn-sm">Đi tới Danh sách Sinh viên</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <div class="small text-uppercase opacity-75">Tổng Sinh viên</div>
                    <div class="display-6 fw-bold my-1"><?= $stats['students'] ?></div>
                    <a href="index.php?action=students" class="text-white small text-decoration-none">Xem chi tiết &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm bg-success text-white h-100">
                <div class="card-body">
                    <div class="small text-uppercase opacity-75">Tổng Lớp học</div>
                    <div class="display-6 fw-bold my-1"><?= $stats['classes'] ?></div>
                    <a href="index.php?action=classes" class="text-white small text-decoration-none">Xem chi tiết &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm bg-info text-dark h-100">
                <div class="card-body">
                    <div class="small text-uppercase opacity-75">Chuyên ngành</div>
                    <div class="display-6 fw-bold my-1"><?= $stats['majors'] ?></div>
                    <a href="index.php?action=majors" class="text-dark small text-decoration-none">Xem chi tiết &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stat-card shadow-sm bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="small text-uppercase opacity-75">Môn học<?= ($_SESSION['user']['role'] === 'admin') ? ' / Tài khoản' : '' ?></div>
                    <div class="display-6 fw-bold my-1">
                        <?= $stats['subjects'] ?><?= ($_SESSION['user']['role'] === 'admin') ? ' / ' . $stats['users'] : '' ?>
                    </div>
                    <a href="index.php?action=subjects" class="text-dark small text-decoration-none">Xem môn học &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white fw-bold">Thống kê Sinh viên theo Chuyên ngành</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Chuyên ngành</th>
                                    <th class="text-center text-nowrap">Số lớp</th>
                                    <th class="text-center text-nowrap">Sinh viên</th>
                                    <th style="width: 30%;">Tỷ lệ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($majors)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Chưa có dữ liệu chuyên ngành.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($majors as $m): ?>
                                        <?php $pct = ($stats['students'] > 0) ? round(((int)$m['student_count'] / $stats['students']) * 100) : 0; ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($m['major_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                <small class="text-muted d-block"><?= htmlspecialchars($m['major_code'], ENT_QUOTES, 'UTF-8') ?></small>
                                            </td>
                                            <td class="text-center"><span class="badge bg-secondary"><?= (int)$m['class_count'] ?></span></td>
                                            <td class="text-center"><span class="badge bg-primary"><?= (int)$m['student_count'] ?></span></td>
                                            <td>
                                                <div class="progress" style="height: 18px;">
                                                    <div class="progress-bar bg-primary" style="width: <?= $pct ?>%;"><?= $pct ?>%</div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                    <span>Top Sinh viên theo Điểm trung bình (GPA)</span>
                    <a href="index.php?action=grades" class="btn btn-outline-light btn-sm py-0">Xem bảng điểm</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sinh viên</th>
                                    <th>Lớp</th>
                                    <th class="text-center">Số môn</th>
                                    <th class="text-center">GPA</th>
                                    <th class="text-center">Xếp loại</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($topStudents)): ?>
                                    <tr><td colspan="5" class="text-center text-muted py-3">Chưa có dữ liệu bảng điểm.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($topStudents as $ts): ?>
                                        <?php $rank = GradeModel::classify($ts['gpa']); ?>
                                        <tr>
                                            <td>
                                                <a href="index.php?action=student-detail&id=<?= urlencode($ts['student_id']) ?>" class="fw-bold text-decoration-none">
                                                    <?= htmlspecialchars($ts['fullname'], ENT_QUOTES, 'UTF-8') ?>
                                                </a>
                                                <small class="text-muted d-block"><?= htmlspecialchars($ts['student_id'], ENT_QUOTES, 'UTF-8') ?></small>
                                            </td>
                                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($ts['class_code'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                            <td class="text-center"><?= (int)$ts['subject_count'] ?></td>
                                            <td class="text-center fw-bold"><?= number_format((float)$ts['gpa'], 2) ?></td>
                                            <td class="text-center"><span class="badge <?= $rank['badge'] ?>"><?= $rank['label'] ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
