-- Restaurant Management System Database (Version 2.0)
-- Hệ thống quản lý nhà hàng đơn giản hóa
-- Tạo database nếu chưa có
DROP DATABASE IF EXISTS restaurant;
CREATE DATABASE IF NOT EXISTS restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

-- ================================
-- 1. BẢNG USERS - Quản lý người dùng
-- ================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    role ENUM('admin','manager','user') NOT NULL,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- 2. BẢNG CATEGORY - Danh mục nguyên liệu
-- ================================
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- 3. BẢNG INGREDIENT - Nguyên liệu
-- ================================
CREATE TABLE ingredient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    unit VARCHAR(20),
    purchase_price DECIMAL(14,2),
    min_stock DECIMAL(10,3) DEFAULT 0,
    description TEXT,
    main_supplier VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

-- ================================
-- 4. BẢNG INVENTORY_STOCK - Tồn kho hiện tại
-- ================================
CREATE TABLE inventory_stock (
    ingredient_id INT PRIMARY KEY,
    quantity DECIMAL(10,3) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- ================================
-- 5. BẢNG INVENTORY_RECEIPT - Phiếu nhập kho
-- ================================
CREATE TABLE inventory_receipt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_by INT,
    supplier VARCHAR(100),
    receipt_date DATE,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE inventory_receipt_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_id INT,
    ingredient_id INT,
    qty DECIMAL(10,3),
    unit_price DECIMAL(14,2),
    FOREIGN KEY (receipt_id) REFERENCES inventory_receipt(id),
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- ================================
-- 6. BẢNG MENU_ITEM - Món ăn
-- ================================
CREATE TABLE menu_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NULL COMMENT 'Danh mục món ăn (tùy chọn)',
    price DECIMAL(14,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('available','unavailable') DEFAULT 'available' COMMENT 'Trạng thái món: available=còn món, unavailable=hết món',
    available BOOLEAN DEFAULT TRUE COMMENT 'Hiển thị trong menu hay không',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- 7. BẢNG RECIPE - Công thức món ăn (nguyên liệu cần dùng)
-- ================================
CREATE TABLE recipe (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT,
    ingredient_id INT,
    qty DECIMAL(10,3) NOT NULL COMMENT 'Số lượng nguyên liệu cần cho 1 phần món',
    FOREIGN KEY (menu_id) REFERENCES menu_item(id),
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- ================================
-- 8. BẢNG RESTAURANT_TABLE - Bàn ăn (với QR Code)
-- ================================
CREATE TABLE restaurant_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(10) UNIQUE NOT NULL,
    capacity INT NOT NULL DEFAULT 4 COMMENT 'Số chỗ ngồi tối đa',
    status ENUM('free','occupied') DEFAULT 'free',
    qr_token VARCHAR(100) UNIQUE NULL COMMENT 'Token QR code cho khách đặt món',
    qr_generated_at TIMESTAMP NULL COMMENT 'Thời gian tạo QR code',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================================
-- 9. BẢNG CUSTOMER_ORDER - Đơn hàng (từ hệ thống admin)
-- ================================
CREATE TABLE customer_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_count INT NOT NULL COMMENT 'Số lượng khách',
    waiter_id INT,
    cashier_id INT,
    order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_time DATETIME NULL,
    status ENUM('ordered','completed','cancelled') DEFAULT 'ordered',
    discount DECIMAL(14,2) DEFAULT 0,
    vat_rate DECIMAL(4,2) DEFAULT 0,
    subtotal DECIMAL(14,2) DEFAULT 0,
    total_amount DECIMAL(14,2) DEFAULT 0,
    note TEXT,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id),
    FOREIGN KEY (waiter_id) REFERENCES users(id),
    FOREIGN KEY (cashier_id) REFERENCES users(id)
);

-- ================================
-- 9B. BẢNG CUSTOMER_ORDERS - Đơn hàng từ khách (QR Code System)
-- ================================
CREATE TABLE customer_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL COMMENT 'Tên khách hàng',
    status ENUM('pending','confirmed','preparing','served','cancelled') DEFAULT 'pending',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id)
);

-- ================================
-- 9C. BẢNG CUSTOMER_ORDER_ITEMS - Chi tiết đơn hàng từ khách
-- ================================
CREATE TABLE customer_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_item(id)
);

-- ================================
-- 10. BẢNG ORDER_ITEM - Chi tiết đơn hàng
-- ================================
CREATE TABLE order_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
    subtotal DECIMAL(14,2) NOT NULL,
    status ENUM('ordered','preparing','served','cancelled') DEFAULT 'ordered',
    FOREIGN KEY (order_id) REFERENCES customer_order(id),
    FOREIGN KEY (menu_id) REFERENCES menu_item(id)
);

-- ================================
-- 11. BẢNG REVENUE - Doanh thu (tự động cập nhật khi thanh toán)
-- ================================
CREATE TABLE revenue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNIQUE NOT NULL,
    date DATE NOT NULL,
    total_amount DECIMAL(14,2) NOT NULL,
    discount DECIMAL(14,2) DEFAULT 0,
    vat_amount DECIMAL(14,2) DEFAULT 0,
    net_amount DECIMAL(14,2) NOT NULL,
    payment_method ENUM('cash','card','transfer') DEFAULT 'cash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_order(id)
);

-- ================================
-- 12. BẢNG INVENTORY_LOG - Lịch sử thay đổi tồn kho
-- ================================
CREATE TABLE inventory_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_id INT,
    qty_change DECIMAL(10,3) COMMENT 'Số dương: nhập, số âm: xuất',
    type ENUM('receipt','order','adjust') COMMENT 'receipt: nhập kho, order: xuất theo đơn hàng, adjust: điều chỉnh',
    related_id INT COMMENT 'ID phiếu nhập hoặc ID đơn hàng',
    qty_before DECIMAL(10,3),
    qty_after DECIMAL(10,3),
    note TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ================================
-- 13. BẢNG AUDIT_LOG - Nhật ký hệ thống
-- ================================
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    target VARCHAR(100),
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ================================
-- DỮ LIỆU MẪU
-- ================================

-- User mặc định (password: admin123)
INSERT INTO users (username, password, fullname, role, active) VALUES
('admin', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Administrator', 'admin', TRUE),
('manager', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Manager', 'manager', TRUE),
('waiter', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Waiter', 'user', TRUE);

-- Danh mục nguyên liệu mẫu
INSERT INTO category (code, name, description) VALUES
('CAT001', 'Thịt & Hải sản', 'Các loại thịt, hải sản tươi sống'),
('CAT002', 'Rau củ quả', 'Rau xanh, củ quả tươi'),
('CAT003', 'Gia vị', 'Các loại gia vị, nước sốt'),
('CAT004', 'Đồ khô', 'Mì, bún, phở, gạo'),
('CAT005', 'Đồ uống', 'Nước ngọt, bia, nước khoáng');

-- Bàn ăn mẫu
INSERT INTO restaurant_table (table_number, capacity, status) VALUES
('B01', 2, 'free'),
('B02', 4, 'free'),
('B03', 4, 'free'),
('B04', 6, 'free'),
('B05', 4, 'free'),
('B06', 2, 'free'),
('B07', 8, 'free'),
('B08', 4, 'free'),
('B09', 6, 'free'),
('B10', 4, 'free');

-- Nguyên liệu mẫu
INSERT INTO ingredient (code, name, category_id, unit, purchase_price, min_stock) VALUES
('ING001', 'Thịt bò', 1, 'kg', 250000, 5),
('ING002', 'Thịt heo', 1, 'kg', 150000, 5),
('ING003', 'Tôm', 1, 'kg', 200000, 3),
('ING004', 'Rau muống', 2, 'kg', 15000, 2),
('ING005', 'Cà chua', 2, 'kg', 20000, 2),
('ING006', 'Hành tây', 2, 'kg', 25000, 2),
('ING007', 'Nước mắm', 3, 'chai', 30000, 5),
('ING008', 'Dầu ăn', 3, 'lít', 40000, 3),
('ING009', 'Phở khô', 4, 'kg', 35000, 10),
('ING010', 'Gạo', 4, 'kg', 20000, 20);

-- Tồn kho ban đầu
INSERT INTO inventory_stock (ingredient_id, quantity) VALUES
(1, 10), (2, 10), (3, 5), (4, 5), (5, 5),
(6, 5), (7, 10), (8, 5), (9, 20), (10, 50);

-- Món ăn mẫu
INSERT INTO menu_item (code, name, category, price, description, status, available) VALUES
('MENU001', 'Phở bò', 'Món chính', 50000, 'Phở bò truyền thống', 'available', TRUE),
('MENU002', 'Cơm tấm', 'Món chính', 45000, 'Cơm tấm sườn bì chả', 'available', TRUE),
('MENU003', 'Bún chả', 'Món chính', 40000, 'Bún chả Hà Nội', 'available', TRUE),
('MENU004', 'Rau muống xào', 'Món phụ', 25000, 'Rau muống xào tỏi', 'available', TRUE),
('MENU005', 'Tôm rang muối', 'Món chính', 80000, 'Tôm rang muối ớt', 'available', TRUE),
('MENU006', 'Canh chua', 'Món canh', 35000, 'Canh chua cá', 'available', TRUE),
('MENU007', 'Gỏi cuốn', 'Khai vị', 30000, 'Gỏi cuốn tôm thịt', 'available', TRUE),
('MENU008', 'Nước ngọt', 'Đồ uống', 15000, 'Coca/Pepsi/Sprite', 'available', TRUE),
('MENU009', 'Trà đá', 'Đồ uống', 5000, 'Trà đá miễn phí', 'available', TRUE),
('MENU010', 'Cà phê sữa', 'Đồ uống', 20000, 'Cà phê sữa đá', 'available', TRUE);

-- Công thức món ăn (ví dụ Phở bò cần: thịt bò, phở khô, hành tây)
INSERT INTO recipe (menu_id, ingredient_id, qty) VALUES
(1, 1, 0.2),  -- Phở bò cần 0.2kg thịt bò
(1, 9, 0.15), -- Phở bò cần 0.15kg phở khô
(1, 6, 0.05), -- Phở bò cần 0.05kg hành tây
(2, 2, 0.15), -- Cơm tấm cần 0.15kg thịt heo
(2, 10, 0.3), -- Cơm tấm cần 0.3kg gạo
(3, 2, 0.2),  -- Bún chả cần 0.2kg thịt heo
(4, 4, 0.2),  -- Rau muống xào cần 0.2kg rau muống
(5, 3, 0.3);  -- Tôm rang muối cần 0.3kg tôm
