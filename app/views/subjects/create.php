<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">THÊM MỚI MÔN HỌC</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=subject-create">
                <div class="mb-3">
                    <label class="form-label">Mã môn học (tối đa 10 ký tự)</label>
                    <input type="text" name="subject_code" class="form-control" placeholder="Ví dụ: WEB02" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tên môn học</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="Ví dụ: Phát triển ứng dụng Web nâng cao" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số tín chỉ (1 - 10)</label>
                    <input type="number" name="credits" class="form-control" min="1" max="10" value="3" required>
                </div>
                <button type="submit" class="btn btn-success">Lưu môn học</button>
                <a href="index.php?action=subjects" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
