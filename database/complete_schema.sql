-- =====================================
-- RESTAURANT MANAGEMENT SYSTEM DATABASE
-- Complete Schema - Version 3.0
-- Ngày: 2025-12-03
-- =====================================

-- Xóa database cũ nếu tồn tại
DROP DATABASE IF EXISTS restaurant;

-- Tạo database mới
CREATE DATABASE restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

-- ================================
-- 1. BẢNG USERS - Quản lý người dùng (Admin/Manager/Staff)
-- ================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL COMMENT 'Mật khẩu đã mã hóa bằng bcrypt',
    fullname VARCHAR(100),
    role ENUM('admin','manager','user') NOT NULL DEFAULT 'user',
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 2. BẢNG CATEGORY - Danh mục nguyên liệu
-- ================================
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 3. BẢNG INGREDIENT - Nguyên liệu
-- ================================
CREATE TABLE ingredient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    unit VARCHAR(20) COMMENT 'Đơn vị: kg, lít, chai, gói, v.v.',
    purchase_price DECIMAL(14,2) DEFAULT 0 COMMENT 'Giá mua vào',
    min_stock DECIMAL(10,3) DEFAULT 0 COMMENT 'Mức tồn kho cảnh báo',
    description TEXT,
    main_supplier VARCHAR(100) COMMENT 'Nhà cung cấp chính',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE RESTRICT,
    INDEX idx_code (code),
    INDEX idx_name (name),
    INDEX idx_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 4. BẢNG INVENTORY_STOCK - Tồn kho hiện tại
-- ================================
CREATE TABLE inventory_stock (
    ingredient_id INT PRIMARY KEY,
    quantity DECIMAL(10,3) DEFAULT 0 COMMENT 'Số lượng hiện tại',
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 5. BẢNG INVENTORY_RECEIPT - Phiếu nhập kho
-- ================================
CREATE TABLE inventory_receipt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_by INT COMMENT 'User tạo phiếu',
    supplier VARCHAR(100),
    receipt_date DATE COMMENT 'Ngày nhập kho',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_receipt_date (receipt_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE inventory_receipt_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    qty DECIMAL(10,3) NOT NULL,
    unit_price DECIMAL(14,2) NOT NULL,
    FOREIGN KEY (receipt_id) REFERENCES inventory_receipt(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE RESTRICT,
    INDEX idx_receipt (receipt_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 6. BẢNG MENU_ITEM - Món ăn trong thực đơn
-- ================================
CREATE TABLE menu_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NULL COMMENT 'Danh mục món: Món chính, Món phụ, Đồ uống, Khai vị, v.v.',
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá bán',
    description TEXT,
    image VARCHAR(255) COMMENT 'Đường dẫn hình ảnh món ăn',
    status ENUM('available','unavailable') DEFAULT 'available' COMMENT 'available=Còn món, unavailable=Hết món',
    available BOOLEAN DEFAULT TRUE COMMENT 'Hiển thị trong menu hay không',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_name (name),
    INDEX idx_category (category),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 7. BẢNG RECIPE - Công thức món ăn (nguyên liệu cần dùng)
-- ================================
CREATE TABLE recipe (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    qty DECIMAL(10,3) NOT NULL COMMENT 'Số lượng nguyên liệu cần cho 1 phần món',
    FOREIGN KEY (menu_id) REFERENCES menu_item(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE RESTRICT,
    UNIQUE KEY unique_recipe (menu_id, ingredient_id),
    INDEX idx_menu (menu_id),
    INDEX idx_ingredient (ingredient_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
    qr_regenerate_count INT DEFAULT 0 COMMENT 'Số lần tạo lại QR code',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_table_number (table_number),
    INDEX idx_status (status),
    INDEX idx_qr_token (qr_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 9A. BẢNG CUSTOMER_ORDER - Đơn hàng hệ thống (Admin tạo)
-- ================================
CREATE TABLE customer_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_count INT NOT NULL COMMENT 'Số lượng khách',
    waiter_id INT COMMENT 'Nhân viên phục vụ',
    cashier_id INT COMMENT 'Thu ngân',
    order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    payment_time DATETIME NULL,
    status ENUM('ordered','completed','cancelled') DEFAULT 'ordered',
    discount DECIMAL(14,2) DEFAULT 0,
    vat_rate DECIMAL(4,2) DEFAULT 0,
    subtotal DECIMAL(14,2) DEFAULT 0,
    total_amount DECIMAL(14,2) DEFAULT 0,
    note TEXT,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id) ON DELETE RESTRICT,
    FOREIGN KEY (waiter_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_table (table_id),
    INDEX idx_status (status),
    INDEX idx_order_time (order_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 9B. BẢNG CUSTOMER_ORDERS - Đơn hàng từ khách (QR Code System)
-- ================================
CREATE TABLE customer_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL COMMENT 'Tên khách hàng',
    status ENUM('pending','confirmed','preparing','served','cancelled') DEFAULT 'pending',
    total_amount DECIMAL(14,2) DEFAULT 0 COMMENT 'Tổng tiền đơn hàng',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id) ON DELETE RESTRICT,
    INDEX idx_table (table_id),
    INDEX idx_status (status),
    INDEX idx_customer_name (customer_name),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 9C. BẢNG CUSTOMER_ORDER_ITEMS - Chi tiết đơn hàng từ khách (QR)
-- ================================
CREATE TABLE customer_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
    note TEXT COMMENT 'Ghi chú riêng cho món (ví dụ: không cay, ít đường)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_item(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id),
    INDEX idx_menu_item (menu_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 10. BẢNG ORDER_ITEM - Chi tiết đơn hàng hệ thống (Admin)
-- ================================
CREATE TABLE order_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL,
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
    subtotal DECIMAL(14,2) NOT NULL,
    status ENUM('ordered','preparing','served','cancelled') DEFAULT 'ordered',
    FOREIGN KEY (order_id) REFERENCES customer_order(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu_item(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 11. BẢNG REVENUE - Doanh thu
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
    FOREIGN KEY (order_id) REFERENCES customer_order(id) ON DELETE RESTRICT,
    INDEX idx_date (date),
    INDEX idx_payment_method (payment_method)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 12. BẢNG INVENTORY_LOG - Lịch sử thay đổi tồn kho
-- ================================
CREATE TABLE inventory_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_id INT NOT NULL,
    qty_change DECIMAL(10,3) NOT NULL COMMENT 'Số dương: nhập, số âm: xuất',
    type ENUM('receipt','order','adjust') NOT NULL COMMENT 'receipt: nhập kho, order: xuất theo đơn, adjust: điều chỉnh',
    related_id INT NULL COMMENT 'ID phiếu nhập hoặc ID đơn hàng',
    qty_before DECIMAL(10,3) NOT NULL,
    qty_after DECIMAL(10,3) NOT NULL,
    note TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_ingredient (ingredient_id),
    INDEX idx_type (type),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 13. BẢNG AUDIT_LOG - Nhật ký hệ thống
-- ================================
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) COMMENT 'Hành động: login, create, update, delete, v.v.',
    target VARCHAR(100) COMMENT 'Đối tượng: user, order, menu_item, v.v.',
    target_id INT NULL COMMENT 'ID của đối tượng',
    detail TEXT COMMENT 'Chi tiết thay đổi (JSON)',
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================
-- DỮ LIỆU MẪU (SAMPLE DATA)
-- =====================================

-- User mặc định (password: admin123)
-- Password được hash bằng: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, fullname, role, active) VALUES
('admin', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Administrator', 'admin', TRUE),
('manager', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Manager', 'manager', TRUE),
('waiter', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Waiter', 'user', TRUE),
('cashier', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Cashier', 'user', TRUE);

-- Danh mục nguyên liệu
INSERT INTO category (code, name, description) VALUES
('CAT001', 'Thịt & Hải sản', 'Các loại thịt, hải sản tươi sống'),
('CAT002', 'Rau củ quả', 'Rau xanh, củ quả tươi'),
('CAT003', 'Gia vị', 'Các loại gia vị, nước sốt'),
('CAT004', 'Đồ khô', 'Mì, bún, phở, gạo'),
('CAT005', 'Đồ uống', 'Nước ngọt, bia, nước khoáng');

-- Nguyên liệu mẫu
INSERT INTO ingredient (code, name, category_id, unit, purchase_price, min_stock, description, main_supplier) VALUES
('ING001', 'Thịt bò', 1, 'kg', 250000, 5, 'Thịt bò tươi', 'Chợ Bến Thành'),
('ING002', 'Thịt heo', 1, 'kg', 150000, 5, 'Thịt heo ba chỉ', 'Chợ Bến Thành'),
('ING003', 'Tôm', 1, 'kg', 200000, 3, 'Tôm sú tươi', 'Chợ Hải sản'),
('ING004', 'Rau muống', 2, 'kg', 15000, 2, 'Rau muống xanh', 'Chợ Đầm Sen'),
('ING005', 'Cà chua', 2, 'kg', 20000, 2, 'Cà chua bi', 'Chợ Đầm Sen'),
('ING006', 'Hành tây', 2, 'kg', 25000, 2, 'Hành tây tím', 'Chợ Đầm Sen'),
('ING007', 'Nước mắm', 3, 'chai', 30000, 5, 'Nước mắm Phú Quốc', 'Siêu thị'),
('ING008', 'Dầu ăn', 3, 'lít', 40000, 3, 'Dầu ăn Neptune', 'Siêu thị'),
('ING009', 'Phở khô', 4, 'kg', 35000, 10, 'Phở khô Hà Nội', 'Siêu thị'),
('ING010', 'Gạo', 4, 'kg', 20000, 20, 'Gạo ST25', 'Siêu thị'),
('ING011', 'Coca Cola', 5, 'lon', 8000, 50, 'Coca Cola 330ml', 'Đại lý'),
('ING012', 'Bia Sài Gòn', 5, 'lon', 10000, 50, 'Bia Sài Gòn 330ml', 'Đại lý');

-- Tồn kho ban đầu
INSERT INTO inventory_stock (ingredient_id, quantity) VALUES
(1, 10.0), (2, 10.0), (3, 5.0), (4, 5.0), (5, 5.0),
(6, 5.0), (7, 10.0), (8, 5.0), (9, 20.0), (10, 50.0),
(11, 100.0), (12, 100.0);

-- Món ăn mẫu
INSERT INTO menu_item (code, name, category, price, description, status, available) VALUES
('MENU001', 'Phở bò', 'Món chính', 50000, 'Phở bò truyền thống Hà Nội', 'available', TRUE),
('MENU002', 'Cơm tấm', 'Món chính', 45000, 'Cơm tấm sườn bì chả', 'available', TRUE),
('MENU003', 'Bún chả', 'Món chính', 40000, 'Bún chả Hà Nội', 'available', TRUE),
('MENU004', 'Rau muống xào', 'Món phụ', 25000, 'Rau muống xào tỏi', 'available', TRUE),
('MENU005', 'Tôm rang muối', 'Món chính', 80000, 'Tôm rang muối ớt', 'available', TRUE),
('MENU006', 'Canh chua', 'Món canh', 35000, 'Canh chua cá lóc', 'available', TRUE),
('MENU007', 'Gỏi cuốn', 'Khai vị', 30000, 'Gỏi cuốn tôm thịt (2 cuốn)', 'available', TRUE),
('MENU008', 'Nước ngọt', 'Đồ uống', 15000, 'Coca/Pepsi/Sprite', 'available', TRUE),
('MENU009', 'Trà đá', 'Đồ uống', 5000, 'Trà đá miễn phí', 'available', TRUE),
('MENU010', 'Cà phê sữa', 'Đồ uống', 20000, 'Cà phê sữa đá', 'available', TRUE),
('MENU011', 'Bia Sài Gòn', 'Đồ uống', 15000, 'Bia Sài Gòn 330ml', 'available', TRUE),
('MENU012', 'Mì Quảng', 'Món chính', 45000, 'Mì Quảng tôm thịt', 'available', TRUE);

-- Công thức món ăn (ví dụ: Phở bò cần thịt bò, phở khô, hành tây)
INSERT INTO recipe (menu_id, ingredient_id, qty) VALUES
-- Phở bò (MENU001)
(1, 1, 0.2),   -- 0.2kg thịt bò
(1, 9, 0.15),  -- 0.15kg phở khô
(1, 6, 0.05),  -- 0.05kg hành tây

-- Cơm tấm (MENU002)
(2, 2, 0.15),  -- 0.15kg thịt heo
(2, 10, 0.3),  -- 0.3kg gạo

-- Bún chả (MENU003)
(3, 2, 0.2),   -- 0.2kg thịt heo

-- Rau muống xào (MENU004)
(4, 4, 0.2),   -- 0.2kg rau muống
(4, 8, 0.02),  -- 0.02 lít dầu ăn

-- Tôm rang muối (MENU005)
(5, 3, 0.3),   -- 0.3kg tôm
(5, 8, 0.03),  -- 0.03 lít dầu ăn

-- Nước ngọt (MENU008)
(8, 11, 1),    -- 1 lon Coca

-- Bia Sài Gòn (MENU011)
(11, 12, 1);   -- 1 lon bia

-- Bàn ăn mẫu (tự động tạo QR code)
INSERT INTO restaurant_table (table_number, capacity, status, qr_token, qr_generated_at) VALUES
('B01', 2, 'free', CONCAT('QR0001_', MD5(CONCAT('B01', NOW()))), NOW()),
('B02', 4, 'free', CONCAT('QR0002_', MD5(CONCAT('B02', NOW()))), NOW()),
('B03', 4, 'free', CONCAT('QR0003_', MD5(CONCAT('B03', NOW()))), NOW()),
('B04', 6, 'free', CONCAT('QR0004_', MD5(CONCAT('B04', NOW()))), NOW()),
('B05', 4, 'free', CONCAT('QR0005_', MD5(CONCAT('B05', NOW()))), NOW()),
('B06', 2, 'free', CONCAT('QR0006_', MD5(CONCAT('B06', NOW()))), NOW()),
('B07', 8, 'free', CONCAT('QR0007_', MD5(CONCAT('B07', NOW()))), NOW()),
('B08', 4, 'free', CONCAT('QR0008_', MD5(CONCAT('B08', NOW()))), NOW()),
('B09', 6, 'free', CONCAT('QR0009_', MD5(CONCAT('B09', NOW()))), NOW()),
('B10', 4, 'free', CONCAT('QR0010_', MD5(CONCAT('B10', NOW()))), NOW());

-- =====================================
-- HOÀN THÀNH
-- =====================================

-- Kiểm tra kết quả
SELECT 'Database created successfully!' as status;

SELECT 
    'users' as table_name, COUNT(*) as total_records FROM users
UNION ALL SELECT 'category', COUNT(*) FROM category
UNION ALL SELECT 'ingredient', COUNT(*) FROM ingredient
UNION ALL SELECT 'inventory_stock', COUNT(*) FROM inventory_stock
UNION ALL SELECT 'menu_item', COUNT(*) FROM menu_item
UNION ALL SELECT 'recipe', COUNT(*) FROM recipe
UNION ALL SELECT 'restaurant_table', COUNT(*) FROM restaurant_table
UNION ALL SELECT 'customer_orders', COUNT(*) FROM customer_orders
UNION ALL SELECT 'customer_order_items', COUNT(*) FROM customer_order_items;

-- Hiển thị thông tin đăng nhập
SELECT 
    '=== THÔNG TIN ĐĂNG NHẬP ===' as info,
    '' as blank1,
    'Username: admin' as line1,
    'Password: admin123' as line2,
    '' as blank2,
    'Username: manager' as line3,
    'Password: admin123' as line4,
    '' as blank3,
    'URL: http://localhost/restaurant/admin/login' as line5;
