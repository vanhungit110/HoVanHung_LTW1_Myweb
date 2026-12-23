<a href="index.php?page=orders" class="btn btn-outline-secondary btn-sm mb-3">&larr; Quay lại</a>
<h3>Chi tiết đơn hàng #<?= $order->id ?></h3>
<div class="bg-white border rounded p-3 mb-3">
    <p class="mb-1"><strong>Người nhận:</strong> <?= htmlspecialchars($order->customerName) ?> (<?= htmlspecialchars($order->customerPhone) ?>)</p>
    <p class="mb-1"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order->shippingAddress) ?></p>
    <p class="mb-1"><strong>Trạng thái:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($order->status) ?></span></p>
    <p class="mb-0"><strong>Tổng tiền:</strong> <span class="text-danger fw-bold"><?= number_format($order->totalAmount, 0, ",", ".") ?> đ</span></p>
</div>
<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th>Thành tiền</th></tr>
    </thead>
    <tbody>
        <?php foreach ($items as $it): ?>
            <tr>
                <td><?= htmlspecialchars($it["product_name"]) ?></td>
                <td><?= number_format((float)$it["price"], 0, ",", ".") ?> đ</td>
                <td><?= (int)$it["quantity"] ?></td>
                <td><?= number_format((float)$it["subtotal"], 0, ",", ".") ?> đ</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
