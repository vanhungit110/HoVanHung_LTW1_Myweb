<h2>Quản lý sản phẩm</h2>
<p class="text-muted">Số lượng sản phẩm: <?= count($products) ?> (CRUD sản phẩm hoàn thiện ở Lab 07)</p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>SKU</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= $p->id ?></td>
                <td><?= htmlspecialchars($p->sku ?? "") ?></td>
                <td><?= htmlspecialchars($p->name) ?></td>
                <td><?= number_format($p->price, 0, ",", ".") ?> đ</td>
                <td><?= $p->quantity ?></td>
                <td><?= $p->status == 1 ? "Hoạt động" : "Ẩn" ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
