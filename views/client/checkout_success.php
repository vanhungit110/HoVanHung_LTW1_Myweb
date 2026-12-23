<div class="bg-white border rounded p-4 text-center">
    <h3 class="text-success mb-2">Đặt hàng thành công!</h3>
    <p>Mã đơn hàng của bạn: <strong>#<?= (int)$orderId ?></strong></p>
    <p class="text-muted small"><?= htmlspecialchars($mailNotice) ?></p>
    <div class="mt-3">
        <a href="index.php?page=products" class="btn btn-primary">Tiếp tục mua sắm</a>
        <?php if (!empty($_SESSION["user"])): ?>
            <a href="index.php?page=orders" class="btn btn-outline-secondary">Xem lịch sử đơn hàng</a>
        <?php endif; ?>
    </div>
</div>
