<h2>Thêm danh mục</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=store">
    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($slug ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description ?? "") ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= ($status ?? 1) == 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= ($status ?? 1) == 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
</form>
