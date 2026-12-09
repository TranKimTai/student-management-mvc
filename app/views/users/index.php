<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ TÀI KHOẢN NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success text-nowrap">+ Thêm tài khoản</a>
    </div>
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover border align-middle mb-0 bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th class="text-center">Vai trò</th>
                    <th class="text-center action-col">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">Chưa có tài khoản nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <?php $isCurrentUser = ($u['username'] === $_SESSION['user']['username']); ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($isCurrentUser): ?>
                                    <span class="badge bg-primary ms-1">Đang đăng nhập</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= ($u['role'] === 'admin') ? 'bg-danger' : 'bg-secondary' ?>"><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td class="text-center action-col">
                                <div class="action-buttons">
                                    <a href="index.php?action=user-edit&id=<?= urlencode($u['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <?php if (!$isCurrentUser): ?>
                                        <a href="index.php?action=user-delete&id=<?= urlencode($u['username']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary btn-sm" disabled title="Không thể xóa tài khoản đang đăng nhập">Xóa</button>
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
