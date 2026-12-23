<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Order.php";

class OrderDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function createOrder(Order $order, array $items): int
    {
        $this->conn->beginTransaction();
        try {
            $sql = "INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, shipping_address, note, total_amount, status)
                    VALUES (:user_id, :name, :email, :phone, :address, :note, :total, :status)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                "user_id" => $order->userId,
                "name"    => $order->customerName,
                "email"   => $order->customerEmail,
                "phone"   => $order->customerPhone,
                "address" => $order->shippingAddress,
                "note"    => $order->note,
                "total"   => $order->totalAmount,
                "status"  => $order->status
            ]);
            $orderId = (int)$this->conn->lastInsertId();

            $sqlItem = "INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal)
                        VALUES (:order_id, :product_id, :product_name, :price, :quantity, :subtotal)";
            $stmtItem = $this->conn->prepare($sqlItem);
            foreach ($items as $item) {
                $stmtItem->execute([
                    "order_id"     => $orderId,
                    "product_id"   => $item["id"],
                    "product_name" => $item["name"],
                    "price"        => $item["price"],
                    "quantity"     => $item["qty"],
                    "subtotal"     => $item["price"] * $item["qty"]
                ]);
            }

            $this->conn->commit();
            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    private function mapRow(array $row): Order
    {
        $o = new Order();
        $o->id = (int)$row["id"];
        $o->userId = $row["user_id"] !== null ? (int)$row["user_id"] : null;
        $o->customerName = $row["customer_name"];
        $o->customerEmail = $row["customer_email"];
        $o->customerPhone = $row["customer_phone"];
        $o->shippingAddress = $row["shipping_address"];
        $o->note = $row["note"];
        $o->totalAmount = (float)$row["total_amount"];
        $o->status = $row["status"];
        $o->createdAt = $row["created_at"];
        return $o;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM orders ORDER BY id DESC");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = $this->mapRow($row);
        }
        return $list;
    }

    public function getByUserId(int $userId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC");
        $stmt->execute(["uid" => $userId]);
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = $this->mapRow($row);
        }
        return $list;
    }

    public function getById(int $id): ?Order
    {
        $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function getItems(int $orderId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM order_items WHERE order_id = :oid");
        $stmt->execute(["oid" => $orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute(["status" => $status, "id" => $id]);
    }

    public function getStats(): array
    {
        return [
            "products"   => (int)$this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn(),
            "categories" => (int)$this->conn->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
            "orders"     => (int)$this->conn->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
            "users"      => (int)$this->conn->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            "revenue"    => (float)$this->conn->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status != 'cancelled'")->fetchColumn()
        ];
    }
}
