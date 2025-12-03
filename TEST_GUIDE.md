# 🧪 Hướng Dẫn Test Nhanh

## Bước 1: Chạy Migration

```bash
# Mở MySQL hoặc phpMyAdmin
mysql -u root -p restaurant < database/customer_orders_migration.sql
mysql -u root -p restaurant < database/generate_qr_tokens.sql
```

## Bước 2: Test Routing

Truy cập: `http://localhost/restaurant/test_scan.php`

Trang này sẽ:

-   Kiểm tra bàn có QR token
-   Hiển thị danh sách tất cả bàn
-   Cung cấp link test để click thử

## Bước 3: Test Scan QR

Click vào link test hoặc truy cập:

```
http://localhost/restaurant/customer-order/scan/TABLE-XXXXX
```

Nếu thành công:
✅ Hiển thị form nhập tên khách hàng
✅ Có thông tin bàn (số bàn, sức chứa)

Nếu bị redirect về home:
❌ Kiểm tra `.htaccess`
❌ Kiểm tra mod_rewrite đã bật chưa

## Bước 4: Test Đặt Món

1. Nhập tên khách hàng
2. Click "Bắt đầu đặt món"
3. Chọn món ăn
4. Click "Đặt món"

## Bước 5: Kiểm Tra Admin

1. Login admin: `http://localhost/restaurant/admin/table`
2. Click nút "Đơn hàng" ở bàn vừa đặt
3. Xem chi tiết đơn hàng trong dialog

## Debug

-   `debug_routing.php` - Test URL parsing
-   `test_scan.php` - Test QR tokens
-   `test_qr_system.php` - Full system test

## Lỗi Thường Gặp

### 1. Redirect về trang chủ

**Nguyên nhân:** .htaccess không hoạt động
**Giải pháp:**

```bash
# Kiểm tra mod_rewrite
sudo a2enmod rewrite
sudo service apache2 restart

# Hoặc trên XAMPP, edit httpd.conf
LoadModule rewrite_module modules/mod_rewrite.so
AllowOverride All
```

### 2. Không tìm thấy bàn

**Nguyên nhân:** Chưa chạy migration
**Giải pháp:** Chạy file SQL ở Bước 1

### 3. Token hết hạn

**Nguyên nhân:** Đã quá 2 giờ
**Giải pháp:** Quét QR lại

## Test Checklist

-   [ ] Migration đã chạy
-   [ ] Bảng có QR token
-   [ ] URL scan QR mở đúng form
-   [ ] Nhập tên và bắt đầu đặt món
-   [ ] Menu hiển thị
-   [ ] Đặt món thành công
-   [ ] Admin xem được đơn hàng
-   [ ] Dialog hiển thị chi tiết đơn
