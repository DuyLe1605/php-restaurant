-- Restaurant Management System Database
-- Tạo database nếu chưa có
CREATE DATABASE IF NOT EXISTS restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

-- Bảng user với role đơn giản
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    role ENUM('admin','manager','user') NOT NULL,
    active BOOLEAN DEFAULT TRUE
);

-- Danh mục nguyên liệu
CREATE TABLE ingredient (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    unit VARCHAR(20),
    purchase_price DECIMAL(14,2),
    min_stock INT DEFAULT 0,
    description TEXT,
    main_supplier VARCHAR(100)
);

-- Danh mục món ăn
CREATE TABLE menu_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    description TEXT
);

-- Công thức món ăn
CREATE TABLE recipe (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_id INT,
    ingredient_id INT,
    qty DECIMAL(10,3) NOT NULL,
    FOREIGN KEY (menu_id) REFERENCES menu_item(id),
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Tồn kho hiện tại
CREATE TABLE inventory_stock (
    ingredient_id INT PRIMARY KEY,
    quantity DECIMAL(10,3) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Phiếu nhập kho
CREATE TABLE inventory_receipt (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_by INT,
    supplier VARCHAR(100),
    receipt_date DATE,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventory_receipt_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receipt_id INT,
    ingredient_id INT,
    qty INT,
    unit_price DECIMAL(14,2),
    FOREIGN KEY (receipt_id) REFERENCES inventory_receipt(id),
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Phiếu xuất kho/thao tác kho
CREATE TABLE inventory_issue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    created_by INT,
    issue_type ENUM('sale','manual','waste') DEFAULT 'sale',
    issue_date DATE,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventory_issue_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    issue_id INT,
    ingredient_id INT,
    qty INT,
    FOREIGN KEY (issue_id) REFERENCES inventory_issue(id),
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Nhật ký kho
CREATE TABLE inventory_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_id INT,
    qty_change INT,
    type ENUM('receipt','issue','adjust','expire'),
    related_id INT,
    note TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Bảng bàn ăn (cập nhật với QR code)
CREATE TABLE restaurant_table (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(10) NOT NULL,
    capacity INT DEFAULT 4,
    status ENUM('free','occupied') DEFAULT 'free',
    qr_token VARCHAR(50) UNIQUE,
    qr_generated_at TIMESTAMP NULL,
    qr_regenerate_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_qr_token (qr_token)
);

-- Đơn bán hàng
CREATE TABLE sale_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT,
    waiter_id INT,
    cashier_id INT,
    order_time DATETIME,
    status ENUM('open','served','paid','cancel') DEFAULT 'open',
    discount DECIMAL(14,2),
    vat_rate DECIMAL(4,2),
    total_amount DECIMAL(14,2),
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id)
);

CREATE TABLE sale_order_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_order_id INT,
    menu_id INT,
    qty INT,
    price DECIMAL(14,2),
    status ENUM('ordered','cooked','served','canceled') DEFAULT 'ordered',
    FOREIGN KEY (sale_order_id) REFERENCES sale_order(id),
    FOREIGN KEY (menu_id) REFERENCES menu_item(id)
);

-- Chi phí khác
CREATE TABLE expense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    category ENUM('rent','utilities','salary','supplies','marketing','maintenance','other') NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    description TEXT,
    receipt_file VARCHAR(255),
    created_by INT,
    expense_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Điều chỉnh/kho kiểm kê
CREATE TABLE stock_adjustment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ingredient_id INT,
    old_qty INT,
    new_qty INT,
    adjust_date DATE,
    reason VARCHAR(100),
    note TEXT,
    adjusted_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);

-- Nhật ký thao tác hệ thống (audit)
CREATE TABLE audit_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    target VARCHAR(100),
    detail TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert dữ liệu mẫu
-- User mặc định (password: admin123)
-- Hash tạo bằng: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, fullname, role, active) VALUES
('admin', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Administrator', 'admin', TRUE),
('manager', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'Manager', 'manager', TRUE),
('user', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'User', 'user', TRUE);

-- ================================
-- BẢNG CUSTOMER ORDERS (QR Order System)
-- ================================

-- Đơn hàng từ khách quét QR
CREATE TABLE customer_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    status ENUM('pending', 'confirmed', 'cooking', 'served', 'completed', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(14,2) DEFAULT 0,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id),
    INDEX idx_table (table_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Chi tiết món ăn trong đơn
CREATE TABLE customer_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(14,2) NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_item(id),
    INDEX idx_order (order_id),
    INDEX idx_menu_item (menu_item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- DỮ LIỆU MẪU
-- ================================

-- Bàn ăn mẫu với QR token
INSERT INTO restaurant_table (table_number, capacity, status) VALUES
('B01', 4, 'free'),
('B02', 4, 'free'),
('B03', 6, 'free'),
('B04', 4, 'free'),
('B05', 2, 'free'),
('B06', 4, 'free'),
('B07', 6, 'free'),
('B08', 4, 'free'),
('B09', 8, 'free'),
('B10', 4, 'free');

-- Tạo QR token cho các bàn
UPDATE restaurant_table 
SET qr_token = CONCAT('TABLE-', UPPER(SUBSTR(MD5(CONCAT(id, RAND())), 1, 16))),
    qr_generated_at = NOW()
WHERE qr_token IS NULL;

-- Món ăn mẫu
INSERT IGNORE INTO menu_item (code, name, price, description) VALUES
('M001', 'Phở Bò', 50000, 'Phở bò truyền thống với nước dùng hầm xương'),
('M002', 'Bún Chả', 45000, 'Bún chả Hà Nội với thịt nướng thơm ngon'),
('M003', 'Cơm Tấm', 40000, 'Cơm tấm sườn bì chả'),
('M004', 'Bánh Mì', 25000, 'Bánh mì thịt nguội pate'),
('M005', 'Gỏi Cuốn', 35000, 'Gỏi cuốn tôm thịt'),
('M006', 'Nem Rán', 30000, 'Nem rán giòn rụm'),
('M007', 'Canh Chua', 35000, 'Canh chua cá lóc'),
('M008', 'Cá Kho Tộ', 55000, 'Cá kho tộ đậm đà'),
('M009', 'Thịt Kho Tàu', 45000, 'Thịt kho tàu trứng'),
('M010', 'Rau Muống Xào', 20000, 'Rau muống xào tỏi'),
('M011', 'Trà Đá', 5000, 'Trà đá mát lạnh'),
('M012', 'Nước Ngọt', 15000, 'Coca, Pepsi, 7Up'),
('M013', 'Bia Tiger', 20000, 'Bia Tiger lon');
