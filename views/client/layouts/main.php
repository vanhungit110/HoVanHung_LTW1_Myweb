<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? "MyShop") ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
<?php
$cartCount = 0;
foreach (($_SESSION["cart"] ?? []) as $it) {
    $cartCount += (int)$it["qty"];
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">MyShop</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#clientNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="clientNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=products">Sản phẩm</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?page=contact">Liên hệ</a></li>
                <?php if (!empty($_SESSION["user"])): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=orders">Đơn hàng của tôi</a></li>
                <?php endif; ?>
            </ul>
            <form class="d-flex me-3" method="GET" action="index.php">
                <input type="hidden" name="page" value="products">
                <input class="form-control form-control-sm me-2" type="search" name="keyword" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($_GET["keyword"] ?? "") ?>">
                <button class="btn btn-outline-light btn-sm" type="submit">Tìm</button>
            </form>
            <div class="d-flex align-items-center gap-2">
                <a href="index.php?page=cart" class="btn btn-warning btn-sm">Giỏ hàng (<?= $cartCount ?>)</a>
                <?php if (!empty($_SESSION["user"])): ?>
                    <span class="text-light small"><?= htmlspecialchars($_SESSION["user"]["fullname"]) ?></span>
                    <?php if (in_array($_SESSION["user"]["role"], ["admin", "staff"], true)): ?>
                        <a href="admin/" class="btn btn-outline-info btn-sm">Admin</a>
                    <?php endif; ?>
                    <a href="index.php?page=logout" class="btn btn-outline-danger btn-sm">Đăng xuất</a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-outline-light btn-sm">Đăng nhập</a>
                    <a href="index.php?page=register" class="btn btn-primary btn-sm">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1">
    <?= $content ?? "" ?>
</main>

<footer class="bg-dark text-light text-center py-3 mt-auto">
    <small>&copy; 2026 MyShop - Cửa hàng Phụ kiện & Thiết bị máy tính | Hồ Văn Hùng</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
