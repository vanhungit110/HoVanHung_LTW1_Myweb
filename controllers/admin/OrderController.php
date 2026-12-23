<?php
require_once PROJECT_ROOT . "/dao/OrderDAO.php";

class OrderController
{
    public function index(): void
    {
        $title = "Quản lý đơn hàng";
        $orders = (new OrderDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/order/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function detail(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $dao = new OrderDAO();
        $order = $dao->getById($id);
        if (!$order) {
            http_response_code(404);
            echo "Không tìm thấy đơn hàng.";
            return;
        }
        $items = $dao->getItems($id);
        $title = "Chi tiết đơn hàng #" . $id;
        ob_start();
        require PROJECT_ROOT . "/views/admin/order/detail.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function updateStatus(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $id = (int)($_POST["id"] ?? 0);
        $status = $_POST["status"] ?? "pending";
        $allowed = ["pending", "confirmed", "shipping", "completed", "cancelled"];
        if (in_array($status, $allowed, true)) {
            (new OrderDAO())->updateStatus($id, $status);
        }
        header("Location: index.php?page=order&action=detail&id=" . $id . "&mess=updated");
        exit;
    }
}
