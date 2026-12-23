CREATE DATABASE IF NOT EXISTS myshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myshop;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(150) UNIQUE,
    description TEXT,
    image VARCHAR(255),
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    brand_id INT,
    sku VARCHAR(50) UNIQUE,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(250) UNIQUE,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    sale_price DECIMAL(12,2),
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    description TEXT,
    is_featured TINYINT NOT NULL DEFAULT 0,
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (brand_id) REFERENCES brands(id)
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    avatar VARCHAR(255),
    role VARCHAR(20) NOT NULL DEFAULT 'customer',
    status TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 5 danh muc
INSERT INTO categories (name, slug, description, status) VALUES
('Chuột máy tính', 'chuot-may-tinh', 'Chuột văn phòng và gaming', 1),
('Bàn phím', 'ban-phim', 'Bàn phím cơ và văn phòng', 1),
('Màn hình', 'man-hinh', 'Màn hình học tập và làm việc', 1),
('Tai nghe', 'tai-nghe', 'Tai nghe có dây và không dây', 1),
('Phụ kiện & laptop', 'phu-kien-laptop', 'Thiết bị kết nối và laptop', 1);

-- 5 thuong hieu
INSERT INTO brands (name, slug, description, status) VALUES
('Logitech', 'logitech', 'Phụ kiện máy tính Thụy Sĩ', 1),
('Aula', 'aula', 'Bàn phím cơ giá tốt', 1),
('Dell', 'dell', 'Màn hình và laptop Dell', 1),
('Sony', 'sony', 'Thiết bị âm thanh Sony', 1),
('TP-Link', 'tp-link', 'Thiết bị mạng và phụ kiện', 1);

-- 20 san pham
INSERT INTO products (category_id, brand_id, sku, name, slug, price, sale_price, quantity, description, is_featured, status) VALUES
(1, 1, 'SP001', 'Logitech G102', 'logitech-g102', 450000, 390000, 20, 'Chuột gaming phổ thông', 1, 1),
(1, 1, 'SP002', 'Logitech M331', 'logitech-m331', 350000, NULL, 15, 'Chuột không dây yên tĩnh', 0, 1),
(1, 1, 'SP003', 'Logitech MX Master 3S', 'logitech-mx-master-3s', 2500000, 2290000, 8, 'Chuột văn phòng cao cấp', 1, 1),
(1, 1, 'SP004', 'Logitech G304', 'logitech-g304', 950000, 850000, 12, 'Chuột không dây lightspeed', 0, 1),
(2, 2, 'SP005', 'Aula F75', 'aula-f75', 1150000, 990000, 18, 'Bàn phím cơ 75% không dây', 1, 1),
(2, 2, 'SP006', 'Aula F87', 'aula-f87', 980000, NULL, 10, 'Bàn phím cơ TKL', 0, 1),
(2, 1, 'SP007', 'Logitech K380s', 'logitech-k380s', 890000, 790000, 14, 'Bàn phím bluetooth nhỏ gọn', 0, 1),
(2, 1, 'SP008', 'Logitech Pebble K380', 'logitech-pebble-k380', 750000, NULL, 20, 'Bàn phím đa thiết bị', 0, 1),
(3, 3, 'SP009', 'Dell UltraSharp U2424H', 'dell-u2424h', 6200000, 5890000, 6, 'Màn hình 24 inch 120Hz', 1, 1),
(3, 3, 'SP010', 'Dell SE2422H', 'dell-se2422h', 2800000, 2590000, 10, 'Màn hình văn phòng FHD', 0, 1),
(3, 3, 'SP011', 'Dell P2723DE', 'dell-p2723de', 9200000, NULL, 4, 'Màn hình 27 inch 2K USB-C', 0, 1),
(3, 3, 'SP012', 'Dell S2722QC', 'dell-s2722qc', 9900000, 9400000, 5, 'Màn hình 27 inch 4K', 1, 1),
(4, 4, 'SP013', 'Sony WH-1000XM5', 'sony-wh-1000xm5', 7990000, 7290000, 7, 'Tai nghe chống ồn chủ động', 1, 1),
(4, 4, 'SP014', 'Sony WH-CH520', 'sony-wh-ch520', 1190000, 990000, 16, 'Tai nghe chụp tai bluetooth', 0, 1),
(4, 4, 'SP015', 'Sony MDR-ZX110', 'sony-mdr-zx110', 350000, NULL, 25, 'Tai nghe có dây cơ bản', 0, 1),
(4, 1, 'SP016', 'Logitech G435', 'logitech-g435', 1650000, 1450000, 11, 'Tai nghe gaming không dây nhẹ', 0, 1),
(5, 5, 'SP017', 'TP-Link UH6120C', 'tp-link-uh6120c', 650000, 550000, 15, 'Hub USB-C 6 trong 1', 1, 1),
(5, 5, 'SP018', 'TP-Link Archer AX23', 'tp-link-archer-ax23', 1290000, 1150000, 9, 'Router Wi-Fi 6', 0, 1),
(5, 5, 'SP019', 'TP-Link UB500', 'tp-link-ub500', 180000, NULL, 30, 'USB Bluetooth 5.3', 0, 1),
(5, 3, 'SP020', 'Balo Dell Essential 15', 'balo-dell-essential-15', 490000, 420000, 22, 'Balo laptop 15.6 inch', 0, 1);

-- 3 tai khoan (mat khau mac dinh: 123456)
INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status) VALUES
('Quản trị viên', 'admin', 'admin@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000001', 'TP.HCM', 'admin', 1),
('Nhân viên kho', 'staff', 'staff@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000002', 'TP.HCM', 'staff', 1),
('Khách hàng mẫu', 'customer', 'customer@myshop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000003', 'TP.HCM', 'customer', 1);
