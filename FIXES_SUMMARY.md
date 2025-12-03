# Tóm tắt các sửa lỗi - 03/12/2025

## 1. Schema Database - Nên dùng file nào?

### Khuyến nghị: **`complete_schema.sql`**

**Lý do:**

-   ✅ **Hoàn chỉnh hơn**: Có đầy đủ các cột cần thiết như `payment_time`, `qr_regenerate_count`, `total_amount`
-   ✅ **Có indexes**: Được tối ưu hóa với các indexes cho tìm kiếm nhanh hơn
-   ✅ **Constraints tốt hơn**: Có `ON DELETE CASCADE/RESTRICT` để bảo toàn dữ liệu
-   ✅ **Dữ liệu mẫu phong phú**: Có nhiều món ăn, nguyên liệu mẫu hơn
-   ✅ **Comments chi tiết**: Mỗi cột đều có mô tả rõ ràng
-   ✅ **QR Code tự động**: Bàn ăn tự động tạo QR token khi insert

**So sánh:**

| Tính năng                              | complete_schema.sql | new_schema.sql |
| -------------------------------------- | ------------------- | -------------- |
| Cột payment_time                       | ✅ Có               | ✅ Có          |
| Cột total_amount trong customer_orders | ✅ Có               | ❌ Không       |
| QR regenerate count                    | ✅ Có               | ❌ Không       |
| Indexes đầy đủ                         | ✅ Có               | ⚠️ Ít hơn      |
| Sample data                            | ✅ 12 món ăn        | ⚠️ 10 món ăn   |
| Auto QR token                          | ✅ Có               | ❌ Không       |

### Cách sử dụng:

```bash
# Option 1: Import qua phpMyAdmin
# Vào phpMyAdmin > Import > Chọn file complete_schema.sql

# Option 2: Command line
mysql -u root -p < database/complete_schema.sql
```

---

## 2. ✅ Đã sửa: Nút đăng xuất không hoạt động

### Vấn đề:

-   Dropdown không đóng khi click bên ngoài
-   Function `toggleDropdown()` không có parameter event

### Đã sửa:

**File: `app/views/layouts/dashboard.php`**

-   ✅ Thêm parameter `event` vào `toggleDropdown(event)`
-   ✅ Sử dụng `event.stopPropagation()` để tránh trigger click outside
-   ✅ Cải thiện logout function với cookie clearing
-   ✅ Fix null check cho dropdown

```javascript
// Before
function toggleDropdown() {
    const dropdown = document.querySelector(".dropdown");
    dropdown.classList.toggle("active");
}

// After
function toggleDropdown(event) {
    event.stopPropagation();
    const dropdown = event.target.closest(".dropdown");
    dropdown.classList.toggle("active");
}
```

---

## 3. ✅ Đã sửa: Thay dropdown avatar thành style như home

### Thay đổi:

**File: `app/views/layouts/dashboard.php`**

-   ✅ Loại bỏ phần `user-info` phức tạp (user-name + user-role)
-   ✅ Chỉ giữ lại tên user bên ngoài avatar
-   ✅ Style đơn giản hơn, giống home page

**File: `public/css/dashboard.css`**

-   ✅ Thêm class `.user-name-text` cho tên user

### Trước và sau:

**Trước:**

```html
<div class="user-menu">
    <div class="user-info">
        <div class="user-name">Administrator</div>
        <div class="user-role">Quản trị viên</div>
    </div>
    <div class="dropdown">...</div>
</div>
```

**Sau:**

```html
<div class="user-menu">
    <span class="user-name-text">Administrator</span>
    <div class="dropdown">
        <button class="user-avatar" onclick="toggleDropdown(event)">A</button>
        ...
    </div>
</div>
```

---

## 4. ✅ Đã sửa: Lỗi giá và thanh toán ở admin/order

### Vấn đề:

```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'payment_time' in 'field list'
```

### Nguyên nhân:

-   Bảng `customer_orders` có thể không có cột `payment_time` (tùy schema)
-   Bảng `customer_orders` không có cột `total_amount` được lưu sẵn
-   Query không tính tổng tiền từ `customer_order_items`

### Đã sửa:

**File: `app/controllers/OrderController.php`**

#### 1. Sửa query list orders - Tính tổng tiền động:

```php
$sql = "SELECT co.*, rt.table_number,
        COALESCE(
            (SELECT SUM(coi.price * coi.quantity)
             FROM customer_order_items coi
             WHERE coi.order_id = co.id),
            0
        ) as total_amount
        FROM customer_orders co
        JOIN restaurant_table rt ON co.table_id = rt.id
        ...";
```

#### 2. Sửa query detail order - Tính tổng tiền động:

```php
$sql = "SELECT co.*, rt.table_number,
        COALESCE(
            (SELECT SUM(coi.price * coi.quantity)
             FROM customer_order_items coi
             WHERE coi.order_id = co.id),
            0
        ) as total_amount
        FROM customer_orders co
        JOIN restaurant_table rt ON co.table_id = rt.id
        WHERE co.id = ?";
```

#### 3. Sửa payOrder - Kiểm tra cột tồn tại trước khi dùng:

```php
// Check if payment_time column exists
$checkColumn = $db->query("SHOW COLUMNS FROM customer_orders LIKE 'payment_time'")->rowCount();

// Cập nhật với hoặc không có payment_time
if ($checkColumn > 0) {
    $sql = "UPDATE customer_orders
            SET status = 'completed',
                payment_time = NOW(),
                updated_at = NOW()
            WHERE id = ?";
} else {
    $sql = "UPDATE customer_orders
            SET status = 'completed',
                updated_at = NOW()
            WHERE id = ?";
}
```

#### 4. Tính tổng tiền trước khi ghi revenue:

```php
// Calculate total amount
$sql = "SELECT COALESCE(SUM(price * quantity), 0) as total
        FROM customer_order_items
        WHERE order_id = ?";
$stmt = $db->prepare($sql);
$stmt->execute([$id]);
$totalAmount = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
```

---

## Tổng kết

### ✅ Đã hoàn thành:

1. **Schema recommendation**: Nên dùng `complete_schema.sql`
2. **Logout button**: Đã sửa xong, hoạt động tốt
3. **Admin dropdown**: Đã đơn giản hóa như home page
4. **Order pricing error**: Đã fix query tính tổng tiền động
5. **Payment error**: Đã kiểm tra cột tồn tại trước khi dùng

### Các file đã thay đổi:

-   ✅ `app/views/layouts/dashboard.php`
-   ✅ `public/css/dashboard.css`
-   ✅ `app/controllers/OrderController.php`

### Hướng dẫn test:

1. **Test logout**: Click avatar > Đăng xuất > Xác nhận
2. **Test admin/order**: Vào trang đơn hàng, xem danh sách có hiển thị giá
3. **Test thanh toán**: Chọn đơn "Đã phục vụ" > Click "Thanh toán"

### Lưu ý:

-   Code đã tương thích với cả 2 schema (có hoặc không có `payment_time`)
-   Tổng tiền được tính động từ `customer_order_items`, không cần lưu sẵn
-   Đã kiểm tra tồn tại bảng/cột trước khi thực hiện query

---

**Ngày sửa**: 03/12/2025  
**Người thực hiện**: GitHub Copilot
