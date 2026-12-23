<header class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand fw-bold" href="index.php?page=dashboard">MyShop Admin</a>
    <div class="d-flex align-items-center gap-3 text-light">
        <a href="<?= BASE_URL ?>/" class="btn btn-outline-light btn-sm">Xem cửa hàng</a>
        <?php if (!empty($_SESSION["user"])): ?>
            <small><?= htmlspecialchars($_SESSION["user"]["fullname"]) ?> (<?= htmlspecialchars($_SESSION["user"]["role"]) ?>)</small>
            <a href="index.php?page=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
        <?php endif; ?>
    </div>
</header>
