<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4 class="mb-0">CẬP NHẬT TÀI KHOẢN</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&id=<?= urlencode($userItem['username']) ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($userItem['username'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới (Để trống nếu giữ nguyên)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Nhập mật khẩu mới nếu muốn đổi...">
                </div>
                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= ($userItem['role'] === 'user') ? 'selected' : '' ?>>user (Người dùng thường - chỉ xem)</option>
                        <option value="admin" <?= ($userItem['role'] === 'admin') ? 'selected' : '' ?>>admin (Quản trị viên - toàn quyền)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
