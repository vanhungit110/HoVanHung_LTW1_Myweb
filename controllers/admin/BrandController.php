<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $brands = [];
        $error = "";
        try {
            $dao = new BrandDAO();
            $brands = $dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm thương hiệu";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $title = "Thêm thương hiệu";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        if ($name === "") {
            $error = "Tên thương hiệu không được để trống.";
        } else {
            try {
                $b = new Brand($name);
                $b->slug = $slug !== "" ? $slug : null;
                $b->description = $description;
                $b->status = $status;
                $dao = new BrandDAO();
                if ($dao->insert($b)) {
                    header("Location: index.php?page=brand");
                    exit;
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu (có thể trùng slug).";
            }
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $dao = new BrandDAO();
        $brand = $dao->getById($id);
        if (!$brand) {
            http_response_code(404);
            echo "Không tìm thấy thương hiệu.";
            return;
        }
        $title = "Cập nhật thương hiệu";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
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
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        $brand = new Brand($name);
        $brand->id = $id;
        $brand->slug = $slug !== "" ? $slug : null;
        $brand->description = $description;
        $brand->status = $status;

        $error = "";
        if ($name === "") {
            $error = "Tên thương hiệu không được để trống.";
        } else {
            try {
                $dao = new BrandDAO();
                if ($dao->update($brand)) {
                    header("Location: index.php?page=brand");
                    exit;
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật thương hiệu.";
            }
        }
        $title = "Cập nhật thương hiệu";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/edit.php";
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
            $dao = new BrandDAO();
            $mess = $dao->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=" . $mess);
        exit;
    }
}
