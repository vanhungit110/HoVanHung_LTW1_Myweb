<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class AuthController
{
    public function showLogin(string $error = ""): void
    {
        require PROJECT_ROOT . "/views/admin/auth/login.php";
    }

    public function login(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->showLogin();
            return;
        }

        $login = trim($_POST["login"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($login === "" || $password === "") {
            $this->showLogin("Vui lòng nhập tài khoản và mật khẩu.");
            return;
        }

        try {
            $userDAO = new UserDAO();
            $user = $userDAO->findByUsernameOrEmail($login);

            if (!$user || !password_verify($password, $user->passwordHash) && $password !== $user->passwordHash) {
                $this->showLogin("Sai tài khoản hoặc mật khẩu.");
                return;
            }
            if ($user->status !== 1) {
                $this->showLogin("Tài khoản đã bị khóa.");
                return;
            }
            if (!in_array($user->role, ["admin", "staff"], true)) {
                $this->showLogin("Tài khoản khách hàng không có quyền vào trang quản trị.");
                return;
            }

            $_SESSION["user"] = [
                "id" => $user->id,
                "fullname" => $user->fullname,
                "username" => $user->username,
                "role" => $user->role
            ];
            header("Location: index.php?page=dashboard");
            exit;
        } catch (PDOException $e) {
            $this->showLogin("Lỗi kết nối CSDL: " . $e->getMessage());
        }
    }

    public function logout(): void
    {
        unset($_SESSION["user"]);
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}

