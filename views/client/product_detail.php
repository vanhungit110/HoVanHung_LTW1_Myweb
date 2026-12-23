<a href="index.php?page=products" class="btn btn-outline-secondary btn-sm mb-3">&larr; Quay lại danh sách</a>

<div class="row bg-white border rounded p-4">
    <div class="col-md-5 text-center">
        <?php if (!empty($product->image)): ?>
            <img src="<?= htmlspecialchars($product->image) ?>" class="img-fluid rounded border" style="max-height:350px;object-fit:cover;">
        <?php else: ?>
            <div class="bg-secondary-subtle text-muted py-5 rounded">Chưa có hình ảnh</div>
        <?php endif; ?>
    </div>
    <div class="col-md-7">
        <h3><?= htmlspecialchars($product->name) ?></h3>
        <p class="text-muted mb-2">Mã SKU: <?= htmlspecialchars($product->sku ?? "N/A") ?> | Tồn kho: <?= $product->quantity ?></p>
        <h4 class="text-danger mb-3">
            <?= number_format($product->salePrice !== null ? $product->salePrice : $product->price, 0, ",", ".") ?> đ
            <?php if ($product->salePrice !== null): ?>
                <small class="text-muted text-decoration-line-through fs-6 ms-2"><?= number_format($product->price, 0, ",", ".") ?> đ</small>
            <?php endif; ?>
        </h4>
        <p><?= nl2br(htmlspecialchars($product->description ?? "Đang cập nhật mô tả.")) ?></p>

        <form method="POST" action="index.php?page=cart&action=add" class="d-flex align-items-center gap-2 mt-4">
            <input type="hidden" name="id" value="<?= $product->id ?>">
            <input type="number" name="qty" value="1" min="1" max="<?= max(1, $product->quantity) ?>" class="form-control" style="width:90px;">
            <button type="submit" class="btn btn-warning">Thêm vào giỏ hàng</button>
        </form>
    </div>
</div>
