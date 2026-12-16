<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h4 class="mb-1">QUẢN LÝ NGƯỜI DÙNG</h4><span class="text-muted">Tạo tài khoản, phân quyền và đặt lại mật khẩu.</span></div>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark"><tr><th>Tên đăng nhập</th><th>Vai trò</th><th class="text-center">Thao tác</th></tr></thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="3" class="text-center text-muted">Chưa có người dùng.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($user['username']) ?></strong><?= $user['username'] === $currentUser ? ' <span class="badge bg-secondary">Bạn</span>' : '' ?></td>
                            <td><span class="badge <?= $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Người dùng' ?></span></td>
                            <td class="text-center text-nowrap">
                                <a href="index.php?action=user-edit&amp;id=<?= urlencode($user['username']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($user['username'] !== $currentUser): ?>
                                    <form method="POST" action="index.php?action=user-delete&amp;id=<?= urlencode($user['username']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản <?= htmlspecialchars($user['username'], ENT_QUOTES) ?>?');">
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
