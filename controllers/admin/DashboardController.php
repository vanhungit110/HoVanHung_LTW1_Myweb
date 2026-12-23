<?php
require_once PROJECT_ROOT . "/dao/OrderDAO.php";

class DashboardController
{
    public function index(): void
    {
        $title = "Trang tổng quan";
        $stats = ["products" => 0, "categories" => 0, "orders" => 0, "users" => 0, "revenue" => 0];
        try {
            $stats = (new OrderDAO())->getStats();
        } catch (PDOException $e) {
            // chua import bang orders
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/dashboard.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
