<h2>Thêm người dùng</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=user&action=store">
    <div class="mb-3">
        <label class="form-label">Họ tên</label>
        <input type="text" name="fullname" class="form-control" required value="<?= htmlspecialchars($fullname ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($username ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($address ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Vai trò</label>
        <select name="role" class="form-select">
            <option value="customer">customer</option>
            <option value="staff">staff</option>
            <option value="admin">admin</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1">Hoạt động</option>
            <option value="0">Bị khóa</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>
