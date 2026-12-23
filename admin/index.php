<?php
require_once __DIR__ . "/../config/app.php";
require_once PROJECT_ROOT . "/controllers/admin/DashboardController.php";
require_once PROJECT_ROOT . "/controllers/admin/CategoryController.php";
require_once PROJECT_ROOT . "/controllers/admin/BrandController.php";
require_once PROJECT_ROOT . "/controllers/admin/ProductController.php";
require_once PROJECT_ROOT . "/controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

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
        (new ProductController())->index();
        break;
    case "user":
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
