<h3 class="mb-3">Danh sách sản phẩm</h3>

<form method="GET" action="index.php" class="row g-2 mb-4 bg-white p-3 border rounded">
    <input type="hidden" name="page" value="products">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm tên hoặc SKU..." value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="0">-- Tất cả danh mục --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c->id ?>" <?= $categoryId === $c->id ? "selected" : "" ?>><?= htmlspecialchars($c->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="brand_id" class="form-select">
            <option value="0">-- Tất cả thương hiệu --</option>
            <?php foreach ($brands as $b): ?>
                <option value="<?= $b->id ?>" <?= $brandId === $b->id ? "selected" : "" ?>><?= htmlspecialchars($b->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Lọc</button>
    </div>
</form>

<p class="text-muted">Hiển thị <strong><?= count($products) ?></strong> sản phẩm</p>

<div class="row g-3">
    <?php foreach ($products as $p): ?>
        <?php $displayPrice = $p->salePrice !== null ? $p->salePrice : $p->price; ?>
        <div class="col-md-3">
            <div class="card h-100">
                <?php if (!empty($p->image)): ?>
                    <img src="<?= htmlspecialchars($p->image) ?>" class="card-img-top" style="height:170px;object-fit:cover;">
                <?php else: ?>
                    <div class="bg-secondary-subtle text-center py-5 text-muted">Không có ảnh</div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title"><?= htmlspecialchars($p->name) ?></h6>
                    <p class="mb-2">
                        <span class="text-danger fw-bold"><?= number_format($displayPrice, 0, ",", ".") ?> đ</span>
                        <?php if ($p->salePrice !== null): ?>
                            <small class="text-muted text-decoration-line-through ms-1"><?= number_format($p->price, 0, ",", ".") ?> đ</small>
                        <?php endif; ?>
                    </p>
                    <div class="mt-auto d-flex gap-1">
                        <a href="index.php?page=detail&id=<?= $p->id ?>" class="btn btn-outline-primary btn-sm flex-grow-1">Chi tiết</a>
                        <form method="POST" action="index.php?page=cart&action=add">
                            <input type="hidden" name="id" value="<?= $p->id ?>">
                            <button type="submit" class="btn btn-warning btn-sm">+ Giỏ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
