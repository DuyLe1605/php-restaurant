# Hướng dẫn sử dụng tính năng Công thức món ăn

## Tổng quan

Hệ thống giờ đã có đầy đủ chức năng quản lý công thức món ăn, giúp kiểm tra tồn kho nguyên liệu trước khi gọi món.

## Các tính năng đã cập nhật

### 1. Quản lý Đơn hàng (Admin/Order)

✅ **Đã sửa:**

-   Thêm tên hiển thị cho tất cả các nút chức năng (Xem, Xác nhận, Phục vụ, Thanh toán, Thêm món, Hủy)
-   Bỏ nút "Đang nấu" - giờ từ "Đã xác nhận" → "Đã phục vụ" trực tiếp
-   Thêm nút **"Thanh toán"** khi đơn hàng ở trạng thái "Đã phục vụ"

✅ **Chức năng thanh toán:**

-   Khi thanh toán, đơn hàng chuyển sang trạng thái `paid`
-   Ghi thời gian thanh toán vào `payment_time`
-   Tự động lưu vào bảng `revenue` để theo dõi doanh thu
-   Trả bàn về trạng thái `free`

### 2. Quản lý Món ăn (Admin/MenuItem)

✅ **Tính năng mới - Quản lý Công thức:**

#### Mở quản lý công thức:

1. Vào trang **Món ăn**
2. Click nút **"Công thức"** trên món ăn muốn thiết lập

#### Thêm nguyên liệu vào công thức:

1. Bên trái hiển thị **danh sách nguyên liệu** có sẵn
2. Click vào nguyên liệu để chọn
3. Nguyên liệu được chọn hiển thị bên phải
4. Nhập **số lượng** nguyên liệu cần cho 1 phần món
5. Có thể xem **tồn kho** của từng nguyên liệu

#### Kiểm tra tồn kho:

1. Nhập số phần món muốn làm
2. Click **"Kiểm tra"**
3. Hệ thống hiển thị:
    - ✅ Đủ nguyên liệu hay ❌ Thiếu nguyên liệu
    - Chi tiết từng nguyên liệu: cần bao nhiêu, tồn bao nhiêu
    - Màu xanh: đủ, Màu đỏ: thiếu

#### Lưu công thức:

-   Click **"Lưu công thức"** để hoàn tất

## Cấu trúc Database

### Bảng mới:

```sql
-- Bảng revenue: Lưu doanh thu
CREATE TABLE revenue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATETIME NOT NULL,
    created_by INT NULL,
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Cột mới:

```sql
-- Thêm vào bảng customer_orders
ALTER TABLE customer_orders
ADD COLUMN payment_time DATETIME NULL COMMENT 'Thời gian thanh toán';
```

## Chạy Migration

Chạy file SQL để cập nhật database:

```bash
# Truy cập phpMyAdmin hoặc MySQL client
# Import file: database/add_payment_time.sql
```

Hoặc chạy trực tiếp:

```bash
mysql -u root -p restaurant_db < database/add_payment_time.sql
```

## API Endpoints mới

### OrderController:

-   `POST /admin/order/payOrder/{orderId}` - Thanh toán đơn hàng

### MenuitemController:

-   `GET /admin/menuitem/getIngredients` - Lấy danh sách nguyên liệu
-   `GET /admin/menuitem/getRecipe/{menuId}` - Lấy công thức món ăn
-   `POST /admin/menuitem/updateRecipe/{menuId}` - Cập nhật công thức
-   `GET /admin/menuitem/checkIngredientAvailability/{menuId}?quantity=X` - Kiểm tra tồn kho

## Workflow sử dụng

### Tạo món ăn mới:

1. **Tạo món:** Vào Món ăn → Thêm món mới
2. **Thêm công thức:** Click "Công thức" → Chọn nguyên liệu + nhập số lượng
3. **Kiểm tra:** Dùng chức năng kiểm tra tồn kho
4. **Lưu:** Lưu công thức

### Xử lý đơn hàng:

1. **Tạo đơn:** Dashboard hoặc Admin/Order → Tạo đơn mới
2. **Xác nhận:** Click "Xác nhận" khi nhận đơn
3. **Phục vụ:** Click "Phục vụ" khi món đã làm xong
4. **Thanh toán:** Click "Thanh toán" → Xác nhận → Hoàn tất

### Theo dõi doanh thu:

-   Tất cả thanh toán được ghi vào bảng `revenue`
-   Có thể tạo báo cáo doanh thu từ bảng này

## Lưu ý quan trọng

⚠️ **Kiểm tra công thức trước khi cho khách gọi món**

-   Đảm bảo mỗi món đã có công thức đầy đủ
-   Kiểm tra tồn kho thường xuyên
-   Cập nhật công thức khi thay đổi cách làm

⚠️ **Quản lý tồn kho**

-   Nhập hàng đều đặn vào bảng `inventory_stock`
-   Theo dõi nguyên liệu sắp hết
-   Có thể tạo cảnh báo tự động

## Tính năng mở rộng (có thể làm sau)

1. **Tự động trừ nguyên liệu khi gọi món**

    - Khi đơn hàng được xác nhận → trừ nguyên liệu
    - Khi hủy đơn → hoàn nguyên liệu

2. **Báo cáo chi tiết**

    - Doanh thu theo ngày/tháng/năm
    - Món bán chạy nhất
    - Nguyên liệu dùng nhiều nhất

3. **Cảnh báo thông minh**
    - Tự động thông báo khi sắp hết nguyên liệu
    - Gợi ý nhập hàng dựa trên lịch sử

## Hỗ trợ

Nếu gặp lỗi hoặc cần thêm tính năng, vui lòng liên hệ developer.
