<div class="col-md-3 mb-4">
    <div class="list-group mb-4 shadow-sm">
        <a href="index.php?action=students" class="list-group-item list-group-item-action fw-bold <?= empty($_GET['class_code']) ? 'active' : '' ?>">
            Tất cả Sinh viên
        </a>
    </div>
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">
            Lọc theo Lớp
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($classes as $c): ?>
                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($_GET['class_code']) && $_GET['class_code'] == $c['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                    <span class="me-2 small"><?= htmlspecialchars($c['class_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($c['class_code'], ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
