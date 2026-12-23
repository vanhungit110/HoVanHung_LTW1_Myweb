<h2>Thêm sản phẩm</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=store" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tên sản phẩm *</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($name ?? "") ?>">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($sku ?? "") ?>">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($slug ?? "") ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c->id ?>" <?= ($categoryId ?? 0) == $c->id ? "selected" : "" ?>><?= htmlspecialchars($c->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="0">-- Không chọn --</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b->id ?>" <?= ($brandId ?? 0) == $b->id ? "selected" : "" ?>><?= htmlspecialchars($b->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán *</label>
            <input type="number" name="price" class="form-control" min="0" step="1000" required value="<?= htmlspecialchars((string)($price ?? 0)) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars((string)($salePriceRaw ?? "")) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" min="0" value="<?= htmlspecialchars((string)($quantity ?? 0)) ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Hình ảnh (jpg, png, webp, gif - tối đa 2MB)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($description ?? "") ?></textarea>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= ($status ?? 1) == 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= ($status ?? 1) == 0 ? "selected" : "" ?>>Ẩn</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= !empty($isFeatured) ? "checked" : "" ?>>
                <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
    <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
</form>
