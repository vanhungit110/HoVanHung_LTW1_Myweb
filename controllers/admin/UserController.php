<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $users = [];
        $error = "";
        try {
            $dao = new UserDAO();
            $users = $dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm người dùng";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }
        $title = "Thêm người dùng";
        $error = "";
        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = $_POST["role"] ?? "customer";
        $status = (int)($_POST["status"] ?? 1);

        if ($fullname === "" || $username === "" || $email === "" || $password === "") {
            $error = "Vui lòng nhập đầy đủ họ tên, username, email và mật khẩu.";
        } else {
            try {
                $u = new User($fullname, $username, $email);
                $u->passwordHash = $password;
                $u->phone = $phone !== "" ? $phone : null;
                $u->address = $address !== "" ? $address : null;
                $u->role = $role;
                $u->status = $status;
                $dao = new UserDAO();
                if ($dao->insert($u)) {
                    header("Location: index.php?page=user");
                    exit;
                }
                $error = "Thêm người dùng thất bại.";
            } catch (PDOException $e) {
                $error = "Không thể thêm người dùng (có thể trùng username hoặc email).";
            }
        }
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $dao = new UserDAO();
        $user = $dao->getById($id);
        if (!$user) {
            http_response_code(404);
            echo "Không tìm thấy người dùng.";
            return;
        }
        $title = "Cập nhật người dùng";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/edit.php";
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
        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $newPassword = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = $_POST["role"] ?? "customer";
        $status = (int)($_POST["status"] ?? 1);

        $user = new User($fullname, $username, $email);
        $user->id = $id;
        $user->phone = $phone !== "" ? $phone : null;
        $user->address = $address !== "" ? $address : null;
        $user->role = $role;
        $user->status = $status;

        $error = "";
        if ($fullname === "" || $username === "" || $email === "") {
            $error = "Vui lòng nhập đầy đủ họ tên, username và email.";
        } else {
            try {
                $dao = new UserDAO();
                if ($dao->update($user, $newPassword)) {
                    header("Location: index.php?page=user");
                    exit;
                }
                $error = "Cập nhật thất bại.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật người dùng.";
            }
        }
        $title = "Cập nhật người dùng";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/edit.php";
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
            $dao = new UserDAO();
            $mess = $dao->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=" . $mess);
        exit;
    }
}
