<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-warning"><h4 class="mb-0">CẬP NHẬT NGÀNH ĐÀO TẠO</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=major-edit&amp;id=<?= urlencode($major['major_code']) ?>">
                <div class="mb-3"><label class="form-label">Mã ngành</label><input class="form-control" value="<?= htmlspecialchars($major['major_code']) ?>" disabled><div class="form-text">Mã ngành không thể thay đổi.</div></div>
                <div class="mb-3"><label class="form-label" for="major_name">Tên ngành đào tạo</label><input id="major_name" name="major_name" class="form-control" value="<?= htmlspecialchars($major['major_name']) ?>" maxlength="100" required autofocus></div>
                <button type="submit" class="btn btn-warning">Cập nhật</button><a href="index.php?action=majors" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
