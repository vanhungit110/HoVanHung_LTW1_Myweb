<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class ProductController
{
    private function uploadImage(array $file): array
    {
        if (!isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE) {
            return ["ok" => true, "path" => null];
        }
        if ($file["error"] !== UPLOAD_ERR_OK) {
            return ["ok" => false, "error" => "Lỗi tải file ảnh lên."];
        }

        $allowed = ["jpg", "jpeg", "png", "webp", "gif"];
        $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            return ["ok" => false, "error" => "Chỉ chấp nhận file ảnh (jpg, jpeg, png, webp, gif)."];
        }
        if ($file["size"] > 2 * 1024 * 1024) {
            return ["ok" => false, "error" => "Kích thước ảnh tối đa 2MB."];
        }

        $dir = PROJECT_ROOT . "/uploads/products";
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $fileName = time() . "_" . uniqid() . "." . $ext;
        $target = $dir . "/" . $fileName;

        if (!move_uploaded_file($file["tmp_name"], $target)) {
            return ["ok" => false, "error" => "Không thể lưu file ảnh."];
        }
        return ["ok" => true, "path" => "uploads/products/" . $fileName];
    }

    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $keyword = trim($_GET["keyword"] ?? "");
        $categoryId = (int)($_GET["category_id"] ?? 0);
        $brandId = (int)($_GET["brand_id"] ?? 0);
        $status = $_GET["status"] ?? "";

        $products = [];
        $categories = [];
        $brands = [];
        $error = "";

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
            $products = (new ProductDAO())->getAll($keyword, $categoryId, $brandId, $status);
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu sản phẩm.";
        }

        $catMap = [];
        foreach ($categories as $c) $catMap[$c->id] = $c->name;
        $brandMap = [];
        foreach ($brands as $b) $brandMap[$b->id] = $b->name;

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm sản phẩm";
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        $error = "";
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $name = trim($_POST["name"] ?? "");
        $sku = trim($_POST["sku"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $categoryId = (int)($_POST["category_id"] ?? 0);
        $brandId = (int)($_POST["brand_id"] ?? 0);
        $price = (float)($_POST["price"] ?? 0);
        $salePriceRaw = trim($_POST["sale_price"] ?? "");
        $salePrice = $salePriceRaw !== "" ? (float)$salePriceRaw : null;
        $quantity = (int)($_POST["quantity"] ?? 0);
        $description = trim($_POST["description"] ?? "");
        $isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $status = (int)($_POST["status"] ?? 1);

        $error = "";
        if ($name === "" || $categoryId <= 0) {
            $error = "Tên sản phẩm và danh mục không được để trống.";
        } elseif ($price < 0 || $quantity < 0) {
            $error = "Giá và số lượng phải >= 0.";
        } elseif ($salePrice !== null && ($salePrice < 0 || $salePrice >= $price)) {
            $error = "Giá khuyến mãi phải >= 0 và nhỏ hơn giá gốc.";
        } else {
            $upload = $this->uploadImage($_FILES["image"] ?? []);
            if (!$upload["ok"]) {
                $error = $upload["error"];
            } else {
                try {
                    $p = new Product($name);
                    $p->categoryId = $categoryId;
                    $p->brandId = $brandId > 0 ? $brandId : null;
                    $p->sku = $sku !== "" ? $sku : null;
                    $p->slug = $slug !== "" ? $slug : null;
                    $p->price = $price;
                    $p->salePrice = $salePrice;
                    $p->quantity = $quantity;
                    $p->image = $upload["path"];
                    $p->description = $description;
                    $p->isFeatured = $isFeatured;
                    $p->status = $status;

                    if ((new ProductDAO())->insert($p)) {
                        header("Location: index.php?page=product&mess=created");
                        exit;
                    }
                    $error = "Thêm sản phẩm thất bại.";
                } catch (PDOException $e) {
                    $error = "Không thể thêm sản phẩm (có thể trùng SKU hoặc Slug).";
                }
            }
        }

        $title = "Thêm sản phẩm";
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $product = (new ProductDAO())->getById($id);
        if (!$product) {
            http_response_code(404);
            echo "Không tìm thấy sản phẩm.";
            return;
        }
        $title = "Cập nhật sản phẩm";
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        $error = "";
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        $dao = new ProductDAO();
        $existing = $dao->getById($id);
        if (!$existing) {
            http_response_code(404);
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        $name = trim($_POST["name"] ?? "");
        $sku = trim($_POST["sku"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $categoryId = (int)($_POST["category_id"] ?? 0);
        $brandId = (int)($_POST["brand_id"] ?? 0);
        $price = (float)($_POST["price"] ?? 0);
        $salePriceRaw = trim($_POST["sale_price"] ?? "");
        $salePrice = $salePriceRaw !== "" ? (float)$salePriceRaw : null;
        $quantity = (int)($_POST["quantity"] ?? 0);
        $description = trim($_POST["description"] ?? "");
        $isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $status = (int)($_POST["status"] ?? 1);

        $product = new Product($name);
        $product->id = $id;
        $product->categoryId = $categoryId;
        $product->brandId = $brandId > 0 ? $brandId : null;
        $product->sku = $sku !== "" ? $sku : null;
        $product->slug = $slug !== "" ? $slug : null;
        $product->price = $price;
        $product->salePrice = $salePrice;
        $product->quantity = $quantity;
        $product->image = $existing->image;
        $product->description = $description;
        $product->isFeatured = $isFeatured;
        $product->status = $status;

        $error = "";
        if ($name === "" || $categoryId <= 0) {
            $error = "Tên sản phẩm và danh mục không được để trống.";
        } elseif ($price < 0 || $quantity < 0) {
            $error = "Giá và số lượng phải >= 0.";
        } elseif ($salePrice !== null && ($salePrice < 0 || $salePrice >= $price)) {
            $error = "Giá khuyến mãi phải >= 0 và nhỏ hơn giá gốc.";
        } else {
            $upload = $this->uploadImage($_FILES["image"] ?? []);
            if (!$upload["ok"]) {
                $error = $upload["error"];
            } else {
                if ($upload["path"] !== null) {
                    if ($existing->image && file_exists(PROJECT_ROOT . "/" . $existing->image)) {
                        unlink(PROJECT_ROOT . "/" . $existing->image);
                    }
                    $product->image = $upload["path"];
                }
                try {
                    if ($dao->update($product)) {
                        header("Location: index.php?page=product&mess=updated");
                        exit;
                    }
                    $error = "Cập nhật thất bại.";
                } catch (PDOException $e) {
                    $error = "Không thể cập nhật sản phẩm (có thể trùng SKU hoặc Slug).";
                }
            }
        }

        $title = "Cập nhật sản phẩm";
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $id = (int)($_POST["id"] ?? 0);
        try {
            $dao = new ProductDAO();
            $p = $dao->getById($id);
            if ($dao->delete($id)) {
                if ($p && $p->image && file_exists(PROJECT_ROOT . "/" . $p->image)) {
                    unlink(PROJECT_ROOT . "/" . $p->image);
                }
                $mess = "deleted";
            } else {
                $mess = "delete_failed";
            }
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        header("Location: " . BASE_URL . "/admin/index.php?page=product&mess=" . $mess);
        exit;
    }
}
