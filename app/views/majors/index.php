<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div><h4 class="mb-1">QUẢN LÝ NGÀNH ĐÀO TẠO</h4><span class="text-muted">Quản lý danh mục ngành, lớp và sinh viên trực thuộc.</span></div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?><a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành</a><?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark"><tr><th>Mã ngành</th><th>Tên ngành đào tạo</th><th class="text-center">Số lớp</th><th class="text-center">Số sinh viên</th><?php if ($_SESSION['user']['role'] === 'admin'): ?><th class="text-center">Thao tác</th><?php endif; ?></tr></thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr><td colspan="<?= $_SESSION['user']['role'] === 'admin' ? 5 : 4 ?>" class="text-center text-muted">Chưa có ngành đào tạo.</td></tr>
                <?php else: ?>
                    <?php foreach ($majors as $major): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($major['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($major['major_name']) ?></td>
                            <td class="text-center"><a class="text-decoration-none" href="index.php?action=classes&amp;major_code=<?= urlencode($major['major_code']) ?>"><?= (int) $major['class_count'] ?></a></td>
                            <td class="text-center"><?= (int) $major['student_count'] ?></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=major-edit&amp;id=<?= urlencode($major['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <form method="POST" action="index.php?action=major-delete&amp;id=<?= urlencode($major['major_code']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa ngành <?= htmlspecialchars($major['major_code'], ENT_QUOTES) ?>?');">
                                        <button type="submit" class="btn btn-danger btn-sm" <?= (int) $major['class_count'] > 0 ? 'disabled title="Còn lớp học thuộc ngành"' : '' ?>>Xóa</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
