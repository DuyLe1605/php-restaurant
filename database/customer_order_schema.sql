-- Thêm bảng customer_order cho khách hàng đặt món (không cần đăng nhập)
-- Chạy sau khi đã tạo schema.sql

USE restaurant;

-- Đơn hàng khách (customer order - không cần đăng nhập)
CREATE TABLE IF NOT EXISTS customer_order (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100),
    customer_phone VARCHAR(20),
    order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','confirmed','cooking','ready','served','paid','cancelled') DEFAULT 'pending',
    total_amount DECIMAL(14,2) DEFAULT 0,
    note TEXT,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id),
    INDEX idx_status (status),
    INDEX idx_table (table_id),
    INDEX idx_order_time (order_time)
);

-- Chi tiết đơn hàng khách
CREATE TABLE IF NOT EXISTS customer_order_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    price DECIMAL(14,2) NOT NULL,
    note TEXT,
    FOREIGN KEY (order_id) REFERENCES customer_order(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu_item(id)
);

-- Thêm một số món ăn mẫu để test
INSERT INTO menu_item (code, name, price, description) VALUES
('M001', 'Phở Bò', 50000, 'Phở bò truyền thống với nước dùng hầm xương'),
('M002', 'Bún Chả', 45000, 'Bún chả Hà Nội với thịt nướng thơm ngon'),
('M003', 'Cơm Tấm', 40000, 'Cơm tấm sườn bì chả'),
('M004', 'Bánh Mì', 25000, 'Bánh mì thịt nguội pate'),
('M005', 'Gỏi Cuốn', 35000, 'Gỏi cuốn tôm thịt'),
('M006', 'Nem Rán', 30000, 'Nem rán giòn rụm'),
('M007', 'Canh Chua', 35000, 'Canh chua cá lóc'),
('M008', 'Cá Kho Tộ', 55000, 'Cá kho tộ đậm đà'),
('M009', 'Thịt Kho Tàu', 45000, 'Thịt kho tàu trứng'),
('M010', 'Rau Muống Xào', 20000, 'Rau muống xào tỏi')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Thêm một số nguyên liệu mẫu
INSERT INTO ingredient (code, name, category, unit, purchase_price, min_stock, description) VALUES
('NL001', 'Thịt Bò', 'Thịt', 'kg', 280000, 10, 'Thịt bò nạc'),
('NL002', 'Thịt Heo', 'Thịt', 'kg', 150000, 15, 'Thịt heo ba chỉ'),
('NL003', 'Tôm', 'Hải sản', 'kg', 200000, 5, 'Tôm sú tươi'),
('NL004', 'Cá', 'Hải sản', 'kg', 120000, 8, 'Cá lóc tươi'),
('NL005', 'Rau Muống', 'Rau', 'kg', 15000, 5, 'Rau muống tươi'),
('NL006', 'Gạo', 'Hạt', 'kg', 20000, 50, 'Gạo ST25'),
('NL007', 'Bánh Phở', 'Bột', 'kg', 25000, 20, 'Bánh phở tươi'),
('NL008', 'Gia Vị', 'Khác', 'gói', 50000, 10, 'Gia vị tổng hợp')
ON DUPLICATE KEY UPDATE name=VALUES(name);
