<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM brands ORDER BY id DESC");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $b = new Brand($row["name"]);
            $b->id = (int)$row["id"];
            $b->slug = $row["slug"];
            $b->description = $row["description"];
            $b->image = $row["image"];
            $b->status = (int)$row["status"];
            $b->createdAt = $row["created_at"];
            $b->updatedAt = $row["updated_at"];
            $list[] = $b;
        }
        return $list;
    }

    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $b = new Brand($row["name"]);
        $b->id = (int)$row["id"];
        $b->slug = $row["slug"];
        $b->description = $row["description"];
        $b->image = $row["image"];
        $b->status = (int)$row["status"];
        $b->createdAt = $row["created_at"];
        $b->updatedAt = $row["updated_at"];
        return $b;
    }

    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands (name, slug, description, status)
                VALUES (:name, :slug, :description, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status
        ]);
    }

    public function update(Brand $brand): bool
    {
        $sql = "UPDATE brands
                SET name = :name, slug = :slug, description = :description, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status,
            "id" => $brand->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
