<h3 class="mb-3">Lịch sử đơn hàng của tôi</h3>
<?php if (empty($orders)): ?>
    <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
<?php else: ?>
    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Mã đơn</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Chi tiết</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o->id ?></td>
                    <td><?= htmlspecialchars($o->createdAt ?? "") ?></td>
                    <td class="text-danger fw-bold"><?= number_format($o->totalAmount, 0, ",", ".") ?> đ</td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($o->status) ?></span></td>
                    <td><a href="index.php?page=order_detail&id=<?= $o->id ?>" class="btn btn-sm btn-outline-primary">Xem</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
