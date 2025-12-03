-- Thêm cột payment_time vào bảng customer_orders
ALTER TABLE customer_orders 
ADD COLUMN IF NOT EXISTS payment_time DATETIME NULL COMMENT 'Thời gian thanh toán' 
AFTER updated_at;

-- Tạo bảng revenue để lưu doanh thu (nếu chưa có)
CREATE TABLE IF NOT EXISTS revenue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATETIME NOT NULL,
    created_by INT NULL COMMENT 'User ID người tạo',
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_orders(id),
    FOREIGN KEY (created_by) REFERENCES user(id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cập nhật trạng thái 'paid' cho những đơn đã completed
UPDATE customer_orders 
SET status = 'paid' 
WHERE status = 'completed';

SELECT 'Đã thêm cột payment_time và tạo bảng revenue' as message;
