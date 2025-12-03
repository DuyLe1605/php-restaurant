-- Migration: Add inventory_stock table if not exists
USE restaurant;

-- Tạo bảng inventory_stock nếu chưa có
CREATE TABLE IF NOT EXISTS inventory_stock (
    ingredient_id INT PRIMARY KEY,
    quantity DECIMAL(10,3) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE CASCADE
);

-- Cập nhật expense table
ALTER TABLE expense 
MODIFY COLUMN category ENUM('rent','utilities','salary','supplies','marketing','maintenance','other') DEFAULT 'other',
MODIFY COLUMN date DATE NOT NULL,
ADD COLUMN IF NOT EXISTS receipt_file VARCHAR(255) AFTER description,
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER expense_date;

-- Thêm foreign key cho created_by nếu chưa có
-- ALTER TABLE expense ADD FOREIGN KEY (created_by) REFERENCES users(id);

-- Insert inventory_stock cho các ingredient hiện có (nếu chưa có)
INSERT IGNORE INTO inventory_stock (ingredient_id, quantity)
SELECT id, 0 FROM ingredient;
