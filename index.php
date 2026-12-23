<?php
session_start();
require_once __DIR__ . "/config/app.php";
require_once PROJECT_ROOT . "/controllers/client/ClientController.php";

$page = $_GET["page"] ?? "home";
$c = new ClientController();

match ($page) {
    "home"         => $c->home(),
    "products"     => $c->products(),
    "detail"       => $c->detail(),
    "cart"         => $c->cart(),
    "checkout"     => $c->checkout(),
    "orders"       => $c->orders(),
    "order_detail" => $c->orderDetail(),
    "login"        => $c->login(),
    "register"     => $c->register(),
    "logout"       => $c->logout(),
    "contact"      => $c->contact(),
    default        => (function () { http_response_code(404); echo "Trang không tồn tại."; })()
};
