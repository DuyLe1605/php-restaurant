-- ================================
-- Migration: Fix Schema Issues
-- Mục đích: Sửa lỗi schema để đồng bộ với code hiện tại
-- Ngày: 2025-12-03
-- ================================

USE restaurant;

-- ================================
-- 1. Sửa bảng MENU_ITEM
-- ================================

-- Thêm cột category nếu chưa có
ALTER TABLE menu_item 
ADD COLUMN IF NOT EXISTS category VARCHAR(100) NULL COMMENT 'Danh mục món ăn (tùy chọn)' AFTER name;

-- Thêm cột status nếu chưa có
ALTER TABLE menu_item 
ADD COLUMN IF NOT EXISTS status ENUM('available','unavailable') DEFAULT 'available' 
COMMENT 'Trạng thái món: available=còn món, unavailable=hết món' AFTER image;

-- Đảm bảo cột available tồn tại với đúng kiểu
ALTER TABLE menu_item 
MODIFY COLUMN available BOOLEAN DEFAULT TRUE COMMENT 'Hiển thị trong menu hay không';

-- Cập nhật status dựa trên available (chỉ chạy 1 lần)
UPDATE menu_item SET status = 'available' WHERE available = TRUE AND status IS NULL;
UPDATE menu_item SET status = 'unavailable' WHERE available = FALSE AND status IS NULL;

-- ================================
-- 2. Sửa bảng RESTAURANT_TABLE (thêm QR code support)
-- ================================

-- Thêm cột qr_token nếu chưa có
ALTER TABLE restaurant_table 
ADD COLUMN IF NOT EXISTS qr_token VARCHAR(100) UNIQUE NULL COMMENT 'Token QR code cho khách đặt món' AFTER status;

-- Thêm cột qr_generated_at nếu chưa có
ALTER TABLE restaurant_table 
ADD COLUMN IF NOT EXISTS qr_generated_at TIMESTAMP NULL COMMENT 'Thời gian tạo QR code' AFTER qr_token;

-- ================================
-- 3. Tạo bảng CUSTOMER_ORDERS (đơn hàng từ QR code)
-- ================================

CREATE TABLE IF NOT EXISTS customer_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL COMMENT 'Tên khách hàng',
    status ENUM('pending','confirmed','preparing','served','cancelled') DEFAULT 'pending',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 4. Tạo bảng CUSTOMER_ORDER_ITEMS (chi tiết đơn từ QR)
-- ================================

CREATE TABLE IF NOT EXISTS customer_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(14,2) NOT NULL COMMENT 'Giá tại thời điểm đặt',
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_item(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================
-- 5. Cập nhật dữ liệu mẫu cho menu_item
-- ================================

-- Thêm category cho các món hiện có (nếu chưa có)
UPDATE menu_item SET category = 'Món chính' WHERE code IN ('MENU001', 'MENU002', 'MENU003', 'MENU005') AND category IS NULL;
UPDATE menu_item SET category = 'Món phụ' WHERE code = 'MENU004' AND category IS NULL;

-- Thêm thêm món mẫu nếu chưa có
INSERT IGNORE INTO menu_item (code, name, category, price, description, status, available) VALUES
('MENU006', 'Canh chua', 'Món canh', 35000, 'Canh chua cá', 'available', TRUE),
('MENU007', 'Gỏi cuốn', 'Khai vị', 30000, 'Gỏi cuốn tôm thịt', 'available', TRUE),
('MENU008', 'Nước ngọt', 'Đồ uống', 15000, 'Coca/Pepsi/Sprite', 'available', TRUE),
('MENU009', 'Trà đá', 'Đồ uống', 5000, 'Trà đá miễn phí', 'available', TRUE),
('MENU010', 'Cà phê sữa', 'Đồ uống', 20000, 'Cà phê sữa đá', 'available', TRUE);

-- ================================
-- 6. Tạo QR token cho các bàn (nếu chưa có)
-- ================================

UPDATE restaurant_table 
SET qr_token = CONCAT('QR', LPAD(id, 4, '0'), '_', MD5(CONCAT(table_number, NOW()))),
    qr_generated_at = NOW()
WHERE qr_token IS NULL;

-- ================================
-- HOÀN THÀNH
-- ================================

SELECT 'Migration completed successfully!' as status;

-- Kiểm tra kết quả
SELECT 'menu_item' as table_name, COUNT(*) as total_records FROM menu_item
UNION ALL
SELECT 'restaurant_table', COUNT(*) FROM restaurant_table
UNION ALL
SELECT 'customer_orders', COUNT(*) FROM customer_orders
UNION ALL
SELECT 'customer_order_items', COUNT(*) FROM customer_order_items;
