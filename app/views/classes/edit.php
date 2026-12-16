<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-warning"><h4 class="mb-0">CẬP NHẬT LỚP HỌC</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=class-edit&amp;id=<?= urlencode($class['class_code']) ?>">
                <div class="mb-3"><label class="form-label">Mã lớp</label><input class="form-control" value="<?= htmlspecialchars($class['class_code']) ?>" disabled><div class="form-text">Mã lớp không thể thay đổi.</div></div>
                <div class="mb-3"><label class="form-label" for="class_name">Tên lớp</label><input id="class_name" name="class_name" class="form-control" value="<?= htmlspecialchars($class['class_name']) ?>" maxlength="100" required autofocus></div>
                <div class="mb-3"><label class="form-label" for="major_code">Ngành đào tạo</label><select id="major_code" name="major_code" class="form-select" required><?php foreach ($majors as $major): ?><option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $class['major_code'] === $major['major_code'] ? 'selected' : '' ?>><?= htmlspecialchars($major['major_name']) ?> (<?= htmlspecialchars($major['major_code']) ?>)</option><?php endforeach; ?></select></div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
