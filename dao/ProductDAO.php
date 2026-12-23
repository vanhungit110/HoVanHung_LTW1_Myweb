<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Product
    {
        $p = new Product($row["name"]);
        $p->id = (int)$row["id"];
        $p->categoryId = (int)$row["category_id"];
        $p->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $p->sku = $row["sku"];
        $p->slug = $row["slug"];
        $p->price = (float)$row["price"];
        $p->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $p->quantity = (int)$row["quantity"];
        $p->image = $row["image"];
        $p->description = $row["description"];
        $p->isFeatured = (int)$row["is_featured"];
        $p->status = (int)$row["status"];
        $p->createdAt = $row["created_at"];
        $p->updatedAt = $row["updated_at"];
        return $p;
    }

    public function getAll(string $keyword = "", int $categoryId = 0, int $brandId = 0, string $status = ""): array
    {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if ($keyword !== "") {
            $sql .= " AND (name LIKE :kw OR sku LIKE :kw)";
            $params["kw"] = "%" . $keyword . "%";
        }
        if ($categoryId > 0) {
            $sql .= " AND category_id = :cat_id";
            $params["cat_id"] = $categoryId;
        }
        if ($brandId > 0) {
            $sql .= " AND brand_id = :brand_id";
            $params["brand_id"] = $brandId;
        }
        if ($status !== "" && in_array($status, ["0", "1"], true)) {
            $sql .= " AND status = :status";
            $params["status"] = (int)$status;
        }

        $sql .= " ORDER BY PRICE ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $list[] = $this->mapRow($row);
        }
        return $list;
    }

    public function getById(int $id): ?Product
    {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Product $p): bool
    {
        $sql = "INSERT INTO products (category_id, brand_id, sku, name, slug, price, sale_price, quantity, image, description, is_featured, status)
                VALUES (:category_id, :brand_id, :sku, :name, :slug, :price, :sale_price, :quantity, :image, :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "category_id" => $p->categoryId,
            "brand_id"    => $p->brandId,
            "sku"         => $p->sku,
            "name"        => $p->name,
            "slug"        => $p->slug,
            "price"       => $p->price,
            "sale_price"  => $p->salePrice,
            "quantity"    => $p->quantity,
            "image"       => $p->image,
            "description" => $p->description,
            "is_featured" => $p->isFeatured,
            "status"      => $p->status
        ]);
    }

    public function update(Product $p): bool
    {
        $sql = "UPDATE products
                SET category_id = :category_id, brand_id = :brand_id, sku = :sku,
                    name = :name, slug = :slug, price = :price, sale_price = :sale_price,
                    quantity = :quantity, image = :image, description = :description,
                    is_featured = :is_featured, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "category_id" => $p->categoryId,
            "brand_id"    => $p->brandId,
            "sku"         => $p->sku,
            "name"        => $p->name,
            "slug"        => $p->slug,
            "price"       => $p->price,
            "sale_price"  => $p->salePrice,
            "quantity"    => $p->quantity,
            "image"       => $p->image,
            "description" => $p->description,
            "is_featured" => $p->isFeatured,
            "status"      => $p->status,
            "id"          => $p->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
