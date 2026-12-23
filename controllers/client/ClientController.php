<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/OrderDAO.php";
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class ClientController
{
    private function render(string $view, string $title, array $data = []): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/client/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/client/layouts/main.php";
    }

    public function home(): void
    {
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        $all = (new ProductDAO())->getAll("", 0, 0, "1");
        $featured = array_values(array_filter($all, fn($p) => $p->isFeatured === 1));
        if (empty($featured)) $featured = array_slice($all, 0, 8);
        $this->render("home", "MyShop - Trang chủ", compact("categories", "brands", "featured"));
    }

    public function products(): void
    {
        $keyword = trim($_GET["keyword"] ?? "");
        $categoryId = (int)($_GET["category_id"] ?? 0);
        $brandId = (int)($_GET["brand_id"] ?? 0);
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        $products = (new ProductDAO())->getAll($keyword, $categoryId, $brandId, "1");
        $this->render("products", "Sản phẩm - MyShop", compact("categories", "brands", "products", "keyword", "categoryId", "brandId"));
    }

    public function detail(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        $product = (new ProductDAO())->getById($id);
        if (!$product) {
            http_response_code(404);
            echo "Không tìm thấy sản phẩm.";
            return;
        }
        $this->render("product_detail", $product->name . " - MyShop", compact("product"));
    }

    public function cart(): void
    {
        $action = $_GET["action"] ?? "index";
        if (!isset($_SESSION["cart"])) $_SESSION["cart"] = [];

        if ($action === "add" && $_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int)($_POST["id"] ?? 0);
            $qty = max(1, (int)($_POST["qty"] ?? 1));
            $p = (new ProductDAO())->getById($id);
            if ($p) {
                $price = $p->salePrice !== null ? $p->salePrice : $p->price;
                if (isset($_SESSION["cart"][$id])) {
                    $_SESSION["cart"][$id]["qty"] += $qty;
                } else {
                    $_SESSION["cart"][$id] = ["id" => $p->id, "name" => $p->name, "price" => $price, "qty" => $qty];
                }
            }
            header("Location: index.php?page=cart");
            exit;
        }

        if ($action === "update" && $_SERVER["REQUEST_METHOD"] === "POST") {
            foreach (($_POST["qty"] ?? []) as $id => $q) {
                $id = (int)$id;
                $q = max(1, (int)$q);
                if (isset($_SESSION["cart"][$id])) $_SESSION["cart"][$id]["qty"] = $q;
            }
            header("Location: index.php?page=cart");
            exit;
        }

        if ($action === "remove") {
            unset($_SESSION["cart"][(int)($_GET["id"] ?? 0)]);
            header("Location: index.php?page=cart");
            exit;
        }

        if ($action === "clear") {
            $_SESSION["cart"] = [];
            header("Location: index.php?page=cart");
            exit;
        }

        $cart = $_SESSION["cart"];
        $this->render("cart", "Giỏ hàng - MyShop", compact("cart"));
    }

    public function checkout(): void
    {
        $cart = $_SESSION["cart"] ?? [];
        if (empty($cart)) {
            header("Location: index.php?page=cart");
            exit;
        }

        $error = "";
        if (($_GET["action"] ?? "") === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
            $name = trim($_POST["customer_name"] ?? "");
            $email = trim($_POST["customer_email"] ?? "");
            $phone = trim($_POST["customer_phone"] ?? "");
            $address = trim($_POST["shipping_address"] ?? "");
            $note = trim($_POST["note"] ?? "");

            if ($name === "" || $email === "" || $phone === "" || $address === "") {
                $error = "Vui lòng điền đầy đủ thông tin nhận hàng.";
            } else {
                $total = 0;
                foreach ($cart as $it) $total += $it["price"] * $it["qty"];

                $order = new Order();
                $order->userId = $_SESSION["user"]["id"] ?? null;
                $order->customerName = $name;
                $order->customerEmail = $email;
                $order->customerPhone = $phone;
                $order->shippingAddress = $address;
                $order->note = $note;
                $order->totalAmount = $total;
                $order->status = "pending";

                try {
                    $orderId = (new OrderDAO())->createOrder($order, $cart);
                    $_SESSION["cart"] = [];

                    // Gui email xac nhan (luu log file neu XAMPP chua cau hinh SMTP)
                    $subject = "Xac nhan don hang #$orderId - MyShop";
                    $body = "Xin chao $name,\nCam on ban da dat hang tai MyShop.\nMa don hang: #$orderId\nTong tien: " . number_format($total, 0, ",", ".") . " d\nDia chi: $address\n";
                    $sent = @mail($email, $subject, $body, "From: no-reply@myshop.local");
                    if ($sent) {
                        $mailNotice = "Email xác nhận đã được gửi tới $email.";
                    } else {
                        file_put_contents(
                            PROJECT_ROOT . "/uploads/mail_log.txt",
                            "[" . date("Y-m-d H:i:s") . "] TO: $email | $subject\n$body\n---\n",
                            FILE_APPEND
                        );
                        $mailNotice = "XAMPP chưa cấu hình SMTP nên nội dung email xác nhận đã được ghi vào uploads/mail_log.txt.";
                    }

                    $this->render("checkout_success", "Đặt hàng thành công", compact("orderId", "mailNotice"));
                    return;
                } catch (Exception $e) {
                    $error = "Đặt hàng thất bại: " . $e->getMessage();
                }
            }
        }

        $this->render("checkout", "Đặt hàng - MyShop", compact("cart", "error"));
    }

    public function orders(): void
    {
        if (empty($_SESSION["user"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $orders = (new OrderDAO())->getByUserId((int)$_SESSION["user"]["id"]);
        $this->render("orders", "Đơn hàng của tôi", compact("orders"));
    }

    public function orderDetail(): void
    {
        if (empty($_SESSION["user"])) {
            header("Location: index.php?page=login");
            exit;
        }
        $dao = new OrderDAO();
        $order = $dao->getById((int)($_GET["id"] ?? 0));
        if (!$order || ($order->userId !== (int)$_SESSION["user"]["id"] && !in_array($_SESSION["user"]["role"], ["admin", "staff"], true))) {
            http_response_code(404);
            echo "Không tìm thấy đơn hàng.";
            return;
        }
        $items = $dao->getItems($order->id);
        $this->render("order_detail", "Chi tiết đơn hàng #" . $order->id, compact("order", "items"));
    }

    public function login(): void
    {
        $error = "";
        if (($_GET["action"] ?? "") === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
            $login = trim($_POST["login"] ?? "");
            $password = $_POST["password"] ?? "";
            $user = (new UserDAO())->findByUsernameOrEmail($login);
            if ($user && (password_verify($password, $user->passwordHash) || $password === $user->passwordHash)) {
                $_SESSION["user"] = [
                    "id" => $user->id,
                    "fullname" => $user->fullname,
                    "username" => $user->username,
                    "email" => $user->email,
                    "role" => $user->role
                ];
                header("Location: index.php");
                exit;
            }
            $error = "Sai tài khoản hoặc mật khẩu.";
        }
        $this->render("login", "Đăng nhập - MyShop", compact("error"));
    }

    public function register(): void
    {
        $error = "";
        if (($_GET["action"] ?? "") === "submit" && $_SERVER["REQUEST_METHOD"] === "POST") {
            $fullname = trim($_POST["fullname"] ?? "");
            $username = trim($_POST["username"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $phone = trim($_POST["phone"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($fullname === "" || $username === "" || $email === "" || $password === "") {
                $error = "Vui lòng nhập đầy đủ các trường bắt buộc.";
            } else {
                try {
                    $u = new User($fullname, $username, $email);
                    $u->passwordHash = $password;
                    $u->phone = $phone !== "" ? $phone : null;
                    $u->role = "customer";
                    $u->status = 1;
                    (new UserDAO())->insert($u);
                    header("Location: index.php?page=login");
                    exit;
                } catch (PDOException $e) {
                    $error = "Username hoặc Email đã tồn tại.";
                }
            }
        }
        $this->render("register", "Đăng ký - MyShop", compact("error"));
    }

    public function logout(): void
    {
        unset($_SESSION["user"]);
        header("Location: index.php");
        exit;
    }

    public function contact(): void
    {
        $this->render("contact", "Liên hệ - MyShop");
    }
}
