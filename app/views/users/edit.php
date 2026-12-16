<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 col-lg-6 mx-auto">
    <div class="card shadow">
        <div class="card-header bg-warning"><h4 class="mb-0">CẬP NHẬT NGƯỜI DÙNG</h4></div>
        <div class="card-body">
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <form method="POST" action="index.php?action=user-edit&amp;id=<?= urlencode($user['username']) ?>">
                <div class="mb-3"><label class="form-label">Tên đăng nhập</label><input class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled><div class="form-text">Tên đăng nhập không thể thay đổi.</div></div>
                <div class="mb-3"><label class="form-label" for="role">Vai trò</label><select id="role" name="role" class="form-select" <?= $isSelf ? 'disabled' : '' ?>><option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>Người dùng</option><option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Quản trị viên</option></select><?php if ($isSelf): ?><input type="hidden" name="role" value="admin"><div class="form-text">Không thể tự hạ quyền tài khoản đang đăng nhập.</div><?php endif; ?></div>
                <div class="mb-3"><label class="form-label" for="password">Mật khẩu mới</label><input id="password" type="password" name="password" class="form-control" minlength="6"><div class="form-text">Để trống nếu không đổi mật khẩu.</div></div>
                <div class="mb-3"><label class="form-label" for="password_confirm">Nhập lại mật khẩu mới</label><input id="password_confirm" type="password" name="password_confirm" class="form-control" minlength="6"></div>
                <button type="submit" class="btn btn-warning">Cập nhật</button><a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
