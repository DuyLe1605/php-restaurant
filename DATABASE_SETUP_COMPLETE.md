# 🍽️ TẠO LẠI DATABASE HOÀN CHỈNH

## 📌 Tổng quan

File này hướng dẫn tạo lại database hoàn chỉnh cho hệ thống Restaurant Management System, giải quyết triệt để lỗi "Unexpected token" và các lỗi schema không khớp.

---

## 🚀 CÁCH 1: Sử dụng Script PHP (Khuyến nghị)

### Bước 1: Đảm bảo XAMPP đang chạy

```
✅ Apache: Running
✅ MySQL: Running
```

### Bước 2: Truy cập script import

```
http://localhost/restaurant/import_complete_database.php
```

### Bước 3: Xác nhận và thực thi

-   Đọc kỹ cảnh báo
-   Click nút "XÁC NHẬN - Tạo Database Mới"
-   Chờ script hoàn tất (khoảng 5-10 giây)

### Bước 4: Kiểm tra kết quả

```
http://localhost/restaurant/admin/login

Username: admin
Password: admin123
```

---

## 🔧 CÁCH 2: Sử dụng phpMyAdmin

### Bước 1: Mở phpMyAdmin

```
http://localhost/phpmyadmin
```

### Bước 2: Xóa database cũ (nếu có)

1. Click vào database `restaurant` ở sidebar trái
2. Click tab "Operations"
3. Kéo xuống phần "Remove database"
4. Click "Drop the database (DROP)" và xác nhận

### Bước 3: Tạo database mới

1. Click "New" ở sidebar trái
2. Nhập tên database: `restaurant`
3. Chọn Collation: `utf8mb4_unicode_ci`
4. Click "Create"

### Bước 4: Import file SQL

1. Với database `restaurant` đang được chọn
2. Click tab "Import"
3. Click "Choose File"
4. Chọn file: `c:\xampp\htdocs\restaurant\database\complete_schema.sql`
5. Giữ nguyên các tùy chọn mặc định
6. Click "Go" ở cuối trang
7. Chờ import hoàn tất (có thể mất 30s - 1 phút)

### Bước 5: Xác nhận thành công

Bạn sẽ thấy thông báo: "Import has been successfully finished"

---

## 🔧 CÁCH 3: Sử dụng MySQL Command Line

### Bước 1: Mở Terminal/Command Prompt

```bash
cd c:\xampp\mysql\bin
```

### Bước 2: Đăng nhập MySQL

```bash
mysql -u root -p
# Nhập password: root (hoặc để trống nếu không có password)
```

### Bước 3: Xóa và tạo lại database

```sql
DROP DATABASE IF EXISTS restaurant;
CREATE DATABASE restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;
SOURCE c:/xampp/htdocs/restaurant/database/complete_schema.sql;
EXIT;
```

---

## 📊 Cấu trúc Database mới

### Các bảng chính:

#### 1. **users** - Người dùng hệ thống

-   admin, manager, waiter, cashier
-   Password: `admin123` (cho tất cả)

#### 2. **category** - Danh mục nguyên liệu

-   Thịt & Hải sản, Rau củ quả, Gia vị, Đồ khô, Đồ uống

#### 3. **ingredient** - Nguyên liệu

-   12 nguyên liệu mẫu (thịt bò, thịt heo, tôm, rau, gia vị, v.v.)
-   Có thông tin: code, name, category_id, unit, price, min_stock

#### 4. **inventory_stock** - Tồn kho

-   Tự động tạo record cho mỗi ingredient
-   Số lượng ban đầu đã được thiết lập

#### 5. **menu_item** - Món ăn

-   12 món mẫu: Phở bò, Cơm tấm, Bún chả, Tôm rang muối, v.v.
-   Có các trường: code, name, **category**, price, description, **status**, available

#### 6. **recipe** - Công thức món

-   Định nghĩa nguyên liệu cần cho mỗi món
-   Ví dụ: Phở bò cần 0.2kg thịt bò, 0.15kg phở khô, 0.05kg hành tây

#### 7. **restaurant_table** - Bàn ăn

-   10 bàn (B01-B10)
-   Mỗi bàn có **qr_token** duy nhất
-   QR URL: `http://localhost/restaurant/customer-order/scan/{qr_token}`

#### 8. **customer_orders** - Đơn từ QR code

-   Lưu đơn hàng từ khách scan QR
-   Trạng thái: pending, confirmed, preparing, served, cancelled

#### 9. **customer_order_items** - Chi tiết đơn QR

-   Các món trong đơn hàng từ khách

#### 10. Các bảng khác:

-   `customer_order` - Đơn hàng từ admin
-   `order_item` - Chi tiết đơn admin
-   `revenue` - Doanh thu
-   `inventory_receipt`, `inventory_receipt_detail` - Phiếu nhập kho
-   `inventory_log` - Lịch sử tồn kho
-   `audit_log` - Nhật ký hệ thống

---

## ✅ Kiểm tra sau khi tạo database

### 1. Kiểm tra bảng menu_item

```sql
USE restaurant;
DESCRIBE menu_item;
```

**Phải có các cột:**

-   `category` VARCHAR(100)
-   `status` ENUM('available','unavailable')
-   `available` BOOLEAN

### 2. Kiểm tra bảng restaurant_table

```sql
DESCRIBE restaurant_table;
```

**Phải có các cột:**

-   `qr_token` VARCHAR(100)
-   `qr_generated_at` TIMESTAMP

### 3. Kiểm tra bảng customer_orders

```sql
DESCRIBE customer_orders;
```

**Phải tồn tại với các cột:**

-   `id`, `table_id`, `customer_name`, `status`, `total_amount`

### 4. Kiểm tra dữ liệu

```sql
SELECT COUNT(*) as total_menus FROM menu_item;
SELECT COUNT(*) as total_tables FROM restaurant_table;
SELECT COUNT(*) as total_ingredients FROM ingredient;
```

**Kết quả mong đợi:**

-   total_menus: 12
-   total_tables: 10
-   total_ingredients: 12

---

## 🧪 Test hệ thống

### 1. Test đăng nhập Admin

```
URL: http://localhost/restaurant/admin/login
Username: admin
Password: admin123
```

### 2. Test trang Menu

```
URL: http://localhost/restaurant/admin/menuitem
```

-   Phải load được danh sách 12 món
-   Không có lỗi JSON
-   Có thể tìm kiếm, thêm, sửa, xóa món

### 3. Test trang Bàn

```
URL: http://localhost/restaurant/admin/table
```

-   Hiển thị 10 bàn
-   Mỗi bàn có QR code
-   Có thể tạo lại QR code

### 4. Test QR Code System

1. Vào trang Bàn, lấy một QR URL
2. Truy cập URL đó (ví dụ: `http://localhost/restaurant/customer-order/scan/QR0001_...`)
3. Nhập tên khách hàng
4. Chọn món và đặt hàng
5. Kiểm tra đơn hàng trong admin

### 5. Test API Endpoints

```javascript
// Trong browser console:
fetch("http://localhost/restaurant/admin/menuitem/getData")
    .then((r) => r.json())
    .then((data) => console.log(data));
```

**Kết quả mong đợi:**

```json
{
  "success": true,
  "data": [...],
  "pagination": {...}
}
```

---

## 🐛 Troubleshooting

### Lỗi: "Access denied for user 'root'@'localhost'"

**Giải pháp:**

1. Mở file `config/database.php`
2. Sửa `DB_PASS` thành password MySQL của bạn
3. Mở file `import_complete_database.php`
4. Sửa `DB_PASS` trong file này

### Lỗi: "Can't connect to MySQL server"

**Giải pháp:**

1. Kiểm tra XAMPP Control Panel
2. Đảm bảo MySQL đang chạy (màu xanh)
3. Nếu không khởi động được, check port 3306:
    ```bash
    netstat -ano | findstr :3306
    ```
4. Nếu bị chiếm, stop process hoặc đổi port MySQL

### Lỗi: "File not found: complete_schema.sql"

**Giải pháp:**

1. Kiểm tra file tồn tại: `c:\xampp\htdocs\restaurant\database\complete_schema.sql`
2. Nếu không có, copy lại từ source code
3. Đảm bảo đường dẫn đúng

### API vẫn trả về HTML thay vì JSON

**Giải pháp:**

1. Kiểm tra PHP errors:
    ```php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ```
2. Xem PHP error log: `c:\xampp\php\logs\php_error_log`
3. Kiểm tra file `.htaccess` có đúng không
4. Đảm bảo mod_rewrite đã bật trong Apache

### Menu items không hiển thị

**Giải pháp:**

1. Mở Developer Tools (F12) > Console
2. Xem có lỗi JavaScript không
3. Mở tab Network, refresh trang
4. Click vào request `getData`
5. Xem Response - nếu là HTML thì có lỗi PHP

---

## 📁 Files quan trọng

### 1. Schema files

-   `database/complete_schema.sql` - Schema đầy đủ, hoàn chỉnh
-   `database/new_schema.sql` - Schema đã cập nhật (backup)
-   `database/fix_schema_migration.sql` - Migration script (nếu chỉ muốn update)

### 2. Import scripts

-   `import_complete_database.php` - Script PHP import database (UI đẹp)
-   `run_fix_migration.php` - Script migration (giữ dữ liệu cũ)

### 3. Configuration

-   `config/database.php` - Cấu hình kết nối
-   `config/config.php` - Cấu hình chung
-   `config/jwt.php` - Cấu hình JWT cho QR system

---

## 📞 Hỗ trợ

Nếu gặp vấn đề:

1. **Kiểm tra logs:**

    - PHP error log: `c:\xampp\php\logs\php_error_log`
    - Apache error log: `c:\xampp\apache\logs\error.log`
    - MySQL error log: `c:\xampp\mysql\data\mysql_error.log`

2. **Test kết nối database:**

    ```
    http://localhost/restaurant/test_connection.php
    ```

3. **Backup trước khi thử:**

    ```bash
    # Backup database hiện tại
    cd c:\xampp\mysql\bin
    mysqldump -u root -p restaurant > backup_restaurant_$(date +%Y%m%d).sql
    ```

4. **Restore nếu cần:**
    ```bash
    mysql -u root -p restaurant < backup_restaurant_20251203.sql
    ```

---

## 🎉 Kết luận

Sau khi hoàn tất các bước trên, bạn sẽ có:

✅ Database hoàn chỉnh với 13 bảng  
✅ Dữ liệu mẫu đầy đủ (users, menu, tables, ingredients)  
✅ QR Code system hoạt động  
✅ Không còn lỗi "Unexpected token" hay lỗi schema  
✅ Hệ thống sẵn sàng sử dụng

**Chúc bạn thành công! 🚀**
