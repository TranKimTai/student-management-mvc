<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php
$baseParams = array_filter([
    'action'       => 'grades',
    'class_code'   => $filters['class_code'],
    'subject_code' => $filters['subject_code'],
    'keyword'      => $filters['keyword'],
], fn($v) => $v !== '' && $v !== null);

$exportParams = $baseParams;
$exportParams['action'] = 'grade-export';
?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0">QUẢN LÝ BẢNG ĐIỂM SINH VIÊN</h4>
        <div class="d-flex gap-2">
            <a href="index.php?<?= htmlspecialchars(http_build_query($exportParams), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-outline-success text-nowrap">Xuất Excel (CSV)</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="index.php?action=grade-create" class="btn btn-success text-nowrap">+ Nhập điểm mới</a>
            <?php endif; ?>
        </div>
    </div>

    <form method="GET" action="index.php" class="card card-body shadow-sm mb-3 p-3">
        <input type="hidden" name="action" value="grades">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Tìm MSSV, Họ tên, Tên môn..." value="<?= htmlspecialchars($filters['keyword'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-3">
                <select name="class_code" class="form-select form-select-sm">
                    <option value="">-- Tất cả Lớp --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= htmlspecialchars($c['class_code'], ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['class_code'] === $c['class_code']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['class_code'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($c['class_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="subject_code" class="form-select form-select-sm">
                    <option value="">-- Tất cả Môn học --</option>
                    <?php foreach ($subjects as $sb): ?>
                        <option value="<?= htmlspecialchars($sb['subject_code'], ENT_QUOTES, 'UTF-8') ?>" <?= ($filters['subject_code'] === $sb['subject_code']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sb['subject_code'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($sb['subject_name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm w-100">Lọc</button>
                <?php if ($filters['keyword'] !== '' || $filters['class_code'] !== '' || $filters['subject_code'] !== ''): ?>
                    <a href="index.php?action=grades" class="btn btn-outline-secondary btn-sm">Reset</a>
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
                    <th>Lớp</th>
                    <th>Môn học</th>
                    <th class="text-center text-nowrap">QT (40%)</th>
                    <th class="text-center text-nowrap">CK (60%)</th>
                    <th class="text-center text-nowrap">Tổng kết</th>
                    <th class="text-center text-nowrap">Xếp loại</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center action-col">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($grades)): ?>
                    <tr><td colspan="<?= ($_SESSION['user']['role'] === 'admin') ? 9 : 8 ?>" class="text-center text-muted py-4">Chưa có bản ghi điểm nào phù hợp.</td></tr>
                <?php else: ?>
                    <?php foreach ($grades as $g): ?>
                        <?php $rk = GradeModel::classify($g['total_score']); ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= htmlspecialchars($g['student_id'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td class="text-nowrap">
                                <a href="index.php?action=student-detail&id=<?= urlencode($g['student_id']) ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($g['fullname'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($g['class_code'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <strong><?= htmlspecialchars($g['subject_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <small class="text-muted">(<?= htmlspecialchars($g['subject_code'], ENT_QUOTES, 'UTF-8') ?> - <?= (int)$g['credits'] ?> TC)</small>
                            </td>
                            <td class="text-center"><?= number_format((float)$g['process_score'], 2) ?></td>
                            <td class="text-center"><?= number_format((float)$g['final_score'], 2) ?></td>
                            <td class="text-center fw-bold"><?= number_format((float)$g['total_score'], 2) ?></td>
                            <td class="text-center text-nowrap"><span class="badge <?= $rk['badge'] ?>"><?= $rk['label'] ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center action-col">
                                    <div class="action-buttons">
                                        <a href="index.php?action=grade-edit&id=<?= (int)$g['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="index.php?action=grade-delete&id=<?= (int)$g['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa bản ghi điểm này?')">Xóa</a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <div class="small text-muted">
            Hiển thị <strong><?= count($grades) ?></strong> / <strong><?= $totalGrades ?></strong> bản ghi điểm (Trang <?= $page ?>/<?= $totalPages ?>)
        </div>
        <?php if ($totalPages > 1): ?>
            <nav aria-label="Phân trang bảng điểm">
                <ul class="pagination pagination-sm mb-0">
                    <?php $prevParams = $baseParams; $prevParams['page'] = max(1, $page - 1); ?>
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($prevParams), ENT_QUOTES, 'UTF-8') ?>">&laquo; Trước</a>
                    </li>
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php $pParams = $baseParams; $pParams['page'] = $p; ?>
                        <li class="page-item <?= ($p === $page) ? 'active' : '' ?>">
                            <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($pParams), ENT_QUOTES, 'UTF-8') ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php $nextParams = $baseParams; $nextParams['page'] = min($totalPages, $page + 1); ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="index.php?<?= htmlspecialchars(http_build_query($nextParams), ENT_QUOTES, 'UTF-8') ?>">Sau &raquo;</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
