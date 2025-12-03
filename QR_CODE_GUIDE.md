# HƯỚNG DẪN TRIỂN KHAI QR CODE CHO BÀN ĂN

## 📋 TỔNG QUAN

Hệ thống QR Code cho phép khách hàng quét mã QR tại bàn để đặt món mà không cần đăng nhập. Mỗi bàn có một mã QR riêng và có thể regenerate khi cần.

---

## 🗄️ BƯỚC 1: CẬP NHẬT DATABASE

### Chạy migration script:

```bash
mysql -u root -p restaurant < database/migration_add_qr_code.sql
```

**Hoặc chạy thủ công trong phpMyAdmin:**

```sql
USE restaurant;

-- Thêm cột QR code vào restaurant_table
ALTER TABLE restaurant_table
ADD COLUMN qr_token VARCHAR(100) UNIQUE COMMENT 'Token để tạo QR code',
ADD COLUMN qr_generated_at TIMESTAMP NULL COMMENT 'Thời gian tạo QR',
ADD COLUMN qr_regenerate_count INT DEFAULT 0 COMMENT 'Số lần regenerate QR';

-- Tạo token cho bàn hiện có
UPDATE restaurant_table
SET qr_token = CONCAT('TABLE-', UPPER(SUBSTRING(MD5(CONCAT(id, table_number, NOW())), 1, 16))),
    qr_generated_at = NOW(),
    qr_regenerate_count = 0
WHERE qr_token IS NULL;

-- Tạo bảng customer_session
CREATE TABLE IF NOT EXISTS customer_session (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    session_token VARCHAR(100) UNIQUE NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ended_at TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (table_id) REFERENCES restaurant_table(id)
);

-- Link customer_order với session
ALTER TABLE customer_order
ADD COLUMN customer_session_id INT NULL,
ADD CONSTRAINT fk_customer_session
    FOREIGN KEY (customer_session_id) REFERENCES customer_session(id);
```

---

## 📂 FILES ĐÃ TẠO/CẬP NHẬT

### Controllers:

-   ✅ `app/controllers/CustomerOrderController.php` - Xử lý đặt món từ QR
-   ✅ `app/controllers/TableController.php` - Quản lý bàn & QR code
-   ✅ `app/controllers/HomeController.php` - Ẩn hiển thị bàn

### Models:

-   ✅ `app/models/Table.php` - Thêm methods: `getByQrToken()`, `generateQrToken()`, `regenerateQrToken()`

### Views:

-   ✅ `app/views/table/index.php` - Quản lý bàn với QR canvas
-   ✅ `app/views/order/enter_name.php` - Nhập tên khách hàng
-   ⏳ `app/views/order/menu.php` - Chọn món (cần tạo)
-   ⏳ `app/views/order/success.php` - Thông báo đặt món thành công (cần tạo)
-   ⏳ `app/views/order/table_occupied.php` - Bàn đã có người (cần tạo)

### Database:

-   ✅ `database/migration_add_qr_code.sql` - Migration script

---

## 🔄 LUỒNG HOẠT ĐỘNG

### 1. Admin tạo bàn mới

```
Admin → Quản lý Bàn → Thêm bàn mới
↓
Nhập: Số bàn, Sức chứa
↓
Hệ thống tự động tạo QR token
↓
QR Code được generate (hiển thị trên canvas)
↓
Admin có thể:
  - Xem QR Code
  - Tải xuống QR Code (PNG)
  - Copy link
  - Regenerate QR Code (tạo mã mới)
```

### 2. Khách hàng scan QR

```
Khách quét QR Code trên bàn
↓
URL: /order/scan/{qr_token}
↓
Kiểm tra:
  - QR token hợp lệ?
  - Bàn còn trống?
↓
Hiển thị form nhập tên
↓
Khách nhập tên → Tạo session
↓
Cookie: customer_session = {session_token}
↓
Redirect: /order/menu/{qr_token}
```

### 3. Khách đặt món

```
Trang menu hiển thị:
  - Tên khách
  - Thông tin bàn
  - Danh sách món ăn
↓
Khách chọn món + số lượng
Nhập số lượng người
↓
Validate:
  - Số người <= Sức chứa bàn?
  - Nguyên liệu đủ?
↓
Tạo đơn hàng (customer_order)
  - Trừ nguyên liệu
  - Đặt bàn status = 'occupied'
  - Link session_id
↓
Hiển thị: Đặt món thành công!
```

### 4. Thanh toán & trả bàn

```
Staff/Admin thanh toán đơn
↓
Bàn về status = 'free'
↓
Khách mới có thể quét QR
```

---

## 🎨 TÍNH NĂNG QR CODE

### Hiển thị QR Code (Canvas)

**Thư viện:** `qrcode.js` (CDN)

```javascript
// Generate QR on canvas
QRCode.toCanvas(canvas, qrUrl, {
    width: 300,
    margin: 2,
    color: {
        dark: "#000000",
        light: "#FFFFFF",
    },
});
```

### Các chức năng:

1. **Xem QR Code**

    - Hiển thị QR trên canvas
    - Hiển thị link, token, thời gian tạo
    - Số lần regenerate

2. **Tải xuống QR**

    ```javascript
    const canvas = document.getElementById("qrCanvas");
    const url = canvas.toDataURL("image/png");
    const a = document.createElement("a");
    a.href = url;
    a.download = `QR_Ban_${tableNumber}.png`;
    a.click();
    ```

3. **Copy Link**

    ```javascript
    const input = document.getElementById("qrUrl");
    input.select();
    document.execCommand("copy");
    ```

4. **Regenerate QR**
    - Tạo token mới
    - Mã cũ không còn sử dụng được
    - Tăng `qr_regenerate_count`

---

## 🔗 ROUTES CẦN THÊM

Thêm vào routing system:

```php
// Customer order routes (không cần auth)
'GET /order/scan/:token' => 'CustomerOrderController@scan',
'POST /order/createSession' => 'CustomerOrderController@createSession',
'GET /order/menu/:token' => 'CustomerOrderController@menu',
'POST /order/place' => 'CustomerOrderController@place',
'GET /order/success/:id' => 'CustomerOrderController@success',

// Admin table routes
'GET /admin/table' => 'TableController@index',
'GET /admin/table/getData' => 'TableController@getData',
'GET /admin/table/show/:id' => 'TableController@show',
'POST /admin/table/store' => 'TableController@store',
'POST /admin/table/update/:id' => 'TableController@update',
'POST /admin/table/delete/:id' => 'TableController@delete',
'POST /admin/table/regenerateQr/:id' => 'TableController@regenerateQr',
'POST /admin/table/updateStatus/:id' => 'TableController@updateStatus',
```

---

## ✅ CHECKLIST TRIỂN KHAI

### Database

-   [ ] Chạy migration script
-   [ ] Kiểm tra bảng `customer_session` đã tạo
-   [ ] Kiểm tra cột `qr_token` trong `restaurant_table`
-   [ ] Verify token đã được generate cho bàn hiện có

### Backend

-   [ ] Copy `CustomerOrderController.php` vào project
-   [ ] Cập nhật `TableController.php`
-   [ ] Cập nhật `Table.php` model
-   [ ] Cập nhật routing
-   [ ] Thêm require_once trong index.php nếu cần

### Frontend Admin

-   [ ] Cập nhật `app/views/table/index.php`
-   [ ] Thêm CDN QR Code library: `qrcodejs`
-   [ ] Test tạo bàn mới → QR tự động
-   [ ] Test regenerate QR
-   [ ] Test download QR

### Frontend Customer

-   [ ] Tạo `app/views/order/enter_name.php`
-   [ ] Tạo `app/views/order/menu.php`
-   [ ] Tạo `app/views/order/success.php`
-   [ ] Tạo `app/views/order/table_occupied.php`
-   [ ] Tạo `app/views/errors/404.php` (nếu chưa có)

### Testing

-   [ ] Tạo bàn mới → In QR code
-   [ ] Dán QR lên bàn thật
-   [ ] Quét QR bằng điện thoại
-   [ ] Nhập tên → Chọn món
-   [ ] Kiểm tra đơn hàng được tạo
-   [ ] Kiểm tra nguyên liệu bị trừ
-   [ ] Kiểm tra bàn chuyển trạng thái
-   [ ] Thanh toán → Bàn trả về free

---

## 📱 VIEWS CẦN TẠO (TEMPLATE)

### 1. `app/views/order/menu.php`

```php
<!DOCTYPE html>
<html>
<head>
    <title>Đặt món - Bàn <?= $session['table_number'] ?></title>
    <!-- CSS -->
</head>
<body>
    <div class="header">
        <h2>Bàn <?= $session['table_number'] ?></h2>
        <p>Khách: <?= $session['customer_name'] ?></p>
    </div>

    <form id="orderForm">
        <div class="form-group">
            <label>Số lượng người</label>
            <input type="number" name="customer_count" max="<?= $session['capacity'] ?>" required>
        </div>

        <div class="menu-list">
            <?php foreach ($menuItems as $item): ?>
                <div class="menu-item">
                    <h4><?= $item['name'] ?></h4>
                    <p><?= $item['description'] ?></p>
                    <span class="price"><?= number_format($item['price']) ?>đ</span>
                    <input type="number" name="items[<?= $item['id'] ?>]" min="0" value="0">
                </div>
            <?php endforeach; ?>
        </div>

        <textarea name="note" placeholder="Ghi chú..."></textarea>

        <button type="submit">Đặt món</button>
    </form>

    <script>
    // Submit order via AJAX
    document.getElementById('orderForm').onsubmit = async (e) => {
        e.preventDefault();
        // ... POST to /order/place
    };
    </script>
</body>
</html>
```

### 2. `app/views/order/success.php`

```php
<!DOCTYPE html>
<html>
<body>
    <div class="success-message">
        <i class="bi bi-check-circle"></i>
        <h1>Đặt món thành công!</h1>
        <p>Đơn hàng #<?= $order['id'] ?></p>
        <p>Bàn <?= $order['table_number'] ?></p>
        <p>Tổng tiền: <?= number_format($order['total_amount']) ?>đ</p>
        <p>Món ăn sẽ được phục vụ trong giây lát!</p>
    </div>
</body>
</html>
```

### 3. `app/views/order/table_occupied.php`

```php
<!DOCTYPE html>
<html>
<body>
    <div class="error-message">
        <i class="bi bi-exclamation-triangle"></i>
        <h1>Bàn đã có người đặt</h1>
        <p>Bàn <?= $table['table_number'] ?> hiện đang được sử dụng</p>
        <p>Vui lòng chọn bàn khác hoặc liên hệ nhân viên</p>
    </div>
</body>
</html>
```

---

## 🎯 LƯU Ý BẢO MẬT

1. **QR Token phải unique và random**

    ```php
    $token = 'TABLE-' . strtoupper(substr(md5(uniqid($id, true)), 0, 16));
    ```

2. **Session timeout**

    - Cookie: 1 giờ
    - Database: `is_active = 1` chỉ cho 1 session active per table

3. **Validate input**

    - Customer name: không rỗng, < 100 ký tự
    - Customer count: <= table capacity
    - Món ăn: có trong database, available = true

4. **Kiểm tra nguyên liệu trước khi tạo đơn**

---

## 🚀 DEPLOY

1. Upload code lên server
2. Chạy migration SQL
3. In QR code cho từng bàn
4. Dán QR lên bàn (laminate để bảo vệ)
5. Test thực tế với khách

---

## 📞 HỖ TRỢ

Nếu có vấn đề:

1. Check console log (F12)
2. Check server error log
3. Verify routes đã được thêm
4. Verify database đã migrate
5. Test API endpoints với Postman

---

**Hoàn thành:** 26/11/2025
**Tác giả:** GitHub Copilot
