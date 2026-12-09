<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4 class="mb-0">CẬP NHẬT ĐIỂM SINH VIÊN</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=grade-edit&id=<?= (int)$grade['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Sinh viên</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($grade['student_id'] . ' - ' . $grade['fullname'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Môn học</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($grade['subject_code'] . ' - ' . $grade['subject_name'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm quá trình (40%) [0 - 10]</label>
                        <input type="number" step="0.1" min="0" max="10" name="process_score" class="form-control" value="<?= htmlspecialchars($grade['process_score'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm cuối kỳ (60%) [0 - 10]</label>
                        <input type="number" step="0.1" min="0" max="10" name="final_score" class="form-control" value="<?= htmlspecialchars($grade['final_score'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật điểm</button>
                <a href="index.php?action=grades" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
