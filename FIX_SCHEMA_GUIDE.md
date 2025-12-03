# FIX DATABASE SCHEMA - HƯỚNG DẪN

## Vấn đề

Lỗi "Unexpected token '<', "<!DOCTYPE "..." is not valid JSON" xảy ra khi:

-   Database schema không khớp với code
-   Thiếu các cột cần thiết trong bảng `menu_item` (category, status)
-   Thiếu các bảng cho hệ thống QR code (customer_orders, customer_order_items)
-   Thiếu cột QR token trong bảng `restaurant_table`

## Giải pháp

### Cách 1: Chạy Migration (Khuyến nghị - Giữ nguyên dữ liệu)

1. **Đảm bảo XAMPP đang chạy**

    - Khởi động Apache
    - Khởi động MySQL

2. **Chạy migration script**

    ```
    http://localhost/restaurant/run_fix_migration.php
    ```

3. **Kiểm tra kết quả**

    - Script sẽ hiển thị chi tiết các thay đổi
    - Kiểm tra cấu trúc bảng sau khi migration
    - Đếm số lượng bản ghi

4. **Truy cập ứng dụng**
    ```
    http://localhost/restaurant/admin/menuitem
    ```

### Cách 2: Tạo Database mới (Nếu muốn reset toàn bộ)

1. **Mở phpMyAdmin**

    ```
    http://localhost/phpmyadmin
    ```

2. **Xóa database cũ (nếu có)**

    - Chọn database `restaurant`
    - Nhấn "Drop"

3. **Import schema mới**

    - Nhấn "New" để tạo database mới
    - Đặt tên: `restaurant`
    - Charset: `utf8mb4_unicode_ci`
    - Chọn "Import"
    - Chọn file: `database/new_schema.sql`
    - Nhấn "Go"

4. **Kiểm tra**
    ```
    http://localhost/restaurant/admin/menuitem
    ```

## Các thay đổi chính

### 1. Bảng `menu_item`

```sql
ALTER TABLE menu_item
ADD COLUMN category VARCHAR(100) NULL COMMENT 'Danh mục món ăn';

ALTER TABLE menu_item
ADD COLUMN status ENUM('available','unavailable') DEFAULT 'available';
```

**Các cột:**

-   `id` - INT PRIMARY KEY
-   `code` - VARCHAR(50) UNIQUE (Mã món)
-   `name` - VARCHAR(100) (Tên món)
-   `category` - VARCHAR(100) NULL (Danh mục: Món chính, Món phụ, Đồ uống, v.v.)
-   `price` - DECIMAL(14,2) (Giá bán)
-   `description` - TEXT (Mô tả)
-   `image` - VARCHAR(255) (Đường dẫn hình ảnh)
-   `status` - ENUM('available','unavailable') (Trạng thái: còn món/hết món)
-   `available` - BOOLEAN (Hiển thị trong menu)
-   `created_at` - TIMESTAMP

### 2. Bảng `restaurant_table`

```sql
ALTER TABLE restaurant_table
ADD COLUMN qr_token VARCHAR(100) UNIQUE NULL;

ALTER TABLE restaurant_table
ADD COLUMN qr_generated_at TIMESTAMP NULL;
```

**Các cột mới:**

-   `qr_token` - Token duy nhất cho QR code
-   `qr_generated_at` - Thời gian tạo QR code

### 3. Bảng `customer_orders` (MỚI)

Lưu đơn hàng từ khách hàng scan QR code

```sql
CREATE TABLE customer_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    status ENUM('pending','confirmed','preparing','served','cancelled'),
    note TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### 4. Bảng `customer_order_items` (MỚI)

Chi tiết các món trong đơn hàng từ QR

```sql
CREATE TABLE customer_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    note TEXT,
    created_at TIMESTAMP
);
```

## Kiểm tra sau khi fix

### 1. Kiểm tra cấu trúc bảng

```sql
DESCRIBE menu_item;
DESCRIBE restaurant_table;
DESCRIBE customer_orders;
DESCRIBE customer_order_items;
```

### 2. Kiểm tra dữ liệu

```sql
SELECT * FROM menu_item LIMIT 5;
SELECT * FROM restaurant_table;
```

### 3. Kiểm tra API endpoint

```
http://localhost/restaurant/admin/menuitem/getData
```

Phải trả về JSON hợp lệ, không phải HTML error

## Troubleshooting

### Lỗi: "Duplicate column"

✅ Bình thường - Cột đã tồn tại, migration sẽ bỏ qua

### Lỗi: "Table already exists"

✅ Bình thường - Bảng đã tồn tại, migration sẽ bỏ qua

### Lỗi: "Connection refused"

❌ Kiểm tra:

-   MySQL service đã khởi động chưa?
-   Port 3306 có bị chiếm không?
-   Username/password trong `config/database.php` đúng chưa?

### API vẫn trả về HTML

❌ Kiểm tra:

1. File `.htaccess` có đúng không
2. mod_rewrite đã bật chưa
3. Có lỗi PHP trong controller không (xem error log)
4. Database connection có thành công không

### JSON không hiển thị

❌ Mở Developer Tools (F12) > Network tab:

-   Kiểm tra response của API request
-   Xem status code (200, 500, 404?)
-   Đọc response body để xem lỗi chi tiết

## Files quan trọng

1. **database/new_schema.sql** - Schema đầy đủ (tạo database mới)
2. **database/fix_schema_migration.sql** - Migration script (cập nhật database hiện tại)
3. **run_fix_migration.php** - Script PHP chạy migration
4. **config/database.php** - Cấu hình kết nối database

## Contact & Support

Nếu vẫn gặp lỗi:

1. Check error log: `php_error.log` hoặc Apache error log
2. Bật debug mode trong PHP: `error_reporting(E_ALL)`
3. Kiểm tra console trong browser (F12)
4. Xem response từ API request trong Network tab

---

**Lưu ý:** Luôn backup database trước khi chạy migration!

```bash
# Backup database
mysqldump -u root -p restaurant > backup_restaurant.sql

# Restore nếu cần
mysql -u root -p restaurant < backup_restaurant.sql
```
