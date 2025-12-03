# 📝 Tóm Tắt Các Thay Đổi - QR Order System

## 🎯 Mục Tiêu

Xây dựng hệ thống đặt món cho khách hàng qua QR code với JWT authentication (token 2 giờ), cho phép đặt nhiều lần trong cùng phiên.

## ✅ Các File Đã Thay Đổi

### 1. Core Routing (`core/App.php`)

**Thay đổi:**

-   Thêm xử lý đặc biệt cho route `customer-order/*`
-   Đảm bảo URL `/customer-order/scan/{qr_token}` được route đúng đến `CustomerOrderController`

**Code mới:**

```php
// Xử lý đặc biệt cho customer-order route
if (isset($url[0]) && $url[0] === 'customer-order') {
    $this->controller = 'CustomerOrderController';
    unset($url[0]);
    $url = array_values($url);
}
```

### 2. JWT Configuration (`config/jwt.php`)

**Thay đổi:**

-   Thêm constant `JWT_CUSTOMER_EXPIRATION = 7200` (2 giờ)
-   Giữ nguyên `JWT_EXPIRATION = 86400` (24 giờ) cho admin

### 3. JWT Helper (`helpers/JWT.php`)

**Thay đổi:**

-   Cập nhật method `encode()` để nhận tham số `$expiration` tùy chọn
-   Cho phép tạo token với thời gian hết hạn custom

**Signature mới:**

```php
public static function encode($payload, $expiration = null)
```

### 4. Customer Order Controller (`app/controllers/CustomerOrderController.php`)

**Hoàn toàn viết lại:**

#### Methods:

1. **`scan($qrToken)`** - GET

    - Hiển thị form nhập tên khách hàng
    - Kiểm tra QR token hợp lệ

2. **`startOrder()`** - POST

    - Nhận tên khách hàng
    - Tạo JWT token 2 giờ
    - Cập nhật trạng thái bàn thành `occupied`
    - Lưu token vào cookie `customer_token`

3. **`menu()`** - GET

    - Kiểm tra JWT token từ cookie
    - Hiển thị menu với timer countdown
    - Cho phép chọn món và số lượng

4. **`place()`** - POST

    - Kiểm tra JWT token
    - Tạo đơn hàng mới
    - Lưu vào `customer_orders` và `customer_order_items`
    - GIỮ token để khách có thể đặt thêm

5. **`success($orderId)`** - GET
    - Hiển thị thông báo thành công
    - Link quay lại menu để đặt tiếp

### 5. View - Enter Name (`app/views/order/enter_name.php`)

**Thay đổi:**

-   Cập nhật fetch URL từ `/customer-order/createSession` → `/customer-order/startOrder`
-   Sử dụng `result.redirect` để chuyển trang

### 6. View - Menu (MỚI) (`app/views/order/menu.php`)

**File hoàn toàn mới:**

-   UI hiện đại với gradient
-   Grid layout responsive
-   Quantity control cho từng món
-   Cart footer với tổng tiền
-   Timer countdown 2 giờ
-   Submit order qua AJAX

**Features:**

-   Click món để chọn/bỏ chọn
-   Tăng/giảm số lượng
-   Tính tổng tiền real-time
-   Warning khi còn 5 phút

## 📦 Database Changes

### 1. Migration File (MỚI) (`database/customer_orders_migration.sql`)

**Tables:**

-   `customer_orders`: Lưu đơn hàng
-   `customer_order_items`: Lưu chi tiết món

**Triggers:**

-   `calculate_order_total_insert`: Auto tính tổng khi thêm món
-   `calculate_order_total_update`: Auto tính lại khi cập nhật
-   `calculate_order_total_delete`: Auto tính lại khi xóa

**Sample Data:**

-   13 món ăn mẫu (Phở, Bún chả, Cơm tấm, etc.)

### 2. QR Generation Script (MỚI) (`database/generate_qr_tokens.sql`)

-   Tạo QR token cho tất cả bàn chưa có
-   Export QR URLs để in

## 📄 Documentation

### 1. QR Order System Guide (MỚI) (`QR_ORDER_SYSTEM.md`)

Tài liệu đầy đủ về:

-   Cài đặt
-   Luồng hoạt động
-   Database schema
-   API endpoints
-   Troubleshooting

### 2. Test File (MỚI) (`test_qr_system.php`)

Script kiểm tra hệ thống:

-   Check database tables
-   Check QR tokens
-   Check menu items
-   Check JWT config
-   Display recent orders
-   Quick test links

## 🔄 Luồng Hoạt Động Chi Tiết

```
1. Khách quét QR
   ↓
2. URL: /customer-order/scan/TABLE-XXXXX
   ↓
3. Form nhập tên
   ↓
4. POST /customer-order/startOrder
   - Tạo JWT token (2h)
   - Cập nhật bàn → occupied
   - Set cookie: customer_token
   ↓
5. Redirect: /customer-order/menu
   - Check JWT token
   - Hiển thị menu + timer
   ↓
6. Chọn món + số lượng
   ↓
7. POST /customer-order/place
   - Verify JWT token
   - Create order
   - Keep session active
   ↓
8. Thành công → Có thể đặt tiếp
   (Lặp lại từ bước 6)
```

## 🔐 Security Features

1. **JWT Authentication**

    - Token-based, không cần database session
    - Auto expire sau 2 giờ
    - HttpOnly cookie

2. **Table Status**

    - Occupied khi khách bắt đầu đặt
    - Prevent multiple customers cùng 1 bàn

3. **Token Validation**
    - Check signature
    - Check expiration
    - Check type = 'customer'

## 🎨 UI/UX Improvements

1. **Responsive Design**

    - Mobile-first
    - Grid layout
    - Touch-friendly buttons

2. **Real-time Feedback**

    - Live cart total
    - Item count
    - Loading states

3. **Visual Hierarchy**

    - Gradient headers
    - Clear CTAs
    - Status indicators

4. **Timer Display**
    - Countdown clock
    - Red warning at 5min
    - Auto redirect when expired

## 📊 Database Schema

### customer_orders

```sql
id, table_id, customer_name, status, total_amount, note, created_at, updated_at
```

### customer_order_items

```sql
id, order_id, menu_item_id, quantity, price, note, created_at
```

### Relationships

-   `customer_orders.table_id` → `restaurant_table.id`
-   `customer_order_items.order_id` → `customer_orders.id`
-   `customer_order_items.menu_item_id` → `menu_item.id`

## 🧪 Testing Checklist

-   [ ] Run migration SQL
-   [ ] Generate QR tokens
-   [ ] Add menu items
-   [ ] Access test page: `/test_qr_system.php`
-   [ ] Scan QR code
-   [ ] Enter customer name
-   [ ] Select items
-   [ ] Place order
-   [ ] Check database
-   [ ] Order again (same session)
-   [ ] Wait 2h (or test token expiration)

## ⚠️ Breaking Changes

1. **Old Session System Removed**

    - Không dùng `customer_session` table nữa
    - Chuyển sang JWT token

2. **Cookie Names**

    - `customer_session` → `customer_token`

3. **API Endpoints Changed**
    - `/customer-order/createSession` → `/customer-order/startOrder`
    - `/order/menu/{token}` → `/customer-order/menu`
    - `/order/place` → `/customer-order/place`

## 🚀 Deployment Notes

1. **Production Changes:**

    - Đổi `JWT_SECRET_KEY` trong `config/jwt.php`
    - Enable HTTPS
    - Set cookie `Secure` flag = true
    - Update `BASE_URL` trong config

2. **Performance:**

    - Index trên `customer_orders.table_id`
    - Index trên `customer_orders.created_at`
    - Consider caching menu items

3. **Monitoring:**
    - Log failed JWT validations
    - Track order completion rate
    - Monitor token expiration events

## 📈 Future Enhancements

-   [ ] Push notifications khi món sẵn sàng
-   [ ] Order history cho khách
-   [ ] Cancel order feature
-   [ ] Call waiter button
-   [ ] Payment integration
-   [ ] Rating & review system
-   [ ] Loyalty points

## 🐛 Known Issues

1. **Timer không sync với server**

    - Client-side timer có thể sai lệch
    - Solution: Verify token expiration ở server

2. **Cookie issues trên Safari**
    - SameSite cookie restrictions
    - Solution: Test thoroughly trên Safari

## 📞 Support

Nếu gặp vấn đề:

1. Check `test_qr_system.php`
2. Browser console (F12)
3. PHP error logs
4. MySQL error logs
5. Xem `QR_ORDER_SYSTEM.md`

---

**Ngày cập nhật:** 3/12/2025
**Version:** 1.0.0
**Author:** Development Team
