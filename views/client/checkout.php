<h3 class="mb-3">Đặt hàng (Checkout)</h3>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <form method="POST" action="index.php?page=checkout&action=submit" class="bg-white p-4 border rounded">
            <h5 class="mb-3">Thông tin nhận hàng</h5>
            <div class="mb-3">
                <label class="form-label">Họ và tên *</label>
                <input type="text" name="customer_name" class="form-control" required value="<?= htmlspecialchars($_SESSION["user"]["fullname"] ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email nhận xác nhận *</label>
                <input type="email" name="customer_email" class="form-control" required value="<?= htmlspecialchars($_SESSION["user"]["email"] ?? "") ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại *</label>
                <input type="text" name="customer_phone" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Địa chỉ giao hàng *</label>
                <input type="text" name="shipping_address" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ghi chú</label>
                <textarea name="note" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Xác nhận đặt hàng</button>
            <a href="index.php?page=cart" class="btn btn-secondary">Quay lại giỏ hàng</a>
        </form>
    </div>
    <div class="col-md-5">
        <div class="bg-white p-4 border rounded">
            <h5 class="mb-3">Đơn hàng của bạn</h5>
            <ul class="list-group mb-3">
                <?php $total = 0; foreach ($cart as $item): $sub = $item["price"] * $item["qty"]; $total += $sub; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><?= htmlspecialchars($item["name"]) ?> x <?= $item["qty"] ?></span>
                        <strong><?= number_format($sub, 0, ",", ".") ?> đ</strong>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="d-flex justify-content-between fs-5">
                <strong>Tổng tiền:</strong>
                <strong class="text-danger"><?= number_format($total, 0, ",", ".") ?> đ</strong>
            </div>
        </div>
    </div>
</div>
