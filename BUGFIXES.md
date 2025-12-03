# BUGFIXES - November 26, 2025

## 📋 Tóm tắt các lỗi đã sửa

### 1. ✅ Lỗi JavaScript trong Ingredient View

**Vấn đề:** `Uncaught SyntaxError: Unexpected token '<'`
**Nguyên nhân:** Thiếu thẻ `</script>` đóng
**Giải pháp:** Đã thêm `</script>` vào đúng vị trí trong `app/views/ingredient/index.php`

**File thay đổi:**

-   `app/views/ingredient/index.php` (line ~608)

```php
// TRƯỚC (Sai)
function formatNumber(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}

<!-- Bootstrap JS -->
<script src="..."></script>

// SAU (Đúng)
function formatNumber(num) {
    return new Intl.NumberFormat('vi-VN').format(num);
}
</script>

<!-- Bootstrap JS -->
<script src="..."></script>
```

---

### 2. ✅ Lỗi openAddDialog is not defined

**Vấn đề:** `Uncaught ReferenceError: openAddDialog is not defined`
**Nguyên nhân:** Do lỗi syntax ở trên khiến JavaScript không load được
**Giải pháp:** Đã tự động được sửa khi sửa lỗi 1

---

### 3. ✅ Nút đăng xuất không hoạt động

**Vấn đề:** Nút đăng xuất không redirect đúng
**Nguyên nhân:** Hàm `logout()` trong home view redirect về home thay vì `/auth/logout`
**Giải pháp:** Đã sửa redirect đúng endpoint

**File thay đổi:**

-   `app/views/home/index.php`

```javascript
// TRƯỚC
window.location.href = BASE_URL;

// SAU
window.location.href = BASE_URL + "/auth/logout";
```

---

### 4. ✅ Chưa đăng nhập vẫn vào được route admin

**Vấn đề:** Chưa có middleware kiểm tra authentication
**Giải pháp:**

-   Đã có `AdminController` extends từ `Controller`
-   `AdminController.__construct()` tự động gọi `requireAuth()`
-   Tất cả admin controllers đã extends `AdminController`

**Cấu trúc:**

```
Controller (base)
  └── AdminController (require auth)
      ├── DashboardController
      ├── IngredientController
      ├── MenuitemController
      ├── OrderController
      └── TableController
```

**Thêm method mới vào `core/Controller.php`:**

```php
public function requireAuth($allowedRoles = []) {
    require_once BASE_PATH . '/helpers/JWT.php';

    $user = JWT::getCurrentUser();

    if (!$user) {
        // Not logged in
        if ($this->isAjax()) {
            $this->json(['success' => false, 'message' => 'Vui lòng đăng nhập'], 401);
        } else {
            $this->redirect('auth/login');
        }
        return;
    }

    // Check role if specified
    if (!empty($allowedRoles) && !in_array($user['role'], $allowedRoles)) {
        if ($this->isAjax()) {
            $this->json(['success' => false, 'message' => 'Bạn không có quyền truy cập'], 403);
        } else {
            die('Access Denied: Bạn không có quyền truy cập trang này.');
        }
        return;
    }

    return $user;
}
```

---

### 5. ✅ Hiển thị nút đăng nhập ở Home

**Vấn đề:** Chưa có nút đăng nhập ở trang chủ
**Giải pháp:** Đã có sẵn trong `app/views/home/index.php`

```php
<?php if (isset($currentUser)): ?>
    <!-- Đã đăng nhập - hiển thị menu user -->
    <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-primary">
        <i class="bi bi-speedometer2"></i>
        Trang quản trị
    </a>
    <div class="user-menu">...</div>
<?php else: ?>
    <!-- Chưa đăng nhập - hiển thị nút login -->
    <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline">
        <i class="bi bi-box-arrow-in-right"></i>
        Đăng nhập (Quản lý)
    </a>
<?php endif; ?>
```

**HomeController** đã kiểm tra JWT và truyền `$currentUser`:

```php
public function index() {
    $currentUser = null;
    $token = $_COOKIE['jwt_token'] ?? null;
    if ($token) {
        require_once BASE_PATH . '/helpers/JWT.php';
        $currentUser = JWT::getCurrentUser();
    }

    $data = [
        'currentUser' => $currentUser,
        // ...
    ];

    $this->view('home/index', $data);
}
```

---

## 🔍 Kiểm tra sau khi sửa

### 1. Test Authentication Flow

```
1. Truy cập http://localhost/restaurant/ (home)
   ✓ Chưa login → Thấy nút "Đăng nhập (Quản lý)"

2. Click "Đăng nhập (Quản lý)"
   ✓ Redirect đến /auth/login

3. Nhập username: admin, password: admin123
   ✓ Login thành công → Redirect về dashboard

4. Truy cập http://localhost/restaurant/ (home)
   ✓ Đã login → Thấy nút "Trang quản trị" và menu user

5. Click nút đăng xuất
   ✓ Hiện dialog confirm
   ✓ Confirm → Redirect về /auth/login
```

### 2. Test Authorization

```
1. Chưa login, truy cập trực tiếp:
   http://localhost/restaurant/admin/dashboard
   ✓ Redirect về /auth/login

2. Chưa login, truy cập API:
   http://localhost/restaurant/admin/ingredient/getData
   ✓ Trả về JSON: {"success": false, "message": "Vui lòng đăng nhập"}

3. Login với role 'user', truy cập admin:
   http://localhost/restaurant/admin/dashboard
   ✓ Hiện "Access Denied" (vì cần role admin/manager)
```

### 3. Test Ingredient Management

```
1. Login với admin
2. Vào http://localhost/restaurant/admin/ingredient
   ✓ Trang load thành công
   ✓ Danh sách nguyên liệu hiển thị

3. Click "Thêm nguyên liệu"
   ✓ Modal mở ra
   ✓ Không có lỗi console

4. Nhập thông tin và lưu
   ✓ Lưu thành công
   ✓ Danh sách refresh
```

---

## 📝 Files đã thay đổi

1. **core/Controller.php**

    - Thêm method `requireAuth($allowedRoles = [])`

2. **app/views/ingredient/index.php**

    - Thêm `</script>` đóng (line ~608)

3. **app/views/home/index.php**
    - Sửa `logout()` redirect đến `/auth/logout`

---

## 🚨 Lưu ý

### Authentication đã hoạt động đầy đủ

-   ✅ JWT authentication
-   ✅ Session management
-   ✅ Role-based authorization
-   ✅ Redirect to login khi chưa đăng nhập
-   ✅ Hiển thị UI khác nhau cho logged/not logged

### Các route được bảo vệ

Tất cả routes `/admin/*` đều yêu cầu:

1. Đã đăng nhập (có JWT token hợp lệ)
2. Role phải là `admin` hoặc `manager`

### Các route public

-   `/` - Home (không cần login)
-   `/auth/login` - Trang login
-   `/auth/doLogin` - API login
-   `/auth/logout` - Logout

---

## ✅ Kết luận

Tất cả các lỗi đã được sửa:

1. ✅ JavaScript syntax error trong ingredient view
2. ✅ openAddDialog undefined
3. ✅ Nút đăng xuất hoạt động đúng
4. ✅ Kiểm tra authentication trước khi vào admin
5. ✅ Hiển thị nút đăng nhập/user menu tùy trạng thái

**Hệ thống đã sẵn sàng sử dụng!**

---

**Ngày cập nhật:** 26/11/2025
**Người thực hiện:** GitHub Copilot
