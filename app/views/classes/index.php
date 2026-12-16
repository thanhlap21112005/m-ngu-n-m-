<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-1">QUẢN LÝ LỚP HỌC</h4>
            <span class="text-muted">Theo dõi lớp, ngành đào tạo và số sinh viên.</span>
        </div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp</a>
        <?php endif; ?>
    </div>

    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="classes">
        <div class="col-sm-6 col-md-4">
            <select name="major_code" class="form-select" onchange="this.form.submit()">
                <option value="">Tất cả ngành đào tạo</option>
                <?php foreach ($majors as $major): ?>
                    <option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $selected_major === $major['major_code'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($major['major_name']) ?> (<?= htmlspecialchars($major['major_code']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($selected_major): ?>
            <div class="col-auto"><a href="index.php?action=classes" class="btn btn-outline-secondary">Bỏ lọc</a></div>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center">Số sinh viên</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?><th class="text-center">Thao tác</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr><td colspan="<?= $_SESSION['user']['role'] === 'admin' ? 5 : 4 ?>" class="text-center text-muted">Chưa có lớp học phù hợp.</td></tr>
                <?php else: ?>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($class['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($class['major_name']) ?></span></td>
                            <td class="text-center"><a href="index.php?action=students&amp;class_code=<?= urlencode($class['class_code']) ?>" class="text-decoration-none"><?= (int) $class['student_count'] ?></a></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=class-edit&amp;id=<?= urlencode($class['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <form method="POST" action="index.php?action=class-delete&amp;id=<?= urlencode($class['class_code']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lớp <?= htmlspecialchars($class['class_code'], ENT_QUOTES) ?>?');">
                                        <button type="submit" class="btn btn-danger btn-sm" <?= (int) $class['student_count'] > 0 ? 'disabled title="Còn sinh viên trong lớp"' : '' ?>>Xóa</button>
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
