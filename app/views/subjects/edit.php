<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4 class="mb-0">CẬP NHẬT MÔN HỌC</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=subject-edit&id=<?= urlencode($subject['subject_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã môn học (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($subject['subject_code'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên môn học</label>
                    <input type="text" name="subject_name" class="form-control" value="<?= htmlspecialchars($subject['subject_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số tín chỉ (1 - 10)</label>
                    <input type="number" name="credits" class="form-control" min="1" max="10" value="<?= (int)$subject['credits'] ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=subjects" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
