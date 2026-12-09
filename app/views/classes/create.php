<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">THÊM MỚI LỚP HỌC</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=class-create">
                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" placeholder="Ví dụ: DA23TTA" maxlength="15" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" placeholder="Ví dụ: Đại học Công nghệ thông tin A 2023" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chuyên ngành</label>
                    <select name="major_code" class="form-select" required>
                        <option value="">-- Chọn Chuyên ngành --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['major_code'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($m['major_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($m['major_code'], ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Lưu lớp học</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
