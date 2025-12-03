-- Migration: Add QR Code support for tables
-- Date: 2025-11-26

USE restaurant;

-- Thêm cột qr_code và qr_token vào bảng restaurant_table
ALTER TABLE restaurant_table 
ADD COLUMN qr_token VARCHAR(100) UNIQUE COMMENT 'Token để tạo QR code và xác định bàn',
ADD COLUMN qr_generated_at TIMESTAMP NULL COMMENT 'Thời gian tạo/regenerate QR code',
ADD COLUMN qr_regenerate_count INT DEFAULT 0 COMMENT 'Số lần regenerate QR code';

-- Tạo unique token cho các bàn hiện có
UPDATE restaurant_table 
SET qr_token = CONCAT('TABLE-', UPPER(SUBSTRING(MD5(CONCAT(id, table_number, NOW())), 1, 16))),
    qr_generated_at = NOW(),
    qr_regenerate_count = 0
WHERE qr_token IS NULL;

-- Index để tìm kiếm nhanh
CREATE INDEX idx_qr_token ON restaurant_table(qr_token);

-- Tạo bảng customer_session để lưu thông tin khách khi scan QR
CREATE TABLE IF NOT EXISTS customer_session (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    session_token VARCHAR(100) UNIQUE NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ended_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id),
    INDEX idx_session_token (session_token),
    INDEX idx_table_active (table_id, is_active)
) COMMENT 'Session của khách hàng khi scan QR code';

-- Cập nhật customer_order để link với customer_session (optional)
ALTER TABLE customer_order 
ADD COLUMN customer_session_id INT NULL COMMENT 'Link đến session khi đặt qua QR code',
ADD CONSTRAINT fk_customer_session 
    FOREIGN KEY (customer_session_id) REFERENCES customer_session(id);

COMMIT;
