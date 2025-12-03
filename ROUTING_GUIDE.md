x`# Routing Guide

## Cấu trúc Routing

Hệ thống sử dụng 2 loại routes chính:

### 1. Public Routes (Không cần đăng nhập)

Routes cho khách hàng, không yêu cầu authentication:

```
/                           → HomeController@index (Trang chủ, hiển thị menu)
/home                       → HomeController@index
/customer                   → CustomerController@index (Đặt món)
/customer/getMenu           → CustomerController@getMenu (API lấy menu)
/customer/getFreeTables     → CustomerController@getFreeTables (API lấy bàn trống)
/customer/createOrder       → CustomerController@createOrder (API tạo đơn)
/customer/orderStatus/{id}  → CustomerController@orderStatus (Xem trạng thái đơn)
/auth/login                 → AuthController@login
/auth/logout                → AuthController@logout
```

### 2. Admin Routes (Yêu cầu đăng nhập)

Routes cho quản lý, tất cả đều có prefix `/admin/` và yêu cầu JWT authentication với role `admin` hoặc `manager`:

```
/admin                      → DashboardController@index (Dashboard)
/admin/dashboard            → DashboardController@index

# Quản lý nguyên liệu
/admin/ingredient           → IngredientController@index (Danh sách)
/admin/ingredient/create    → IngredientController@create (Thêm mới)
/admin/ingredient/update/{id} → IngredientController@update (Cập nhật)
/admin/ingredient/delete/{id} → IngredientController@delete (Xóa)

# Quản lý món ăn
/admin/menuitem             → MenuitemController@index (Danh sách)
/admin/menuitem/create      → MenuitemController@create (Thêm mới)
/admin/menuitem/update/{id} → MenuitemController@update (Cập nhật)
/admin/menuitem/delete/{id} → MenuitemController@delete (Xóa)

# Quản lý bàn
/admin/table                → TableController@index (Danh sách)
/admin/table/updateStatus/{id} → TableController@updateStatus (Cập nhật trạng thái)

# Quản lý đơn hàng
/admin/order                → OrderController@index (Danh sách)
/admin/order/view/{id}      → OrderController@view (Chi tiết)
/admin/order/updateStatus/{id} → OrderController@updateStatus (Cập nhật trạng thái)
```

## Cách hoạt động

### Public Routes

1. User truy cập URL (ví dụ: `/customer/createOrder`)
2. `App.php` parse URL và tìm controller tương ứng (`CustomerController`)
3. Gọi method `createOrder()`
4. Không kiểm tra authentication

### Admin Routes

1. User truy cập URL (ví dụ: `/admin/ingredient`)
2. `App.php` phát hiện prefix `/admin/`
3. Set flag `$isAdminRoute = true`
4. Parse URL còn lại (`ingredient`)
5. Tìm controller (`IngredientController`)
6. **Kiểm tra controller có extend `AdminController` không**
7. Nếu có, gọi `requireAuth()` để kiểm tra JWT
8. Nếu JWT hợp lệ và role đúng → cho phép truy cập
9. Nếu không → redirect về `/auth/login` hoặc trả về 401/403

## AdminController - Authentication Middleware

Tất cả controller admin phải extend `AdminController`:

```php
class IngredientController extends AdminController {
    // Tự động kiểm tra auth khi __construct()
}
```

`AdminController` tự động:

-   Kiểm tra JWT token từ localStorage hoặc cookie
-   Verify token hợp lệ
-   Kiểm tra role (`admin` hoặc `manager`)
-   Redirect về login nếu chưa đăng nhập
-   Trả về 403 nếu không có quyền

## Thêm Route mới

### Thêm Public Route

1. Tạo controller extend `Controller`
2. Không cần kiểm tra auth
3. Truy cập: `/{controller}/{method}/{params}`

### Thêm Admin Route

1. Tạo controller extend `AdminController`
2. Tự động có auth middleware
3. Truy cập: `/admin/{controller}/{method}/{params}`

## Ví dụ

### Khách hàng đặt món

```javascript
// Frontend: Không cần JWT token
fetch("/customer/createOrder", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
    },
    body: JSON.stringify({
        table_id: 1,
        customer_name: "Nguyễn Văn A",
        items: [{ menu_id: 1, qty: 2, price: 50000 }],
    }),
});
```

### Admin quản lý món ăn

```javascript
// Frontend: Cần có JWT token
const token = localStorage.getItem("jwt_token");

fetch("/admin/menuitem/create", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`, // Optional, đã có trong cookie
    },
    body: JSON.stringify({
        code: "M011",
        name: "Cơm chiên",
        price: 35000,
    }),
});
```

## Database Schema

### Customer Order (Khách đặt món)

```sql
customer_order
- id
- table_id (FK → restaurant_table)
- customer_name
- customer_phone
- order_time
- status (pending, confirmed, cooking, ready, served, paid, cancelled)
- total_amount
- note

customer_order_detail
- id
- order_id (FK → customer_order)
- menu_id (FK → menu_item)
- qty
- price
- note
```

### Sale Order (Admin tạo đơn)

```sql
sale_order
- id
- table_id (FK → restaurant_table)
- waiter_id
- cashier_id
- order_time
- status (open, served, paid, cancel)
- total_amount

sale_order_detail
- id
- sale_order_id (FK → sale_order)
- menu_id (FK → menu_item)
- qty
- price
- status (ordered, cooked, served, canceled)
```

## Setup Database

Chạy các file SQL theo thứ tự:

1. `database/schema.sql` - Tạo các bảng cơ bản
2. `database/customer_order_schema.sql` - Thêm bảng customer_order và dữ liệu mẫu

```bash
mysql -u root -p restaurant_db < database/schema.sql
mysql -u root -p restaurant_db < database/customer_order_schema.sql
```

## Testing

### Test Public Routes

```bash
# Trang chủ
curl http://localhost/restaurant/

# Lấy menu
curl http://localhost/restaurant/customer/getMenu

# Đặt món
curl -X POST http://localhost/restaurant/customer/createOrder \
  -H "Content-Type: application/json" \
  -d '{"table_id": 1, "customer_name": "Test", "items": [{"menu_id": 1, "qty": 1, "price": 50000}]}'
```

### Test Admin Routes

```bash
# Truy cập admin mà không đăng nhập → redirect về login
curl http://localhost/restaurant/admin

# Sau khi đăng nhập, JWT token sẽ được lưu trong cookie
# Browser tự động gửi cookie khi request
```
