<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success text-nowrap">+ Thêm lớp học</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover border align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th class="text-nowrap">Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Chuyên ngành</th>
                    <th class="text-center text-nowrap">Sĩ số</th>
                    <th class="text-center action-col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Chưa có lớp học nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= htmlspecialchars($c['class_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($c['class_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="badge bg-info text-dark"><?= htmlspecialchars($c['major_name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <small class="text-muted">(<?= htmlspecialchars($c['major_code'], ENT_QUOTES, 'UTF-8') ?>)</small>
                            </td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int)$c['student_count'] ?></span></td>
                            <td class="text-center action-col">
                                <div class="action-buttons">
                                    <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-info btn-sm">Xem SV</a>
                                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                        <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa lớp học này?')">Xóa</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
