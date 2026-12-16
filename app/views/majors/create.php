<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">THÊM NGÀNH ĐÀO TẠO</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3"><label class="form-label" for="major_code">Mã ngành</label><input id="major_code" name="major_code" class="form-control" value="<?= htmlspecialchars($old['major_code']) ?>" maxlength="5" pattern="[A-Za-z0-9]+" required autofocus><div class="form-text">Tối đa 5 ký tự, chỉ gồm chữ không dấu và số.</div></div>
                <div class="mb-3"><label class="form-label" for="major_name">Tên ngành đào tạo</label><input id="major_name" name="major_name" class="form-control" value="<?= htmlspecialchars($old['major_name']) ?>" maxlength="100" required></div>
                <button type="submit" class="btn btn-success">Lưu ngành</button><a href="index.php?action=majors" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
