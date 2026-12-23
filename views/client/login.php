<div class="row justify-content-center">
    <div class="col-md-5 bg-white p-4 border rounded">
        <h3 class="text-center mb-3">Đăng nhập</h3>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?page=login&action=submit">
            <div class="mb-3">
                <label class="form-label">Username hoặc Email</label>
                <input type="text" name="login" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </form>
        <p class="text-center mt-3 mb-0 small">Chưa có tài khoản? <a href="index.php?page=register">Đăng ký</a></p>
    </div>
</div>
