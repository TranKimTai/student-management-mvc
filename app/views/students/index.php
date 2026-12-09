<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>
<?php
$baseParams = array_filter([
    'action'     => 'students',
    'class_code' => $filters['class_code'],
    'major_code' => $filters['major_code'],
    'keyword'    => $filters['keyword'],
    'per_page'   => $perPage,
], fn($v) => $v !== '' && $v !== null);

$exportParams = $baseParams;
$exportParams['action'] = 'student-export';
unset($exportParams['per_page']);
?>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0">
            DANH SÁCH SINH VIÊN
            <?php if (!empty($filters['class_code'])): ?>
                - LỚP <?= htmlspecialchars($filters['class_code'], ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </h4>
        <div class="d-flex gap-2">
            <a href="index.php?<?= htmlspecialchars(http_build_query($exportParams), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-success text-nowrap">
                Xuất Excel (CSV)
            </a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?action=student-create" class="btn btn-success text-nowrap">+ Thêm sinh viên</a>
            <?php endif; ?>
        </div>
    </div>

    <form method="GET" action="index.php" class="card card-body shadow-sm mb-3 p-3">
        <input type="hidden" name="action" value="students">
        <?php if (!empty($filters['class_code'])): ?>
            <input type="hidden" name="class_code" value="<?= htmlspecialchars($filters['class_code'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Tìm MSSV, Họ tên, Email, SĐT..." value="<?= htmlspecialchars($filters['keyword'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-3">
                <select name="major_code" class="form-select form-select-sm">
                    <option value="">-- Tất cả Chuyên ngành --</option>
                    <?php foreach ($majors as $m): ?>
                        <option value="<?= htmlspecialchars($m['major_code'], ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['major_code'] === $m['major_code']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['major_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="per_page" class="form-select form-select-sm">
                    <?php foreach ([5, 10, 20, 50] as $pp): ?>
                        <option value="<?= $pp ?>" <?= ($perPage === $pp) ? 'selected' : '' ?>><?= $pp ?> / trang</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">Lọc</button>
                <?php if ($filters['keyword'] !== '' || $filters['major_code'] !== '' || $filters['class_code'] !== ''): ?>
                    <a href="index.php?action=students" class="btn btn-outline-secondary btn-sm" title="Xóa bộ lọc">Reset</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover border align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th class="text-nowrap">MSSV</th>
                    <th class="text-nowrap">Họ và Tên</th>
                    <th>Email</th>
                    <th>Lớp</th>
                    <th>Ngành</th>
                    <th class="text-center text-nowrap">ĐTB</th>
                    <th class="text-center action-col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Không có sinh viên nào phù hợp.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $st): ?>
                        <?php
                        $parts = preg_split('/\s+/', trim($st->fullname));
                        $initial = mb_strtoupper(mb_substr(end($parts), 0, 1, 'UTF-8'), 'UTF-8');
                        ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= htmlspecialchars($st->student_id, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td class="text-nowrap">
                                <div class="d-flex align-items-center gap-2">
                                    <?php if (!empty($st->avatar)): ?>
                                        <img src="<?= htmlspecialchars($st->avatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" class="avatar-sm">
                                    <?php else: ?>
                                        <span class="avatar-placeholder avatar-placeholder-sm"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                    <span><?= htmlspecialchars($st->fullname, ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($st->email, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($st->class_name, ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($st->major_name, ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center text-nowrap">
                                <?php if ($st->avg_score !== null): ?>
                                    <?php $rk = GradeModel::classify($st->avg_score); ?>
                                    <span class="badge <?= $rk['badge'] ?>"><?= number_format((float)$st->avg_score, 2) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">--</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center action-col">
                                <div class="action-buttons">
                                    <a href="index.php?action=student-detail&id=<?= urlencode($st->student_id) ?>" class="btn btn-info btn-sm">Xem</a>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=student-edit&id=<?= urlencode($st->student_id) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="index.php?action=student-delete&id=<?= urlencode($st->student_id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')">Xóa</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <div class="small text-muted">
            Hiển thị <strong><?= count($students) ?></strong> / <strong><?= $totalStudents ?></strong> sinh viên (Trang <?= $page ?>/<?= $totalPages ?>)
        </div>
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Phân trang sinh viên">
                <ul class="pagination pagination-sm mb-0">
                    <?php
                    $prevParams = $baseParams;
                    $prevParams['page'] = max(1, $page - 1);
                    ?>
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($prevParams), ENT_QUOTES, 'UTF-8') ?>">&laquo; Trước</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php $pParams = $baseParams; $pParams['page'] = $p; ?>
                        <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($pParams), ENT_QUOTES, 'UTF-8') ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php
                    $nextParams = $baseParams;
                    $nextParams['page'] = min($totalPages, $page + 1);
                    ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($nextParams), ENT_QUOTES, 'UTF-8') ?>">Sau &raquo;</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
