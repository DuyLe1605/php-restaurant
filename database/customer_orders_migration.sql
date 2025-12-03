-- Migration: Customer Orders với JWT Authentication
-- Cấu trúc đơn giản cho đơn hàng khách hàng scan QR
-- Chạy file này để tạo/cập nhật bảng

USE restaurant;

-- Bảng customer_orders (đơn hàng từ khách quét QR)
CREATE TABLE IF NOT EXISTS customer_orders (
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

-- Bảng customer_order_items (chi tiết món ăn trong đơn)
CREATE TABLE IF NOT EXISTS customer_order_items (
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

-- Xóa bảng customer_session cũ nếu có (không dùng nữa vì chuyển sang JWT)
-- DROP TABLE IF EXISTS customer_session;

-- Trigger: Tự động tính tổng tiền khi insert/update order items
DELIMITER $$

DROP TRIGGER IF EXISTS calculate_order_total_insert$$
CREATE TRIGGER calculate_order_total_insert
AFTER INSERT ON customer_order_items
FOR EACH ROW
BEGIN
    UPDATE customer_orders 
    SET total_amount = (
        SELECT SUM(quantity * price) 
        FROM customer_order_items 
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END$$

DROP TRIGGER IF EXISTS calculate_order_total_update$$
CREATE TRIGGER calculate_order_total_update
AFTER UPDATE ON customer_order_items
FOR EACH ROW
BEGIN
    UPDATE customer_orders 
    SET total_amount = (
        SELECT SUM(quantity * price) 
        FROM customer_order_items 
        WHERE order_id = NEW.order_id
    )
    WHERE id = NEW.order_id;
END$$

DROP TRIGGER IF EXISTS calculate_order_total_delete$$
CREATE TRIGGER calculate_order_total_delete
AFTER DELETE ON customer_order_items
FOR EACH ROW
BEGIN
    UPDATE customer_orders 
    SET total_amount = (
        SELECT COALESCE(SUM(quantity * price), 0) 
        FROM customer_order_items 
        WHERE order_id = OLD.order_id
    )
    WHERE id = OLD.order_id;
END$$

DELIMITER ;

-- Thêm dữ liệu mẫu menu (nếu chưa có)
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

SELECT '✅ Migration completed successfully!' as status;
SELECT 'Đã tạo bảng customer_orders và customer_order_items' as message;
SELECT COUNT(*) as total_menu_items FROM menu_item;
