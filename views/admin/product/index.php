<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý sản phẩm</h2>
    <a href="index.php?page=product&action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php $mess = $_GET["mess"] ?? ""; ?>
<?php if ($mess === "created"): ?>
    <div class="alert alert-success">Thêm sản phẩm thành công.</div>
<?php elseif ($mess === "updated"): ?>
    <div class="alert alert-success">Cập nhật sản phẩm thành công.</div>
<?php elseif ($mess === "deleted"): ?>
    <div class="alert alert-success">Xóa sản phẩm thành công.</div>
<?php elseif ($mess === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa sản phẩm.</div>
<?php endif; ?>

<form method="GET" action="index.php" class="row g-2 mb-3 bg-light p-3 border rounded">
    <input type="hidden" name="page" value="product">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm theo tên hoặc SKU..." value="<?= htmlspecialchars($keyword) ?>">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="0">-- Tất cả danh mục --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c->id ?>" <?= $categoryId === $c->id ? "selected" : "" ?>><?= htmlspecialchars($c->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="brand_id" class="form-select">
            <option value="0">-- Thương hiệu --</option>
            <?php foreach ($brands as $b): ?>
                <option value="<?= $b->id ?>" <?= $brandId === $b->id ? "selected" : "" ?>><?= htmlspecialchars($b->name) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">-- Trạng thái --</option>
            <option value="1" <?= $status === "1" ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $status === "0" ? "selected" : "" ?>>Ẩn</option>
        </select>
    </div>
    <div class="col-md-1">
        <button type="submit" class="btn btn-primary w-100">Lọc</button>
    </div>
</form>

<p class="text-muted">Tìm thấy <strong><?= count($products) ?></strong> sản phẩm</p>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Ảnh</th>
            <th>SKU</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Thương hiệu</th>
            <th>Giá</th>
            <th>SL</th>
            <th>Trạng thái</th>
            <th width="130">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p->id ?></td>
                <td class="text-center">
                    <?php if (!empty($p->image)): ?>
                        <img src="<?= BASE_URL . '/' . htmlspecialchars($p->image) ?>" alt="" style="width:55px;height:55px;object-fit:cover;" class="rounded border">
                    <?php else: ?>
                        <span class="text-muted small">Chưa có</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p->sku ?? "") ?></td>
                <td><?= htmlspecialchars($p->name) ?></td>
                <td><?= htmlspecialchars($catMap[$p->categoryId] ?? "") ?></td>
                <td><?= htmlspecialchars($brandMap[$p->brandId ?? 0] ?? "") ?></td>
                <td>
                    <?= number_format($p->price, 0, ",", ".") ?> đ
                    <?php if ($p->salePrice !== null): ?>
                        <br><small class="text-danger">KM: <?= number_format($p->salePrice, 0, ",", ".") ?> đ</small>
                    <?php endif; ?>
                </td>
                <td><?= $p->quantity ?></td>
                <td><?= $p->status == 1 ? "Hoạt động" : "Ẩn" ?></td>
                <td>
                    <a href="index.php?page=product&action=edit&id=<?= $p->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <form method="POST" action="index.php?page=product&action=delete" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa sản phẩm này?')">
                        <input type="hidden" name="id" value="<?= $p->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
