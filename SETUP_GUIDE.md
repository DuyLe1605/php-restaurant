# 🎯 Hướng Dẫn Setup Từ Đầu

## 📦 Cài Đặt Database Hoàn Chỉnh

### Option 1: Setup Từ Schema Tổng (Khuyến Nghị)

Chạy file schema chính để tạo TẤT CẢ bảng cùng lúc:

```bash
mysql -u root -p < database/schema.sql
```

Hoặc import qua phpMyAdmin:

1. Mở phpMyAdmin
2. Tạo database `restaurant` (nếu chưa có)
3. Import file: `database/schema.sql`

**File này bao gồm:**

-   ✅ Tất cả bảng cơ bản (users, ingredient, menu_item, recipe, etc.)
-   ✅ Bảng `restaurant_table` với QR code support
-   ✅ Bảng `customer_orders` và `customer_order_items`
-   ✅ User mặc định (admin/admin123)
-   ✅ 10 bàn ăn với QR token tự động
-   ✅ 13 món ăn mẫu

### Option 2: Setup Từng Bước

Nếu đã có database cũ, chạy migration để thêm bảng mới:

```bash
# 1. Chạy migration cơ bản (nếu chưa có)
mysql -u root -p restaurant < database/schema.sql

# 2. Chạy migration customer orders
mysql -u root -p restaurant < database/customer_orders_migration.sql

# 3. Tạo QR tokens cho bàn
mysql -u root -p restaurant < database/generate_qr_tokens.sql
```

### Option 3: Qua Browser (Dễ Nhất)

Truy cập: `http://localhost/restaurant/run_migration.php`

Script này sẽ tự động:

-   ✅ Tạo bảng `customer_orders`
-   ✅ Tạo bảng `customer_order_items`
-   ✅ Tạo triggers
-   ✅ Thêm dữ liệu mẫu menu
-   ✅ Tạo QR tokens cho bàn

## 🔧 Các Thay Đổi Đã Cập Nhật

### 1. File `database/schema.sql` - Schema Tổng

**Đã cập nhật với:**

-   Bảng `restaurant_table` mới có:
    -   `table_number` VARCHAR(10)
    -   `capacity` INT (số chỗ ngồi)
    -   `qr_token` VARCHAR(50) UNIQUE
    -   `qr_generated_at` TIMESTAMP
    -   `qr_regenerate_count` INT
-   Bảng `customer_orders` (mới):
    -   Lưu đơn hàng từ khách scan QR
    -   Trạng thái: pending, confirmed, cooking, served, completed, cancelled
-   Bảng `customer_order_items` (mới):
    -   Chi tiết món ăn trong đơn
    -   Auto cascade delete khi xóa order

### 2. File `database/customer_orders_migration.sql`

**Đã sửa:**

-   ❌ Bỏ cột `category` trong INSERT menu_item (cột không tồn tại)
-   ❌ Bỏ cột `status` trong INSERT menu_item (cột không tồn tại)
-   ✅ Chỉ insert: code, name, price, description

### 3. File `run_migration.php`

**Đã sửa:**

-   ❌ Bỏ filter `WHERE status = 'active'` (cột không tồn tại)
-   ✅ Query đơn giản: `SELECT COUNT(*) FROM menu_item`

## 📋 Cấu Trúc Bảng Menu_Item

**Schema hiện tại:**

```sql
CREATE TABLE menu_item (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    description TEXT
);
```

**KHÔNG có các cột:**

-   ❌ `category`
-   ❌ `status`
-   ❌ `image`
-   ❌ `available`

## ✅ Kiểm Tra Setup Thành Công

Sau khi setup, kiểm tra:

```sql
-- 1. Kiểm tra bảng đã tạo
SHOW TABLES;

-- 2. Kiểm tra bàn có QR token
SELECT id, table_number, qr_token FROM restaurant_table;

-- 3. Kiểm tra menu
SELECT code, name, price FROM menu_item LIMIT 5;

-- 4. Kiểm tra triggers
SHOW TRIGGERS;
```

## 🧪 Test Hệ Thống

1. **Test migration:** `http://localhost/restaurant/run_migration.php`
2. **Test QR tokens:** `http://localhost/restaurant/test_scan.php`
3. **Test full system:** `http://localhost/restaurant/test_qr_system.php`

## 🆘 Troubleshooting

### Lỗi: Unknown column 'category' in 'field list'

**Nguyên nhân:** Bảng `menu_item` không có cột `category`
**Giải pháp:** Đã fix trong migration - không insert category nữa

### Lỗi: Unknown column 'status' in 'field list'

**Nguyên nhân:** Bảng `menu_item` không có cột `status`
**Giải pháp:** Đã fix trong migration - không insert status nữa

### Lỗi: Table 'restaurant.customer_orders' doesn't exist

**Giải pháp:** Chạy `run_migration.php` hoặc import `schema.sql` lại

## 📝 Nếu Muốn Thêm Cột Category/Status

Nếu cần các cột này, chạy:

```sql
ALTER TABLE menu_item
ADD COLUMN category VARCHAR(50) DEFAULT NULL AFTER description,
ADD COLUMN status ENUM('active','inactive') DEFAULT 'active' AFTER category;

-- Cập nhật dữ liệu cũ
UPDATE menu_item SET status = 'active' WHERE status IS NULL;
```

Sau đó mới insert với category và status.

## 🎉 Hoàn Tất

Sau khi setup, hệ thống sẽ có:

-   ✅ 10 bàn ăn với QR codes
-   ✅ 13 món ăn mẫu
-   ✅ User admin đã có sẵn
-   ✅ Sẵn sàng để test scan QR và đặt món

---

**Updated:** Dec 3, 2025
**Version:** 2.0
