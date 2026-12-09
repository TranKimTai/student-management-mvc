<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">NHẬP ĐIỂM SINH VIÊN</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=grade-create">
                <div class="mb-3">
                    <label class="form-label">Sinh viên</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Chọn Sinh viên --</option>
                        <?php foreach ($students as $st): ?>
                            <option value="<?= htmlspecialchars($st->student_id, ENT_QUOTES, 'UTF-8') ?>" <?= ($selectedStudent === $st->student_id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st->student_id, ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($st->fullname, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($st->class_code, ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Môn học</label>
                    <select name="subject_code" class="form-select" required>
                        <option value="">-- Chọn Môn học --</option>
                        <?php foreach ($subjects as $sb): ?>
                            <option value="<?= htmlspecialchars($sb['subject_code'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($sb['subject_code'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($sb['subject_name'], ENT_QUOTES, 'UTF-8') ?> (<?= (int)$sb['credits'] ?> TC)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm quá trình (40%) [0 - 10]</label>
                        <input type="number" step="0.1" min="0" max="10" name="process_score" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Điểm cuối kỳ (60%) [0 - 10]</label>
                        <input type="number" step="0.1" min="0" max="10" name="final_score" class="form-control" required>
                    </div>
                </div>
                <div class="form-text mb-3">Điểm tổng kết được tính tự động: <strong>QT &times; 40% + CK &times; 60%</strong>.</div>
                <button type="submit" class="btn btn-success">Lưu điểm</button>
                <a href="index.php?action=grades" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
