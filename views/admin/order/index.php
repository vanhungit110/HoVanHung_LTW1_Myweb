<h2 class="mb-3">Quản lý đơn hàng</h2>
<table class="table table-bordered table-hover bg-white">
    <thead class="table-light">
        <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>SĐT</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ngày đặt</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td>#<?= $o->id ?></td>
                <td><?= htmlspecialchars($o->customerName) ?><br><small class="text-muted"><?= htmlspecialchars($o->customerEmail) ?></small></td>
                <td><?= htmlspecialchars($o->customerPhone) ?></td>
                <td class="text-danger fw-bold"><?= number_format($o->totalAmount, 0, ",", ".") ?> đ</td>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($o->status) ?></span></td>
                <td><?= htmlspecialchars($o->createdAt ?? "") ?></td>
                <td><a href="index.php?page=order&action=detail&id=<?= $o->id ?>" class="btn btn-sm btn-primary">Chi tiết</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
