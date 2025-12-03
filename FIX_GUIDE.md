# 🔧 FIX: Database & Redirect Issues

## 📌 Vấn Đề

1. ❌ Table `customer_orders` doesn't exist
2. ❌ Redirect về trang chủ khi scan QR

## ✅ Giải Pháp

### Bước 1: Chạy Migration (Tạo bảng)

Mở browser và truy cập:

```
http://localhost/restaurant/run_migration.php
```

Script này sẽ:

-   ✅ Tạo bảng `customer_orders`
-   ✅ Tạo bảng `customer_order_items`
-   ✅ Tạo 3 triggers tự động tính tổng tiền
-   ✅ Thêm dữ liệu mẫu menu
-   ✅ Tạo QR tokens cho các bàn

### Bước 2: Test Direct

Truy cập để debug:

```
http://localhost/restaurant/test_direct.php
```

Trang này sẽ kiểm tra:

-   Bàn có tồn tại không
-   Controller có load được không
-   URL routing có đúng không

### Bước 3: Test Scan

Sau khi migration xong:

```
http://localhost/restaurant/test_scan.php
```

Click vào link "Test" để thử scan QR.

## 🔍 Debug Redirect Issue

Nếu vẫn bị redirect về trang chủ:

### Kiểm tra 1: .htaccess

File `.htaccess` phải có:

```apache
RewriteEngine On
RewriteBase /restaurant/

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
```

### Kiểm tra 2: mod_rewrite

XAMPP: Mở `httpd.conf` và tìm:

```apache
# Bỏ comment dòng này
LoadModule rewrite_module modules/mod_rewrite.so

# Đổi AllowOverride None thành All
<Directory "C:/xampp/htdocs">
    AllowOverride All
</Directory>
```

Sau đó restart Apache.

### Kiểm tra 3: Xem log

Truy cập: `http://localhost/restaurant/debug_routing.php`

## 📝 Đã Fix

### 1. Core/App.php

-   ✅ Bỏ FILTER_SANITIZE_URL
-   ✅ Giữ dấu gạch ngang trong QR token

### 2. CustomerOrder Model

-   ✅ Đổi table thành `customer_orders` (có 's')
-   ✅ Đơn giản hóa - không xử lý nguyên liệu
-   ✅ Chỉ tạo đơn hàng cơ bản

### 3. TableController

-   ✅ Thêm API `getOrders($tableId)`
-   ✅ Lấy chi tiết đơn hàng của bàn

### 4. View table/index.php

-   ✅ Thêm nút "Đơn hàng"
-   ✅ Dialog hiển thị chi tiết đơn hàng

## 🧪 Test Flow

1. **Chạy migration**: `run_migration.php`
2. **Test direct**: `test_direct.php`
3. **Test scan**: `test_scan.php`
4. **Test actual**: Click link test trong test_scan.php

Nếu thành công:

-   ✅ Hiển thị form nhập tên
-   ✅ Có thông tin bàn
-   ✅ Không redirect về trang chủ

## 🆘 Nếu Vẫn Lỗi

1. Check PHP error log
2. Check Apache error log
3. F12 → Network tab → Xem request
4. Chụp màn hình lỗi và báo cáo

## 📞 Files Đã Tạo/Sửa

### Đã tạo:

-   `run_migration.php` - Chạy migration tạo bảng
-   `test_direct.php` - Test direct load controller
-   `test_scan.php` - Test QR tokens
-   `debug_routing.php` - Debug URL parsing

### Đã sửa:

-   `core/App.php` - Fix routing
-   `app/models/CustomerOrder.php` - Fix table name, đơn giản hóa
-   `app/controllers/TableController.php` - Thêm getOrders()
-   `app/views/table/index.php` - Thêm nút xem đơn hàng
-   `helpers/JWT.php` - Hỗ trợ custom expiration

---

**Updated:** Dec 3, 2025
