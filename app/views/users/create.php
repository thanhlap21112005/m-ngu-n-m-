<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-success text-white"><h4 class="mb-0">THÊM NGƯỜI DÙNG</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=user-create">
                <div class="mb-3"><label class="form-label" for="username">Tên đăng nhập</label><input id="username" name="username" class="form-control" value="<?= htmlspecialchars($old['username']) ?>" minlength="3" maxlength="50" pattern="[A-Za-z0-9_.]+" required autofocus><div class="form-text">3–50 ký tự: chữ không dấu, số, dấu gạch dưới hoặc dấu chấm.</div></div>
                <div class="mb-3"><label class="form-label" for="role">Vai trò</label><select id="role" name="role" class="form-select"><option value="user" <?= $old['role'] === 'user' ? 'selected' : '' ?>>Người dùng</option><option value="admin" <?= $old['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option></select></div>
                <div class="mb-3"><label class="form-label" for="password">Mật khẩu</label><input id="password" type="password" name="password" class="form-control" minlength="6" required></div>
                <div class="mb-3"><label class="form-label" for="password_confirm">Nhập lại mật khẩu</label><input id="password_confirm" type="password" name="password_confirm" class="form-control" minlength="6" required></div>
                <button type="submit" class="btn btn-success">Tạo người dùng</button><a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
