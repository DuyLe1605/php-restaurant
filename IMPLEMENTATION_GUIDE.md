# HƯỚNG DẪN TRIỂN KHAI HỆ THỐNG MỚI

## 📋 TỔNG QUAN THAY ĐỔI

### Những gì đã thay đổi:

1. **Database Schema mới** (`database/new_schema.sql`)

    - ✅ Thêm bảng `category` - Danh mục nguyên liệu
    - ✅ Cập nhật bảng `ingredient` - Thêm `category_id`, bỏ `category` cũ
    - ✅ Cập nhật bảng `restaurant_table` - Thêm `capacity`, đổi `number` → `table_number`
    - ✅ Cập nhật bảng `customer_order` - Thêm `customer_count`, các trường tính toán
    - ✅ Đổi tên `customer_order_detail` → `order_item`
    - ✅ Thêm bảng `revenue` - Ghi nhận doanh thu
    - ✅ Cập nhật `inventory_log` - Thêm `qty_before`, `qty_after`
    - ❌ BỎ bảng `inventory_issue` và `inventory_issue_detail` (xuất kho)

2. **Models mới**

    - ✅ `Category.php` - CRUD danh mục nguyên liệu
    - ✅ `Ingredient.php` - Cập nhật liên kết với category
    - ✅ `Table.php` - Thêm logic kiểm tra capacity
    - ✅ `CustomerOrder.php` - Logic đặt hàng, trừ nguyên liệu, thanh toán

3. **Tài liệu**
    - ✅ `PROJECT_ANALYSIS.md` - Phân tích chi tiết dự án
    - ✅ `IMPLEMENTATION_GUIDE.md` - Hướng dẫn này

---

## 🚀 CÁC BƯỚC TRIỂN KHAI

### Bước 1: Backup Database hiện tại

```bash
# Backup database cũ
mysqldump -u root -p restaurant_db > backup_old_$(date +%Y%m%d).sql
```

### Bước 2: Chạy Schema mới

```bash
# Drop database cũ (CẢNH BÁO: Sẽ mất dữ liệu)
mysql -u root -p -e "DROP DATABASE IF EXISTS restaurant_db;"

# Tạo database mới
mysql -u root -p < database/new_schema.sql
```

**Hoặc nếu muốn migrate data:**

```sql
-- 1. Tạo bảng category trước
CREATE TABLE category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Insert categories từ dữ liệu cũ
INSERT INTO category (code, name)
SELECT DISTINCT
    CONCAT('CAT', LPAD(ROW_NUMBER() OVER (ORDER BY category), 3, '0')) as code,
    category as name
FROM ingredient
WHERE category IS NOT NULL;

-- 3. Thêm cột category_id vào ingredient
ALTER TABLE ingredient ADD COLUMN category_id INT;

-- 4. Update category_id
UPDATE ingredient i
JOIN category c ON i.category = c.name
SET i.category_id = c.id;

-- 5. Xóa cột category cũ
ALTER TABLE ingredient DROP COLUMN category;

-- 6. Thêm constraint
ALTER TABLE ingredient
ADD CONSTRAINT fk_ingredient_category
FOREIGN KEY (category_id) REFERENCES category(id);

-- 7. Cập nhật bảng restaurant_table
ALTER TABLE restaurant_table
ADD COLUMN capacity INT NOT NULL DEFAULT 4,
CHANGE COLUMN number table_number VARCHAR(10);

ALTER TABLE restaurant_table
MODIFY COLUMN status ENUM('free','occupied') DEFAULT 'free';

-- 8. Cập nhật customer_order
ALTER TABLE customer_order
ADD COLUMN customer_count INT NOT NULL DEFAULT 1,
ADD COLUMN subtotal DECIMAL(14,2) DEFAULT 0,
MODIFY COLUMN status ENUM('ordered','completed','cancelled') DEFAULT 'ordered';

-- 9. Đổi tên bảng
RENAME TABLE customer_order_detail TO order_item;

-- 10. Tạo bảng revenue
CREATE TABLE revenue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNIQUE NOT NULL,
    date DATE NOT NULL,
    total_amount DECIMAL(14,2) NOT NULL,
    discount DECIMAL(14,2) DEFAULT 0,
    vat_amount DECIMAL(14,2) DEFAULT 0,
    net_amount DECIMAL(14,2) NOT NULL,
    payment_method ENUM('cash','card','transfer') DEFAULT 'cash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES customer_order(id)
);

-- 11. Xóa các bảng không dùng
DROP TABLE IF EXISTS inventory_issue_detail;
DROP TABLE IF EXISTS inventory_issue;
DROP TABLE IF EXISTS sale_order_detail;
DROP TABLE IF EXISTS sale_order;
DROP TABLE IF EXISTS expense;
DROP TABLE IF EXISTS stock_adjustment;
```

### Bước 3: Cập nhật Models

**Models đã có sẵn:**

-   ✅ `app/models/Category.php`
-   ✅ `app/models/Ingredient.php` (đã cập nhật)
-   ✅ `app/models/Table.php` (đã cập nhật)
-   ✅ `app/models/CustomerOrder.php` (đã cập nhật)

**Không cần thay đổi:**

-   `app/models/MenuItem.php`
-   `app/models/User.php`

### Bước 4: Tạo Controllers mới

#### 4.1 CategoryController (MỚI)

```bash
# Tạo file
touch app/controllers/CategoryController.php
```

**Nội dung:** Xem file mẫu ở cuối tài liệu

#### 4.2 Cập nhật IngredientController

**Thay đổi cần làm:**

-   Import `Category` model
-   Trong method `index()`: Load danh sách categories
-   Trong method `create()`: Thay `category` → `category_id`
-   Trong method `update()`: Thay `category` → `category_id`
-   Thêm API endpoint `/api/categories`

#### 4.3 Cập nhật TableController

**Thay đổi cần làm:**

-   Thêm method `getAvailableTables($customerCount)` - Lọc bàn theo số khách
-   Cập nhật method `create()`: Thêm field `capacity`
-   Cập nhật views hiển thị capacity

#### 4.4 Cập nhật OrderController

**Thay đổi cần làm:**

-   Dùng `CustomerOrder` model mới
-   Method `create()`:
    -   Validate `customer_count` <= `table.capacity`
    -   Gọi `$orderModel->create()` (đã có logic trừ nguyên liệu)
-   Method `payment()`:
    -   Gọi `$orderModel->payment()`
    -   In hóa đơn
-   Method `cancel()`:
    -   Gọi `$orderModel->cancel()` (hoàn nguyên liệu)

### Bước 5: Cập nhật Views

#### 5.1 Ingredient Views

**File: `app/views/ingredient/index.php`**

Thay đổi:

```php
<!-- CŨ -->
<input type="text" name="category" placeholder="Danh mục">

<!-- MỚI -->
<select name="category_id" required>
    <option value="">-- Chọn danh mục --</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
    <?php endforeach; ?>
</select>

<!-- Hoặc thêm nút tạo category mới -->
<button type="button" onclick="createNewCategory()">+ Tạo danh mục mới</button>
```

**Modal tạo category:**

```html
<div id="categoryModal" class="modal">
    <form id="categoryForm">
        <input type="text" name="code" placeholder="Mã danh mục" required />
        <input type="text" name="name" placeholder="Tên danh mục" required />
        <textarea name="description" placeholder="Mô tả"></textarea>
        <button type="submit">Lưu</button>
    </form>
</div>
```

#### 5.2 Table Views (MỚI)

**File: `app/views/table/index.php`**

```php
<div class="tables-grid">
    <?php foreach ($tables as $table): ?>
        <div class="table-card <?= $table['status'] ?>">
            <h3>Bàn <?= $table['table_number'] ?></h3>
            <p>Sức chứa: <?= $table['capacity'] ?> người</p>
            <p>Trạng thái: <?= $table['status'] === 'free' ? 'Trống' : 'Đã đặt' ?></p>
            <?php if ($table['status'] === 'free'): ?>
                <button onclick="selectTable(<?= $table['id'] ?>)">Đặt bàn</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
```

#### 5.3 Order Views (MỚI)

**File: `app/views/order/create.php`**

```php
<form id="orderForm" method="POST" action="/order/store">
    <!-- Bước 1: Chọn bàn -->
    <div class="step" id="step1">
        <h2>Chọn bàn</h2>
        <input type="number" name="customer_count" placeholder="Số khách" required>
        <div id="availableTables">
            <!-- Load bàn phù hợp bằng AJAX -->
        </div>
    </div>

    <!-- Bước 2: Chọn món -->
    <div class="step" id="step2">
        <h2>Chọn món</h2>
        <div id="menuItems">
            <?php foreach ($menuItems as $item): ?>
                <div class="menu-item">
                    <h3><?= $item['name'] ?></h3>
                    <p><?= number_format($item['price']) ?> đ</p>
                    <input type="number" name="items[<?= $item['id'] ?>][qty]" min="0" value="0">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bước 3: Xác nhận -->
    <div class="step" id="step3">
        <h2>Xác nhận đơn hàng</h2>
        <div id="orderSummary"></div>
        <button type="submit">Đặt hàng</button>
    </div>
</form>
```

**File: `app/views/order/payment.php`**

```php
<div class="payment-form">
    <h2>Thanh toán đơn hàng #<?= $order['id'] ?></h2>

    <div class="order-info">
        <p>Bàn: <?= $order['table_number'] ?></p>
        <p>Số khách: <?= $order['customer_count'] ?></p>
        <p>Thời gian: <?= $order['order_time'] ?></p>
    </div>

    <table class="order-items">
        <?php foreach ($order['items'] as $item): ?>
            <tr>
                <td><?= $item['menu_name'] ?></td>
                <td><?= $item['qty'] ?></td>
                <td><?= number_format($item['price']) ?></td>
                <td><?= number_format($item['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="payment-summary">
        <p>Tạm tính: <?= number_format($order['subtotal']) ?> đ</p>
        <p>Giảm giá: <?= number_format($order['discount']) ?> đ</p>
        <p>VAT (<?= $order['vat_rate'] ?>%): <?= number_format($vatAmount) ?> đ</p>
        <h3>Tổng cộng: <?= number_format($order['total_amount']) ?> đ</h3>
    </div>

    <form method="POST" action="/order/processPayment/<?= $order['id'] ?>">
        <select name="payment_method">
            <option value="cash">Tiền mặt</option>
            <option value="card">Thẻ</option>
            <option value="transfer">Chuyển khoản</option>
        </select>
        <button type="submit">Thanh toán</button>
    </form>
</div>
```

### Bước 6: Cập nhật Routes

**File: `core/App.php` hoặc tương tự**

```php
// Routes mới
$routes = [
    // Category routes
    'GET /category' => 'CategoryController@index',
    'GET /api/categories' => 'CategoryController@getAll',
    'POST /api/categories' => 'CategoryController@create',

    // Table routes
    'GET /table' => 'TableController@index',
    'GET /api/tables/available' => 'TableController@getAvailable',

    // Order routes
    'GET /order' => 'OrderController@index',
    'GET /order/create' => 'OrderController@create',
    'POST /order/store' => 'OrderController@store',
    'GET /order/payment/:id' => 'OrderController@payment',
    'POST /order/processPayment/:id' => 'OrderController@processPayment',
    'POST /order/cancel/:id' => 'OrderController@cancel',
];
```

### Bước 7: Testing

#### Test Cases chính:

**1. Test Category**

```
✓ Tạo danh mục mới
✓ Xem danh sách danh mục
✓ Không thể xóa danh mục đang có nguyên liệu
```

**2. Test Ingredient**

```
✓ Tạo nguyên liệu với danh mục
✓ Tạo danh mục mới từ form nguyên liệu
✓ Xem danh sách nguyên liệu có category_name
```

**3. Test Table**

```
✓ Hiển thị bàn với capacity
✓ Chọn bàn phù hợp với số khách
✓ Không cho chọn bàn đã đặt
```

**4. Test Order (QUAN TRỌNG)**

```
✓ Tạo đơn hàng mới
  - Kiểm tra bàn trống
  - Validate số khách <= capacity
  - Kiểm tra nguyên liệu đủ
  - Trừ nguyên liệu tự động
  - Cập nhật trạng thái bàn sang 'occupied'

✓ Thanh toán đơn hàng
  - Cập nhật status = 'completed'
  - Trả bàn về 'free'
  - Ghi nhận revenue

✓ Hủy đơn hàng
  - Hoàn nguyên liệu
  - Trả bàn về 'free'
  - Cập nhật status = 'cancelled'
```

**5. Test Inventory**

```
✓ Nhập kho tăng số lượng
✓ Đặt hàng trừ số lượng
✓ Xem inventory_log đầy đủ
✓ Cảnh báo tồn kho thấp
```

---

## 📝 FILE MẪU

### CategoryController.php

```php
<?php
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/app/models/Category.php';

class CategoryController extends Controller {
    private $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->categoryModel = new Category();
    }

    /**
     * Trang danh sách danh mục
     */
    public function index() {
        $this->requireAuth(['admin', 'manager']);

        $categories = $this->categoryModel->getAllWithCount();

        return $this->view('category/index', [
            'categories' => $categories
        ]);
    }

    /**
     * API: Lấy danh sách danh mục
     */
    public function getAll() {
        $categories = $this->categoryModel->getAll();
        $this->json($categories);
    }

    /**
     * API: Tạo danh mục mới
     */
    public function create() {
        $this->requireAuth(['admin', 'manager']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }

        $data = $this->getJsonInput();

        // Validate
        if (empty($data['code']) || empty($data['name'])) {
            $this->json(['success' => false, 'message' => 'Thiếu thông tin bắt buộc'], 400);
            return;
        }

        $result = $this->categoryModel->create($data);
        $this->json($result);
    }

    /**
     * API: Cập nhật danh mục
     */
    public function update($id) {
        $this->requireAuth(['admin', 'manager']);

        if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }

        $data = $this->getJsonInput();
        $result = $this->categoryModel->update($id, $data);
        $this->json($result);
    }

    /**
     * API: Xóa danh mục
     */
    public function delete($id) {
        $this->requireAuth(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Method not allowed'], 405);
            return;
        }

        $result = $this->categoryModel->delete($id);
        $this->json($result);
    }
}
```

---

## ⚠️ LƯU Ý QUAN TRỌNG

### 1. Transaction trong Order

-   **LUÔN dùng transaction** khi tạo/hủy đơn hàng
-   Rollback nếu có lỗi bất kỳ

### 2. Kiểm tra tồn kho

-   Kiểm tra TRƯỚC khi trừ
-   Hiển thị thông báo rõ ràng nếu không đủ

### 3. Logging

-   Ghi đầy đủ `qty_before` và `qty_after`
-   Ghi rõ `related_id` để trace được

### 4. Bảo mật

-   Validate input
-   Check quyền truy cập
-   Escape output

### 5. Performance

-   Index các cột thường query: `table_id`, `status`, `ingredient_id`
-   Dùng JOIN thay vì query nhiều lần

---

## 🎯 CHECKLIST HOÀN THÀNH

-   [ ] Backup database cũ
-   [ ] Chạy schema mới hoặc migrate
-   [ ] Copy Models mới vào project
-   [ ] Tạo CategoryController
-   [ ] Cập nhật IngredientController
-   [ ] Cập nhật TableController
-   [ ] Cập nhật OrderController
-   [ ] Cập nhật Ingredient views (dropdown category)
-   [ ] Tạo Table views
-   [ ] Tạo Order views (create, payment)
-   [ ] Cập nhật Routes
-   [ ] Test từng chức năng
-   [ ] Test tích hợp (order flow hoàn chỉnh)
-   [ ] Deploy lên server

---

**Chúc bạn triển khai thành công! 🚀**

Nếu gặp lỗi, vui lòng kiểm tra:

1. Log file PHP
2. Log file MySQL
3. Browser Console (F12)
4. Network tab để xem API response
