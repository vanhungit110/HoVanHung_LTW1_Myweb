<h3 class="mb-3">Giỏ hàng của bạn</h3>

<?php if (empty($cart)): ?>
    <div class="alert alert-info">Giỏ hàng đang trống. <a href="index.php?page=products">Mua sắm ngay</a></div>
<?php else: ?>
    <form method="POST" action="index.php?page=cart&action=update">
        <table class="table table-bordered bg-white align-middle">
            <thead class="table-light">
                <tr>
                    <th>Sản phẩm</th>
                    <th width="140">Giá</th>
                    <th width="110">Số lượng</th>
                    <th width="150">Thành tiền</th>
                    <th width="90">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; foreach ($cart as $id => $item): $sub = $item["price"] * $item["qty"]; $total += $sub; ?>
                    <tr>
                        <td><?= htmlspecialchars($item["name"]) ?></td>
                        <td><?= number_format($item["price"], 0, ",", ".") ?> đ</td>
                        <td><input type="number" name="qty[<?= $id ?>]" value="<?= $item["qty"] ?>" min="1" class="form-control form-control-sm"></td>
                        <td class="fw-bold"><?= number_format($sub, 0, ",", ".") ?> đ</td>
                        <td><a href="index.php?page=cart&action=remove&id=<?= $id ?>" class="btn btn-danger btn-sm">Xóa</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Tổng cộng:</th>
                    <th colspan="2" class="text-danger fs-5"><?= number_format($total, 0, ",", ".") ?> đ</th>
                </tr>
            </tfoot>
        </table>
        <div class="d-flex justify-content-between">
            <div>
                <button type="submit" class="btn btn-secondary">Cập nhật số lượng</button>
                <a href="index.php?page=cart&action=clear" class="btn btn-outline-danger" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">Xóa giỏ hàng</a>
            </div>
            <a href="index.php?page=checkout" class="btn btn-primary">Tiến hành đặt hàng &rarr;</a>
        </div>
    </form>
<?php endif; ?>
