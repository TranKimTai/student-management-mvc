<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT THÔNG TIN SINH VIÊN</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="POST" action="index.php?action=student-edit&id=<?= urlencode($student->student_id) ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Mã số sinh viên (Chỉ xem)</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($student->student_id, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($student->fullname, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student->email, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student->phone, ENT_QUOTES, 'UTF-8') ?>" maxlength="15" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Chuyển sang Lớp học</label>
                    <select name="class_code" class="form-select" required>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= htmlspecialchars($c['class_code'], ENT_QUOTES, 'UTF-8') ?>" <?= ($student->class_code == $c['class_code']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['class_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($c['major_name'], ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ảnh đại diện (Chọn ảnh mới để thay thế)</label>
                    <?php if (!empty($student->avatar)): ?>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img src="<?= htmlspecialchars($student->avatar, ENT_QUOTES, 'UTF-8') ?>" alt="Avatar hiện tại" class="avatar-sm" style="width:60px;height:60px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remove_avatar" value="1" id="removeAvatar">
                                <label class="form-check-label text-danger" for="removeAvatar">Xóa ảnh đại diện hiện tại</label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="avatar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=students&class_code=<?= urlencode($student->class_code) ?>" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
