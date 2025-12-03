# HỆ THỐNG QUẢN LÝ NHÀ HÀNG - PHÂN TÍCH DỰ ÁN MỚI

## 📋 TỔNG QUAN HỆ THỐNG

Hệ thống quản lý nhà hàng được thiết kế đơn giản, tập trung vào 4 chức năng chính:

1. **Quản lý món ăn** (Menu Items)
2. **Quản lý nguyên liệu** (Ingredients)
3. **Quản lý bàn** (Tables)
4. **Quản lý đơn hàng** (Orders)

---

## 🏗️ CẤU TRÚC DATABASE

### Các bảng chính:

#### 1. **users** - Người dùng hệ thống

-   `id`, `username`, `password`, `fullname`, `role`, `active`
-   Roles: admin, manager, user (waiter/cashier)

#### 2. **category** - Danh mục nguyên liệu (MỚI)

-   `id`, `code`, `name`, `description`
-   VD: "Thịt & Hải sản", "Rau củ quả", "Gia vị", "Đồ khô", "Đồ uống"

#### 3. **ingredient** - Nguyên liệu

-   `id`, `code`, `name`, `category_id` (FK), `unit`, `purchase_price`, `min_stock`
-   Liên kết với bảng `category` để phân loại

#### 4. **inventory_stock** - Tồn kho hiện tại

-   `ingredient_id` (PK, FK), `quantity`, `last_updated`
-   Lưu số lượng tồn kho của từng nguyên liệu

#### 5. **inventory_receipt** - Phiếu nhập kho

-   `id`, `created_by`, `supplier`, `receipt_date`, `note`
-   Chi tiết: `inventory_receipt_detail` (receipt_id, ingredient_id, qty, unit_price)

#### 6. **menu_item** - Món ăn

-   `id`, `code`, `name`, `price`, `description`, `image`, `available`

#### 7. **recipe** - Công thức món ăn

-   `menu_id`, `ingredient_id`, `qty`
-   Định nghĩa món ăn cần nguyên liệu gì và bao nhiêu
-   VD: Phở bò cần 0.2kg thịt bò, 0.15kg phở khô

#### 8. **restaurant_table** - Bàn ăn

-   `id`, `table_number`, `capacity` (số chỗ ngồi), `status`
-   Status: `free` (trống), `occupied` (đã đặt)

#### 9. **customer_order** - Đơn hàng

-   `id`, `table_id`, `customer_count` (số khách), `order_time`, `payment_time`, `status`
-   Status: `ordered` (đang phục vụ), `completed` (đã thanh toán), `cancelled`
-   `subtotal`, `discount`, `vat_rate`, `total_amount`

#### 10. **order_item** - Chi tiết đơn hàng

-   `order_id`, `menu_id`, `qty`, `price`, `subtotal`, `status`
-   Status: `ordered`, `preparing`, `served`, `cancelled`

#### 11. **revenue** - Doanh thu

-   Tự động ghi nhận khi đơn hàng được thanh toán
-   `order_id`, `date`, `total_amount`, `net_amount`, `payment_method`

#### 12. **inventory_log** - Lịch sử kho

-   Ghi lại mọi thay đổi tồn kho
-   Type: `receipt` (nhập), `order` (xuất theo đơn), `adjust` (điều chỉnh)

---

## 🔄 LUỒNG HOẠT ĐỘNG

### 1. QUẢN LÝ NGUYÊN LIỆU

#### A. Tạo danh mục (Category)

```
- Admin/Manager tạo các danh mục nguyên liệu
- VD: "Thịt & Hải sản", "Rau củ quả", "Gia vị"
```

#### B. Thêm nguyên liệu mới

```
1. Chọn hoặc tạo mới danh mục
   - Nếu danh mục chưa có: Popup tạo danh mục mới
   - Nếu đã có: Chọn từ dropdown
2. Nhập thông tin: mã, tên, đơn vị, giá nhập, tồn tối thiểu
3. Lưu vào bảng `ingredient`
4. Tự động tạo record trong `inventory_stock` với quantity = 0
```

#### C. Nhập kho (Inventory Receipt)

```
1. Tạo phiếu nhập kho: supplier, ngày nhập, ghi chú
2. Thêm chi tiết: chọn nguyên liệu, số lượng, giá nhập
3. Khi lưu:
   - Cập nhật `inventory_stock.quantity` (+)
   - Ghi log vào `inventory_log` (type='receipt')
```

### 2. QUẢN LÝ MÓN ĂN

#### A. Tạo món ăn

```
1. Nhập thông tin món: mã, tên, giá bán, mô tả
2. Định nghĩa công thức (Recipe):
   - Chọn nguyên liệu
   - Nhập số lượng cần dùng (cho 1 phần)
3. Lưu vào `menu_item` và `recipe`
```

### 3. QUẢN LÝ BÀN

#### A. Danh sách bàn

```
- Hiển thị tất cả bàn với:
  + Số bàn
  + Số chỗ ngồi (capacity)
  + Trạng thái: free (xanh) / occupied (đỏ)
```

### 4. QUẢN LÝ ĐỢN HÀNG (QUAN TRỌNG NHẤT)

#### A. Tạo đơn hàng mới

```sql
-- Bước 1: Kiểm tra bàn trống
SELECT * FROM restaurant_table
WHERE status = 'free' AND capacity >= [số_khách];

-- Bước 2: Tạo đơn hàng
INSERT INTO customer_order
(table_id, customer_count, waiter_id, status)
VALUES (?, ?, ?, 'ordered');

-- Bước 3: Cập nhật trạng thái bàn
UPDATE restaurant_table
SET status = 'occupied'
WHERE id = ?;
```

**Giao diện:**

```
1. Chọn bàn trống (hiển thị số chỗ ngồi)
2. Nhập số lượng khách (validate: <= capacity)
3. Chọn món và số lượng
4. Xem preview công thức + kiểm tra tồn kho
5. Xác nhận tạo đơn
```

#### B. Xử lý đơn hàng (Khi xác nhận)

```sql
-- 1. Kiểm tra nguyên liệu đủ không?
FOR each order_item:
  FOR each recipe_ingredient:
    required_qty = recipe.qty * order_item.qty
    IF inventory_stock.quantity < required_qty:
      RETURN ERROR "Không đủ [tên nguyên liệu]"

-- 2. Nếu đủ, trừ nguyên liệu
FOR each order_item:
  FOR each recipe_ingredient:
    required_qty = recipe.qty * order_item.qty

    -- Trừ tồn kho
    UPDATE inventory_stock
    SET quantity = quantity - required_qty
    WHERE ingredient_id = ?;

    -- Ghi log
    INSERT INTO inventory_log
    (ingredient_id, qty_change, type, related_id, qty_before, qty_after)
    VALUES (?, -required_qty, 'order', order_id, old_qty, new_qty);
```

**Code mẫu PHP:**

```php
// Kiểm tra và trừ nguyên liệu
public function processOrder($orderId) {
    $orderItems = $this->getOrderItems($orderId);

    // 1. Kiểm tra đủ nguyên liệu
    foreach ($orderItems as $item) {
        $recipes = $this->getRecipe($item['menu_id']);
        foreach ($recipes as $recipe) {
            $required = $recipe['qty'] * $item['qty'];
            $stock = $this->getStock($recipe['ingredient_id']);

            if ($stock['quantity'] < $required) {
                throw new Exception("Không đủ " . $recipe['ingredient_name']);
            }
        }
    }

    // 2. Trừ nguyên liệu
    foreach ($orderItems as $item) {
        $recipes = $this->getRecipe($item['menu_id']);
        foreach ($recipes as $recipe) {
            $required = $recipe['qty'] * $item['qty'];
            $this->deductIngredient($recipe['ingredient_id'], $required, $orderId);
        }
    }

    return true;
}

private function deductIngredient($ingredientId, $qty, $orderId) {
    // Lấy số lượng hiện tại
    $current = $this->getStock($ingredientId);

    // Trừ tồn kho
    $this->db->query(
        "UPDATE inventory_stock SET quantity = quantity - ? WHERE ingredient_id = ?",
        [$qty, $ingredientId]
    );

    // Ghi log
    $this->db->query(
        "INSERT INTO inventory_log
        (ingredient_id, qty_change, type, related_id, qty_before, qty_after, created_by)
        VALUES (?, ?, 'order', ?, ?, ?, ?)",
        [$ingredientId, -$qty, $orderId, $current['quantity'],
         $current['quantity'] - $qty, $_SESSION['user_id']]
    );
}
```

#### C. Thanh toán đơn hàng

```sql
-- 1. Cập nhật đơn hàng
UPDATE customer_order
SET status = 'completed',
    payment_time = NOW(),
    cashier_id = ?
WHERE id = ?;

-- 2. Trả lại trạng thái bàn
UPDATE restaurant_table
SET status = 'free'
WHERE id = (SELECT table_id FROM customer_order WHERE id = ?);

-- 3. Ghi nhận doanh thu
INSERT INTO revenue
(order_id, date, total_amount, discount, vat_amount, net_amount, payment_method)
VALUES (?, CURDATE(), ?, ?, ?, ?, ?);
```

**Giao diện thanh toán:**

```
1. Hiển thị chi tiết đơn hàng
2. Nhập giảm giá (nếu có)
3. Tính toán:
   - Subtotal
   - VAT (nếu có)
   - Discount
   - Total
4. Chọn phương thức thanh toán: cash/card/transfer
5. Xác nhận thanh toán
```

---

## 📊 CÁC CHỨC NĂNG CHÍNH

### 1. Dashboard

-   Doanh thu hôm nay / tuần / tháng
-   Số đơn hàng đang phục vụ
-   Số bàn trống / đã đặt
-   Cảnh báo nguyên liệu sắp hết (< min_stock)

### 2. Quản lý nguyên liệu

-   CRUD nguyên liệu
-   Tạo/chọn danh mục
-   Nhập kho (Receipt)
-   Xem lịch sử nhập xuất
-   Cảnh báo tồn kho thấp

### 3. Quản lý món ăn

-   CRUD món ăn
-   Định nghĩa công thức (Recipe)
-   Bật/tắt món (available)

### 4. Quản lý bàn

-   Xem danh sách bàn
-   Trạng thái real-time
-   Lọc bàn trống/đã đặt

### 5. Quản lý đơn hàng

-   Tạo đơn (chọn bàn, số khách, món)
-   Theo dõi trạng thái
-   Thanh toán
-   In hóa đơn

### 6. Báo cáo

-   Doanh thu theo ngày/tháng
-   Món bán chạy
-   Lịch sử xuất nhập kho
-   Báo cáo tồn kho

---

## 🔐 PHÂN QUYỀN

### Admin

-   Toàn quyền truy cập
-   Quản lý user, category, ingredient, menu
-   Xem báo cáo

### Manager

-   Quản lý ingredient, menu, orders
-   Nhập kho
-   Xem báo cáo

### User (Waiter)

-   Xem menu, tables
-   Tạo đơn hàng
-   Thanh toán đơn hàng

---

## 🚀 TRIỂN KHAI

### Bước 1: Cập nhật Database

```bash
# Chạy file SQL mới
mysql -u root -p restaurant_db < database/new_schema.sql
```

### Bước 2: Tạo Model mới

-   `app/models/Category.php`
-   Cập nhật `Ingredient.php`, `MenuItem.php`, `Table.php`, `CustomerOrder.php`

### Bước 3: Cập nhật Controllers

-   `IngredientController.php` - thêm CRUD category
-   `OrderController.php` - logic trừ nguyên liệu, thanh toán
-   `TableController.php` - quản lý bàn

### Bước 4: Tạo Views

-   `ingredient/index.php` - dropdown category + modal tạo category
-   `table/index.php` - danh sách bàn
-   `order/create.php` - form đặt hàng
-   `order/payment.php` - form thanh toán

---

## ⚠️ LƯU Ý

1. **Tồn kho âm**: Luôn kiểm tra trước khi trừ
2. **Transaction**: Dùng transaction khi trừ nguyên liệu
3. **Log đầy đủ**: Ghi lại mọi thay đổi inventory
4. **Validate capacity**: Số khách <= số chỗ ngồi
5. **Real-time status**: Cập nhật trạng thái bàn ngay lập tức
6. **Backup**: Backup database thường xuyên

---

## 📝 KẾ HOẠCH PHÁT TRIỂN

### Phase 1: Database & Models (Tuần 1)

-   ✅ Thiết kế schema mới
-   ⏳ Migrate data (nếu có data cũ)
-   ⏳ Tạo/cập nhật Models

### Phase 2: Controllers & APIs (Tuần 2)

-   ⏳ Category CRUD
-   ⏳ Ingredient với category
-   ⏳ Order processing logic

### Phase 3: Views & UI (Tuần 3)

-   ⏳ UI quản lý nguyên liệu + category
-   ⏳ UI quản lý bàn
-   ⏳ UI đặt hàng
-   ⏳ UI thanh toán

### Phase 4: Testing & Deploy (Tuần 4)

-   ⏳ Test toàn bộ luồng
-   ⏳ Fix bugs
-   ⏳ Deploy production

---

## 📞 HỖ TRỢ

Nếu có thắc mắc trong quá trình phát triển, vui lòng tham khảo:

-   `MVC_RULES.md` - Quy tắc MVC
-   `ROUTING_GUIDE.md` - Hướng dẫn routing
-   `SHADCN_UI_GUIDE.md` - Hướng dẫn UI

---

**Cập nhật lần cuối**: 26/11/2025
**Phiên bản**: 2.0
