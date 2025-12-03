# Kế Hoạch Phát Triển Tính Năng Admin - Restaurant Management System

## 📋 Tổng Quan Dự Án

Phát triển đầy đủ các tính năng quản lý cho admin với UI đẹp mắt, sử dụng dialog cho thao tác thêm/sửa.

---

## ✅ Tính Năng Cần Phát Triển

### 1. 🧪 Quản Lý Nguyên Liệu (Ingredients)

-   **Route**: `/admin/ingredient`
-   **Controller**: `IngredientController.php`
-   **Model**: `Ingredient.php`
-   **View**: `app/views/ingredient/`

#### Chức năng:

-   [x] Cấu trúc cơ bản
-   [x] Hiển thị danh sách nguyên liệu (bảng có phân trang, tìm kiếm, lọc)
-   [x] Thêm nguyên liệu mới (dialog form)
-   [x] Sửa thông tin nguyên liệu (dialog form)
-   [x] Xóa nguyên liệu (confirm dialog)
-   [x] Xem chi tiết nguyên liệu
-   [ ] Import/Export Excel
-   [x] Cảnh báo tồn kho thấp (min_stock)

#### UI Components:

-   [x] DataTable với sorting, pagination
-   [x] Dialog thêm/sửa
-   [x] Alert cảnh báo tồn kho
-   [x] Badge trạng thái

---

### 2. 🍜 Quản Lý Món Ăn (Menu Items)

-   **Route**: `/admin/menuitem`
-   **Controller**: `MenuitemController.php`
-   **Model**: `MenuItem.php` (đã có)
-   **View**: `app/views/menuitem/`

#### Chức năng:

-   [x] Cấu trúc cơ bản
-   [ ] Hiển thị danh sách món ăn (grid/list view)
-   [ ] Thêm món ăn mới (dialog)
-   [ ] Sửa thông tin món ăn (dialog)
-   [ ] Xóa món ăn (confirm)
-   [ ] Quản lý công thức (recipe) - nguyên liệu cần dùng
-   [ ] Upload ảnh món ăn
-   [ ] Tính giá vốn tự động từ công thức

#### UI Components:

-   [ ] Card grid hiển thị món
-   [ ] Dialog form với tabs (Thông tin / Công thức / Ảnh)
-   [ ] Image upload preview
-   [ ] Select nguyên liệu với autocomplete

---

### 3. 📥 Quản Lý Nhập Kho (Inventory In)

-   **Route**: `/admin/inventory-in`
-   **Controller**: `InventoryInController.php`
-   **Model**: `InventoryReceipt.php`
-   **View**: `app/views/inventory-in/`

#### Chức năng:

-   [ ] Hiển thị danh sách phiếu nhập
-   [ ] Tạo phiếu nhập mới (dialog với dynamic items)
-   [ ] Xem chi tiết phiếu nhập
-   [ ] Sửa phiếu nhập (nếu chưa duyệt)
-   [ ] Xóa phiếu nhập
-   [ ] Duyệt phiếu nhập (cập nhật tồn kho)
-   [ ] In phiếu nhập

#### UI Components:

-   [ ] Dialog thêm phiếu (có table động thêm items)
-   [ ] Status badge (Draft/Approved)
-   [ ] Print template

---

### 4. 📤 Quản Lý Xuất Kho (Inventory Out)

-   **Route**: `/admin/inventory-out`
-   **Controller**: `InventoryOutController.php`
-   **Model**: `InventoryIssue.php`
-   **View**: `app/views/inventory-out/`

#### Chức năng:

-   [ ] Hiển thị danh sách phiếu xuất
-   [ ] Tạo phiếu xuất (dialog)
-   [ ] Xem chi tiết
-   [ ] Sửa/Xóa phiếu xuất
-   [ ] Duyệt phiếu xuất (trừ tồn kho)

---

### 5. 🪑 Quản Lý Bàn (Tables)

-   **Route**: `/admin/table`
-   **Controller**: `TableController.php`
-   **Model**: `Table.php` (đã có)
-   **View**: `app/views/table/`

#### Chức năng:

-   [x] Cấu trúc cơ bản
-   [ ] Hiển thị danh sách bàn (grid view với status)
-   [ ] Thêm bàn mới (dialog)
-   [ ] Sửa thông tin bàn (dialog)
-   [ ] Xóa bàn
-   [ ] Xem trạng thái bàn (Available/Occupied/Reserved)
-   [ ] Chuyển trạng thái bàn
-   [ ] Sơ đồ bàn visual

#### UI Components:

-   [ ] Card grid với color-coded status
-   [ ] Dialog form đơn giản
-   [ ] Floor plan view (optional)

---

### 6. 📝 Quản Lý Đơn Hàng (Orders)

-   **Route**: `/admin/order`
-   **Controller**: `OrderController.php`
-   **Model**: `CustomerOrder.php` (đã có)
-   **View**: `app/views/order/`

#### Chức năng:

-   [x] Cấu trúc cơ bản
-   [ ] Hiển thị danh sách đơn hàng
-   [ ] Tạo đơn hàng mới (dialog với select món, bàn)
-   [ ] Xem chi tiết đơn hàng
-   [ ] Cập nhật trạng thái đơn (Pending/Cooking/Served/Completed)
-   [ ] Thanh toán đơn hàng
-   [ ] In hóa đơn
-   [ ] Hủy đơn hàng

#### UI Components:

-   [ ] DataTable với filters status
-   [ ] Dialog tạo order (select món, số lượng)
-   [ ] Status workflow buttons
-   [ ] Invoice print template

---

### 7. 💰 Quản Lý Chi Phí (Expenses)

-   **Route**: `/admin/expense`
-   **Controller**: `ExpenseController.php`
-   **Model**: `Expense.php`
-   **View**: `app/views/expense/`

#### Chức năng:

-   [ ] Hiển thị danh sách chi phí
-   [ ] Thêm chi phí mới (dialog)
-   [ ] Sửa chi phí (dialog)
-   [ ] Xóa chi phí
-   [ ] Phân loại chi phí (Rent/Utilities/Salary/Other)
-   [ ] Upload hóa đơn/chứng từ

#### UI Components:

-   [ ] DataTable với filter theo loại
-   [ ] Dialog form
-   [ ] File upload component

---

### 8. 📊 Báo Cáo (Reports)

-   **Route**: `/admin/report`
-   **Controller**: `ReportController.php`
-   **View**: `app/views/report/`

#### Chức năng:

-   [ ] Báo cáo doanh thu (theo ngày/tháng/năm)
-   [ ] Báo cáo chi phí
-   [ ] Báo cáo lợi nhuận
-   [ ] Báo cáo món ăn bán chạy
-   [ ] Báo cáo tồn kho
-   [ ] Export PDF/Excel
-   [ ] Charts và graphs

#### UI Components:

-   [ ] Date range picker
-   [ ] Chart.js integration
-   [ ] Summary cards
-   [ ] Export buttons

---

### 9. 👥 Quản Lý Người Dùng (Users)

-   **Route**: `/admin/user`
-   **Controller**: `UserController.php`
-   **Model**: `User.php` (đã có)
-   **View**: `app/views/user/`

#### Chức năng:

-   [ ] Hiển thị danh sách user
-   [ ] Thêm user mới (dialog)
-   [ ] Sửa thông tin user (dialog)
-   [ ] Xóa user
-   [ ] Đổi mật khẩu
-   [ ] Phân quyền (Admin/Manager/User)
-   [ ] Kích hoạt/Vô hiệu hóa tài khoản

#### UI Components:

-   [ ] DataTable
-   [ ] Dialog form
-   [ ] Role badges
-   [ ] Status toggle

---

### 10. 🎨 UI/UX Components Chung

-   [x] Dialog component (reusable)
-   [x] DataTable component với:
    -   Pagination
    -   Search
    -   Sort
    -   Filters
-   [x] Toast notifications
-   [x] Confirm dialog
-   [x] Loading states
-   [x] Form validation
-   [x] Responsive design

---

## 🔧 Technical Stack

### Frontend:

-   ✅ Shadcn UI (CSS variables)
-   ✅ Bootstrap Icons
-   [ ] Alpine.js hoặc Vanilla JS cho interactivity
-   [ ] Chart.js cho báo cáo
-   [ ] DataTables.js hoặc custom implementation

### Backend:

-   ✅ PHP MVC Architecture
-   ✅ JWT Authentication
-   ✅ MySQL Database
-   [ ] PDO prepared statements
-   [ ] AJAX for async operations

---

## 📝 Database Schema Cần Bổ Sung

```sql
-- Expense table (ĐÃ CẬP NHẬT)
CREATE TABLE expense (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    category ENUM('rent','utilities','salary','supplies','marketing','maintenance','other'),
    amount DECIMAL(14,2) NOT NULL,
    description TEXT,
    receipt_file VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Inventory stock (ĐÃ CẬP NHẬT - tồn kho hiện tại)
CREATE TABLE inventory_stock (
    ingredient_id INT PRIMARY KEY,
    quantity DECIMAL(10,3) DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ingredient_id) REFERENCES ingredient(id)
);
```

---

## 🚀 Thứ Tự Ưu Tiên Phát Triển

### Phase 1: Core Management (Tuần 1-2)

1. ✅ Setup cơ bản
2. Quản lý nguyên liệu (hoàn thiện)
3. Quản lý món ăn
4. Quản lý bàn

### Phase 2: Inventory & Orders (Tuần 3-4)

5. Quản lý nhập kho
6. Quản lý xuất kho
7. Quản lý đơn hàng

### Phase 3: Finance & Reports (Tuần 5)

8. Quản lý chi phí
9. Báo cáo cơ bản

### Phase 4: Users & Polish (Tuần 6)

10. Quản lý người dùng
11. UI/UX improvements
12. Testing & bug fixes

---

## 📌 Ghi Chú Kỹ Thuật

### Dialog Pattern:

```javascript
// Mở dialog thêm mới
function openAddDialog() {
    document.getElementById("dialogOverlay").classList.add("active");
    document.getElementById("formDialog").classList.add("active");
}

// Đóng dialog
function closeDialog() {
    document.getElementById("dialogOverlay").classList.remove("active");
    document.getElementById("formDialog").classList.remove("active");
}
```

### AJAX Pattern:

```javascript
// Submit form qua AJAX
function submitForm(formData) {
    fetch(BASE_URL + "/admin/ingredient/store", {
        method: "POST",
        body: formData,
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                showToast("Thành công!", "success");
                closeDialog();
                reloadTable();
            }
        });
}
```

---

## 🎯 Mục Tiêu Cuối Cùng

-   ✅ UI đẹp mắt, hiện đại theo Shadcn style
-   ✅ Tất cả thao tác thêm/sửa dùng dialog
-   ✅ Responsive design
-   ✅ Fast & smooth UX
-   ✅ Code clean, maintainable theo MVC
-   ✅ Security (JWT, input validation)

---

## 📅 Cập Nhật Tiến Độ

-   **Ngày tạo**: 26/11/2025
-   **Lần cập nhật cuối**: 26/11/2025
-   **Tiến độ**: 15% (Ingredient Module hoàn thành)

### Hoàn Thành:

-   [x] Setup MVC structure
-   [x] JWT Authentication
-   [x] Dashboard layout
-   [x] Sidebar navigation
-   [x] Base controllers
-   [x] **Quản lý Nguyên liệu (100%)**
    -   [x] Model với CRUD methods
    -   [x] Controller với API endpoints
    -   [x] View với DataTable, Dialog
    -   [x] Validation & Error handling
    -   [x] Low stock alerts
-   [x] **UI Components (100%)**
    -   [x] Dialog system
    -   [x] Toast notifications
    -   [x] Form validation
    -   [x] Pagination
    -   [x] Responsive tables
-   [x] **Database Schema Updates**
    -   [x] inventory_stock table
    -   [x] expense table enhancements

### Đang Làm:

-   [ ] Menu Item Management (0%)

### Tiếp Theo:

-   Table Management
-   Inventory In/Out
-   Order Management
-   Expense Management
-   Reports
-   User Management
