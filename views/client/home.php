<div class="p-4 mb-4 bg-white border rounded">
    <h2 class="fw-bold">MyShop - Phụ kiện & Thiết bị máy tính</h2>
    <p class="text-muted mb-3">Chuyên cung cấp chuột, bàn phím, màn hình, tai nghe và phụ kiện chính hãng giá tốt.</p>
    <a href="index.php?page=products" class="btn btn-primary">Xem tất cả sản phẩm</a>
</div>

<h5 class="mb-3">Danh mục nổi bật</h5>
<div class="row g-2 mb-4">
    <?php foreach ($categories as $c): ?>
        <div class="col-6 col-md-2">
            <a href="index.php?page=products&category_id=<?= $c->id ?>" class="btn btn-outline-secondary w-100 text-truncate"><?= htmlspecialchars($c->name) ?></a>
        </div>
    <?php endforeach; ?>
</div>

<h5 class="mb-3">Thương hiệu</h5>
<div class="d-flex flex-wrap gap-2 mb-4">
    <?php foreach ($brands as $b): ?>
        <a href="index.php?page=products&brand_id=<?= $b->id ?>" class="badge bg-light text-dark border text-decoration-none p-2 fs-6"><?= htmlspecialchars($b->name) ?></a>
    <?php endforeach; ?>
</div>

<h5 class="mb-3">Sản phẩm nổi bật</h5>
<div class="row g-3">
    <?php foreach ($featured as $p): ?>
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
                    <p class="text-danger fw-bold mb-2"><?= number_format($displayPrice, 0, ",", ".") ?> đ</p>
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
