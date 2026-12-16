<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">THÊM LỚP HỌC</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <?php if (empty($majors)): ?><div class="alert alert-warning">Hãy thêm ngành đào tạo trước khi tạo lớp học.</div><?php endif; ?>
            <form method="POST" action="index.php?action=class-create">
                <div class="mb-3"><label class="form-label" for="class_code">Mã lớp</label><input id="class_code" name="class_code" class="form-control" value="<?= htmlspecialchars($old['class_code']) ?>" maxlength="15" pattern="[A-Za-z0-9]+" required autofocus></div>
                <div class="mb-3"><label class="form-label" for="class_name">Tên lớp</label><input id="class_name" name="class_name" class="form-control" value="<?= htmlspecialchars($old['class_name']) ?>" maxlength="100" required></div>
                <div class="mb-3"><label class="form-label" for="major_code">Ngành đào tạo</label><select id="major_code" name="major_code" class="form-select" required <?= empty($majors) ? 'disabled' : '' ?>><option value="">-- Chọn ngành --</option><?php foreach ($majors as $major): ?><option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $old['major_code'] === $major['major_code'] ? 'selected' : '' ?>><?= htmlspecialchars($major['major_name']) ?> (<?= htmlspecialchars($major['major_code']) ?>)</option><?php endforeach; ?></select></div>
                <button type="submit" class="btn btn-success" <?= empty($majors) ? 'disabled' : '' ?>>Lưu lớp học</button>
                <a href="index.php?action=classes" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
