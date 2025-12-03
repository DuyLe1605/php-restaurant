# ⚡ KHẮC PHỤC LỖI NGAY

## Lỗi hiện tại

```
SyntaxError: Unexpected token '<', "<!DOCTYPE "... is not valid JSON
```

## Nguyên nhân

API đang trả về HTML (error page) thay vì JSON → Database chưa được tạo hoặc thiếu bảng

## ✅ GIẢI PHÁP (chọn 1 trong 2)

### Cách 1: Import qua Script PHP (NHANH NHẤT)

1. Mở trình duyệt, truy cập:

    ```
    http://localhost/restaurant/import_complete_database.php
    ```

2. Click nút **"XÁC NHẬN - Tạo Database Mới"**

3. Chờ 5-10 giây

4. Sau khi hoàn tất, click **"Đăng nhập Admin"**

5. Login với:

    - Username: `admin`
    - Password: `admin123`

6. Vào trang Ingredient để kiểm tra

---

### Cách 2: Import qua phpMyAdmin

1. Mở http://localhost/phpmyadmin

2. Click **"New"** (tạo database mới)

    - Tên: `restaurant`
    - Collation: `utf8mb4_unicode_ci`

3. Click tab **"Import"**

4. Click **"Choose File"**, chọn:

    ```
    c:\xampp\htdocs\restaurant\database\complete_schema.sql
    ```

5. Click **"Go"** ở cuối trang

6. Chờ import xong (30 giây - 1 phút)

7. Truy cập: http://localhost/restaurant/admin/login

---

## 🧪 Kiểm tra Database

Sau khi import, test database:

```
http://localhost/restaurant/test_ingredient.php
```

Nếu thấy "✅ Tất cả tests đều PASS!" → Database OK!

---

## 🐛 Nếu vẫn lỗi

### Lỗi: "Can't connect to MySQL"

-   Mở XAMPP Control Panel
-   Click **"Start"** cho MySQL
-   Đợi đèn MySQL chuyển sang màu xanh

### Lỗi: "Access denied"

-   Mở file `config/database.php`
-   Kiểm tra:
    ```php
    define('DB_USER', 'root');
    define('DB_PASS', 'root');  // Hoặc '' nếu không có password
    ```

### Lỗi: "Table doesn't exist"

-   Database chưa được import đúng
-   Làm lại bước import

---

## 📝 Checklist

-   [ ] XAMPP đang chạy (Apache + MySQL)
-   [ ] Database `restaurant` đã được tạo
-   [ ] File `complete_schema.sql` đã được import
-   [ ] Test page hiển thị "✅ Tất cả tests đều PASS!"
-   [ ] Login thành công với admin/admin123
-   [ ] Trang ingredient hiển thị danh sách (không còn lỗi JSON)

---

## 🎯 Sau khi sửa xong

1. **Clear browser cache** (Ctrl + F5)
2. **Reload trang ingredient**
3. **Check Console** (F12) - không còn lỗi đỏ
4. **Thử thêm/sửa/xóa ingredient** để kiểm tra

---

**Thời gian sửa: 2-3 phút**
