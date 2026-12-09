<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH CHUYÊN NGÀNH</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success text-nowrap">+ Thêm chuyên ngành</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover border align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th class="text-nowrap">Mã ngành</th>
                    <th>Tên chuyên ngành</th>
                    <th class="text-center text-nowrap">Số lớp</th>
                    <th class="text-center text-nowrap">Số sinh viên</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center action-col">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr><td colspan="<?= ($_SESSION['user']['role'] === 'admin') ? 5 : 4 ?>" class="text-center text-muted py-3">Chưa có chuyên ngành nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($majors as $m): ?>
                        <tr>
                            <td class="text-nowrap"><strong><?= htmlspecialchars($m['major_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($m['major_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center"><span class="badge bg-secondary"><?= (int)$m['class_count'] ?></span></td>
                            <td class="text-center"><span class="badge bg-primary"><?= (int)$m['student_count'] ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center action-col">
                                    <div class="action-buttons">
                                        <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                        <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa chuyên ngành này?')">Xóa</a>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
