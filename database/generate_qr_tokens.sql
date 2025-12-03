-- Script: Generate QR Tokens cho các bàn
-- Chạy script này để tạo QR token cho tất cả các bàn chưa có

USE restaurant;

-- 1. Tạo QR token cho các bàn chưa có
UPDATE restaurant_table 
SET 
    qr_token = CONCAT('TABLE-', UPPER(SUBSTR(MD5(CONCAT(id, RAND(), NOW())), 1, 16))),
    qr_generated_at = NOW()
WHERE qr_token IS NULL OR qr_token = '' OR LENGTH(qr_token) < 10;

-- 2. Hiển thị kết quả
SELECT 
    id,
    table_number,
    capacity,
    status,
    qr_token,
    CONCAT('http://localhost/restaurant/customer-order/scan/', qr_token) as qr_url
FROM restaurant_table
ORDER BY table_number;

-- 3. Đếm số bàn đã có QR
SELECT 
    COUNT(*) as total_tables,
    SUM(CASE WHEN qr_token IS NOT NULL AND qr_token != '' THEN 1 ELSE 0 END) as tables_with_qr,
    SUM(CASE WHEN qr_token IS NULL OR qr_token = '' THEN 1 ELSE 0 END) as tables_without_qr
FROM restaurant_table;

-- 4. Export QR URLs for printing (optional)
-- SELECT 
--     table_number as 'Bàn số',
--     CONCAT('http://localhost/restaurant/customer-order/scan/', qr_token) as 'QR URL'
-- FROM restaurant_table
-- WHERE qr_token IS NOT NULL
-- ORDER BY table_number;
