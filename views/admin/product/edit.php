<h2>Cập nhật sản phẩm</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=update" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $product->id ?>">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tên sản phẩm *</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($product->name) ?>">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">SKU</label>
            <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($product->sku ?? "") ?>">
        </div>
        <div class="col-md-3 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($product->slug ?? "") ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c->id ?>" <?= $product->categoryId == $c->id ? "selected" : "" ?>><?= htmlspecialchars($c->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="0">-- Không chọn --</option>
                <?php foreach ($brands as $b): ?>
                    <option value="<?= $b->id ?>" <?= $product->brandId == $b->id ? "selected" : "" ?>><?= htmlspecialchars($b->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán *</label>
            <input type="number" name="price" class="form-control" min="0" step="1000" required value="<?= htmlspecialchars((string)$product->price) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars((string)($product->salePrice ?? "")) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng</label>
            <input type="number" name="quantity" class="form-control" min="0" value="<?= htmlspecialchars((string)$product->quantity) ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Hình ảnh mới (bỏ trống nếu giữ ảnh cũ)</label>
        <?php if (!empty($product->image)): ?>
            <div class="mb-2">
                <img src="<?= BASE_URL . '/' . htmlspecialchars($product->image) ?>" style="width:90px;height:90px;object-fit:cover;" class="rounded border">
            </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product->description ?? "") ?></textarea>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= $product->status == 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= $product->status == 0 ? "selected" : "" ?>>Ẩn</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= $product->isFeatured == 1 ? "checked" : "" ?>>
                <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
</form>
