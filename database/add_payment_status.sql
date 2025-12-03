-- Add payment_time and payment_method columns to customer_orders table

USE restaurant;

-- Thêm cột payment_time nếu chưa có
ALTER TABLE customer_orders 
ADD COLUMN IF NOT EXISTS payment_time TIMESTAMP NULL DEFAULT NULL AFTER updated_at;

-- Thêm cột payment_method nếu chưa có (cash, card, etc.)
ALTER TABLE customer_orders 
ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) NULL DEFAULT NULL AFTER payment_time;

-- Thêm index cho payment_time để truy vấn nhanh hơn
ALTER TABLE customer_orders 
ADD INDEX IF NOT EXISTS idx_payment_time (payment_time);

SELECT '✅ Added payment_time and payment_method columns successfully!' as status;
