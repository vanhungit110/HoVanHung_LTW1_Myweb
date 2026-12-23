<a href="index.php?page=order" class="btn btn-outline-secondary btn-sm mb-3">&larr; Quay lại</a>
<h2>Chi tiết đơn hàng #<?= $order->id ?></h2>

<?php if (($_GET["mess"] ?? "") === "updated"): ?>
    <div class="alert alert-success">Đã cập nhật trạng thái đơn hàng.</div>
<?php endif; ?>

<div class="bg-white border rounded p-3 mb-3">
    <p class="mb-1"><strong>Khách hàng:</strong> <?= htmlspecialchars($order->customerName) ?></p>
    <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($order->customerEmail) ?></p>
    <p class="mb-1"><strong>Điện thoại:</strong> <?= htmlspecialchars($order->customerPhone) ?></p>
    <p class="mb-1"><strong>Địa chỉ:</strong> <?= htmlspecialchars($order->shippingAddress) ?></p>
    <p class="mb-3"><strong>Ghi chú:</strong> <?= htmlspecialchars($order->note ?? "") ?></p>

    <form method="POST" action="index.php?page=order&action=updateStatus" class="d-flex gap-2 align-items-center">
        <input type="hidden" name="id" value="<?= $order->id ?>">
        <label class="fw-bold">Trạng thái:</label>
        <select name="status" class="form-select w-auto">
            <?php foreach (["pending", "confirmed", "shipping", "completed", "cancelled"] as $st): ?>
                <option value="<?= $st ?>" <?= $order->status === $st ? "selected" : "" ?>><?= $st ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Cập nhật</button>
    </form>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr><th>Sản phẩm</th><th>Giá</th><th>SL</th><th>Thành tiền</th></tr>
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
    <tfoot>
        <tr>
            <th colspan="3" class="text-end">Tổng cộng:</th>
            <th class="text-danger"><?= number_format($order->totalAmount, 0, ",", ".") ?> đ</th>
        </tr>
    </tfoot>
</table>
