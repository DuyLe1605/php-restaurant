# 🍽️ Hướng Dẫn Sử Dụng Hệ Thống Đặt Món QR Code

## 📋 Tổng Quan

Hệ thống cho phép khách hàng quét QR code tại bàn, nhập tên, và đặt món trực tuyến với JWT authentication (token 2 giờ).

## 🚀 Cài Đặt

### 1. Chạy Migration Database

```bash
# Truy cập phpMyAdmin hoặc MySQL CLI
mysql -u root -p restaurant < database/customer_orders_migration.sql
```

Hoặc import file `database/customer_orders_migration.sql` qua phpMyAdmin.

### 2. Kiểm Tra Cấu Hình

Đảm bảo file `config/jwt.php` đã được cấu hình:

```php
define('JWT_CUSTOMER_EXPIRATION', 7200); // 2 giờ = 7200 giây
```

### 3. Kiểm Tra Routing

File `core/App.php` đã được cập nhật để xử lý route `customer-order/*`

## 📱 Luồng Hoạt Động

### 1. Quét QR Code

-   Khách hàng quét QR code tại bàn
-   URL: `http://localhost/restaurant/customer-order/scan/TABLE-XXXXX`
-   Hệ thống kiểm tra mã QR hợp lệ và hiển thị form nhập tên

### 2. Nhập Tên

-   Khách nhập tên của mình
-   Click "Bắt đầu đặt món"
-   API: `POST /customer-order/startOrder`
    -   Tạo JWT token (2h)
    -   Cập nhật trạng thái bàn thành `occupied`
    -   Lưu token vào cookie `customer_token`

### 3. Chọn Món

-   Chuyển đến trang menu: `/customer-order/menu`
-   Hiển thị danh sách món ăn với giá
-   Khách chọn món và số lượng
-   Timer đếm ngược 2 giờ ở góc phải

### 4. Đặt Món

-   Click "Đặt món" khi đã chọn xong
-   API: `POST /customer-order/place`
-   Hệ thống:
    -   Tạo đơn hàng trong `customer_orders`
    -   Lưu chi tiết món vào `customer_order_items`
    -   Tự động tính tổng tiền qua trigger
    -   Giữ token để khách có thể đặt thêm

### 5. Đặt Nhiều Lần

-   Khách hàng có thể tiếp tục đặt món nhiều lần trong vòng 2 giờ
-   Mỗi lần đặt tạo 1 đơn hàng mới
-   Trạng thái bàn vẫn là `occupied` cho đến khi thanh toán

## 🔐 JWT Authentication

### Token Payload

```json
{
    "customer_name": "Nguyễn Văn A",
    "table_id": 5,
    "table_number": "B02",
    "qr_token": "TABLE-4D1A742A6BAF0959",
    "type": "customer",
    "exp": 1733234567
}
```

### Thời Gian Token

-   **Admin**: 24 giờ (`JWT_EXPIRATION`)
-   **Customer**: 2 giờ (`JWT_CUSTOMER_EXPIRATION`)

### Cookie

-   Name: `customer_token`
-   Lifetime: 2 giờ
-   HttpOnly: true
-   Secure: false (localhost)

## 📊 Database Schema

### Bảng `customer_orders`

```sql
- id (PK)
- table_id (FK → restaurant_table)
- customer_name
- status (pending, confirmed, cooking, served, completed, cancelled)
- total_amount (tự động tính)
- note
- created_at
- updated_at
```

### Bảng `customer_order_items`

```sql
- id (PK)
- order_id (FK → customer_orders)
- menu_item_id (FK → menu_item)
- quantity
- price
- note
- created_at
```

### Triggers

-   `calculate_order_total_insert`: Tính tổng khi thêm món
-   `calculate_order_total_update`: Tính lại khi cập nhật
-   `calculate_order_total_delete`: Tính lại khi xóa món

## 🎯 API Endpoints

### 1. Scan QR Code

```
GET /customer-order/scan/{qr_token}
```

-   Hiển thị form nhập tên
-   Kiểm tra QR token hợp lệ

### 2. Start Order (Tạo Session)

```
POST /customer-order/startOrder
Content-Type: application/json

{
  "qr_token": "TABLE-XXXXX",
  "customer_name": "Nguyễn Văn A"
}
```

Response:

```json
{
  "success": true,
  "token": "eyJ0eXAi...",
  "table": {...},
  "redirect": "/customer-order/menu"
}
```

### 3. Menu Page

```
GET /customer-order/menu
Cookie: customer_token=eyJ0eXAi...
```

-   Kiểm tra JWT token
-   Hiển thị menu với timer

### 4. Place Order

```
POST /customer-order/place
Cookie: customer_token=eyJ0eXAi...
Content-Type: application/json

{
  "items": [
    {
      "menu_item_id": 1,
      "quantity": 2,
      "price": 50000
    }
  ],
  "note": "Không hành"
}
```

Response:

```json
{
    "success": true,
    "order_id": 123,
    "message": "Đặt món thành công!"
}
```

## 🔄 Trạng Thái Bàn

-   **free**: Bàn trống, sẵn sàng cho khách mới
-   **occupied**: Đã có khách (sau khi nhập tên)

## ⚠️ Lưu Ý

1. **Token Expiration**

    - Token hết hạn sau 2 giờ
    - Khách phải quét QR lại để tiếp tục

2. **Bàn Đã Đặt**

    - Khách có thể đặt nhiều đơn cho cùng 1 bàn
    - Trạng thái bàn chỉ chuyển về `free` khi admin xác nhận thanh toán

3. **Menu Items**

    - Đảm bảo có món ăn trong database
    - Status = 'active' mới hiển thị

4. **QR Code**
    - Mỗi bàn có 1 QR token duy nhất
    - Token được tạo khi tạo bàn
    - Admin có thể regenerate QR nếu cần

## 🧪 Testing

### 1. Tạo QR Token cho bàn

```sql
-- Kiểm tra bàn có QR token chưa
SELECT id, table_number, qr_token FROM restaurant_table;

-- Tạo QR token nếu chưa có
UPDATE restaurant_table
SET qr_token = CONCAT('TABLE-', UPPER(SUBSTR(MD5(RAND()), 1, 16)))
WHERE qr_token IS NULL OR qr_token = '';
```

### 2. Test Flow

1. Truy cập: `http://localhost/restaurant/customer-order/scan/TABLE-XXXXX`
2. Nhập tên: "Test User"
3. Chọn món và số lượng
4. Đặt món
5. Kiểm tra database:

```sql
SELECT * FROM customer_orders ORDER BY id DESC LIMIT 1;
SELECT * FROM customer_order_items WHERE order_id = LAST_INSERT_ID();
```

### 3. Kiểm tra JWT Token

```javascript
// Trong browser console
document.cookie.split(";").find((c) => c.includes("customer_token"));
```

## 🔧 Troubleshooting

### Lỗi: "Method not allowed"

-   Kiểm tra request method (POST)
-   Kiểm tra Content-Type header

### Lỗi: "Token không hợp lệ"

-   Token hết hạn (> 2h)
-   Cookie bị xóa
-   Giải pháp: Quét QR lại

### Lỗi: Routing không đúng

-   Kiểm tra `.htaccess` có rewrite rule
-   Kiểm tra `core/App.php` xử lý customer-order route

### Lỗi: Database

```bash
# Check tables exist
mysql -u root -p -e "USE restaurant; SHOW TABLES LIKE 'customer_%';"

# Check triggers
mysql -u root -p -e "USE restaurant; SHOW TRIGGERS;"
```

## 📈 Tính Năng Tương Lai

-   [ ] Xem lịch sử đơn hàng đã đặt
-   [ ] Hủy món chưa xác nhận
-   [ ] Gọi phục vụ
-   [ ] Đánh giá món ăn
-   [ ] Thanh toán online
-   [ ] Thông báo realtime khi món sẵn sàng

## 📞 Liên Hệ

Nếu có vấn đề, kiểm tra:

1. PHP error logs
2. Browser console
3. Network tab (DevTools)
4. MySQL error logs
