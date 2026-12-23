<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $list = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $u = new User($row["fullname"], $row["username"], $row["email"]);
            $u->id = (int)$row["id"];
            $u->phone = $row["phone"];
            $u->address = $row["address"];
            $u->role = $row["role"];
            $u->status = (int)$row["status"];
            $u->createdAt = $row["created_at"];
            $list[] = $u;
        }
        return $list;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $u = new User($row["fullname"], $row["username"], $row["email"]);
        $u->id = (int)$row["id"];
        $u->phone = $row["phone"];
        $u->address = $row["address"];
        $u->role = $row["role"];
        $u->status = (int)$row["status"];
        $u->createdAt = $row["created_at"];
        return $u;
    }

    public function findByUsernameOrEmail(string $login): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :login OR email = :login LIMIT 1");
        $stmt->execute(["login" => $login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        $u = new User($row["fullname"], $row["username"], $row["email"]);
        $u->id = (int)$row["id"];
        $u->passwordHash = $row["password_hash"];
        $u->phone = $row["phone"];
        $u->address = $row["address"];
        $u->role = $row["role"];
        $u->status = (int)$row["status"];
        return $u;
    }

    public function insert(User $user): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "password_hash" => password_hash($user->passwordHash, PASSWORD_DEFAULT),
            "phone" => $user->phone,
            "address" => $user->address,
            "role" => $user->role,
            "status" => $user->status
        ]);
    }

    public function update(User $user, ?string $newPassword = null): bool
    {
        if ($newPassword !== null && $newPassword !== "") {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        password_hash = :password_hash, phone = :phone, address = :address,
                        role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "password_hash" => password_hash($newPassword, PASSWORD_DEFAULT),
                "phone" => $user->phone,
                "address" => $user->address,
                "role" => $user->role,
                "status" => $user->status,
                "id" => $user->id
            ];
        } else {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        phone = :phone, address = :address, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                "fullname" => $user->fullname,
                "username" => $user->username,
                "email" => $user->email,
                "phone" => $user->phone,
                "address" => $user->address,
                "role" => $user->role,
                "status" => $user->status,
                "id" => $user->id
            ];
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
