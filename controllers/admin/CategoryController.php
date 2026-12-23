<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";
        try {
            $dao = new CategoryDAO();
            $categories = $dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm danh mục";
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }
        $title = "Thêm danh mục";
        $error = "";
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 1);

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } else {
            try {
                $cat = new Category($name);
                $cat->slug = $slug !== "" ? $slug : null;
                $cat->description = $description;
                $cat->status = $status;
                $dao = new CategoryDAO();
                if ($dao->insert($cat)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục (có thể trùng slug).";
            }
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $dao = new CategoryDAO();
        $category = $dao->getById($id);
        if (!$category) {
            http_response_code(404);
            echo "Không tìm thấy danh mục.";
            return;
        }
        $title = "Cập nhật danh mục";
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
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

        $category = new Category($name);
        $category->id = $id;
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = $description;
        $category->status = $status;

        $error = "";
        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } else {
            try {
                $dao = new CategoryDAO();
                if ($dao->update($category)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật danh mục.";
            }
        }
        $title = "Cập nhật danh mục";
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/edit.php";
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
            $dao = new CategoryDAO();
            $mess = $dao->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=" . $mess);
        exit;
    }
}
