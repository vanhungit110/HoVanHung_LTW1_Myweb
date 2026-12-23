<?php
session_start();

require_once __DIR__ . "/../config/app.php";
require_once PROJECT_ROOT . "/controllers/admin/AuthController.php";
require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
require_once PROJECT_ROOT . "/controllers/admin/OrderController.php";
require_once PROJECT_ROOT . "/controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

if ($page === "login") {
    $auth = new AuthController();
    $action === "submit" ? $auth->login() : $auth->showLogin();
    exit;
}
if ($page === "logout") {
    (new AuthController())->logout();
    exit;
}

if (empty($_SESSION["user"])) {
    header("Location: index.php?page=login");
    exit;
}

$role = $_SESSION["user"]["role"] ?? "";
if (!in_array($role, ["admin", "staff"], true)) {
    http_response_code(403);
    echo "Bạn không có quyền truy cập khu vực này.";
    exit;
}

switch ($page) {
    case "dashboard":
        (new DashboardController())->index();
        break;
    case "category":
        $controller = new CategoryController();
        match ($action) {
            "index"  => $controller->index(),
            "create" => $controller->create(),
            "store"  => $controller->store(),
            "edit"   => $controller->edit(),
            "update" => $controller->update(),
            "delete" => $controller->delete(),
            default  => (function () { http_response_code(404); echo "Chức năng không tồn tại."; })()
        };
        break;
    case "brand":
        $controller = new BrandController();
        match ($action) {
            "index"  => $controller->index(),
            "create" => $controller->create(),
            "store"  => $controller->store(),
            "edit"   => $controller->edit(),
            "update" => $controller->update(),
            "delete" => $controller->delete(),
            default  => (function () { http_response_code(404); echo "Chức năng không tồn tại."; })()
        };
        break;
    case "product":
        $controller = new ProductController();
        match ($action) {
            "index"  => $controller->index(),
            "create" => $controller->create(),
            "store"  => $controller->store(),
            "edit"   => $controller->edit(),
            "update" => $controller->update(),
            "delete" => $controller->delete(),
            default  => (function () { http_response_code(404); echo "Chức năng không tồn tại."; })()
        };
        break;
    case "order":
        $controller = new OrderController();
        match ($action) {
            "index"        => $controller->index(),
            "detail"       => $controller->detail(),
            "updateStatus" => $controller->updateStatus(),
            default        => (function () { http_response_code(404); echo "Chức năng không tồn tại."; })()
        };
        break;
    case "user":
        if ($role !== "admin") {
            http_response_code(403);
            echo "Chỉ Admin mới có quyền quản lý người dùng.";
            exit;
        }
        $controller = new UserController();
        match ($action) {
            "index"  => $controller->index(),
            "create" => $controller->create(),
            "store"  => $controller->store(),
            "edit"   => $controller->edit(),
            "update" => $controller->update(),
            "delete" => $controller->delete(),
            default  => (function () { http_response_code(404); echo "Chức năng không tồn tại."; })()
        };
        break;
    default:
        http_response_code(404);
        echo "Trang không tồn tại.";
        break;
}
