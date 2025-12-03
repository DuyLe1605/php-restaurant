<?php
/**
 * Script import database hoàn chỉnh
 * URL: http://localhost/restaurant/import_complete_database.php
 * 
 * CẢNH BÁO: Script này sẽ XÓA database cũ và tạo lại từ đầu!
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cấu hình
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'restaurant');

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Database - Restaurant System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        .warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .warning h3 {
            color: #856404;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .warning ul {
            margin-left: 20px;
            color: #856404;
        }
        .warning li {
            margin: 5px 0;
        }
        .success {
            background: #d4edda;
            border: 2px solid #28a745;
            color: #155724;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .error {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .info {
            background: #d1ecf1;
            border: 2px solid #17a2b8;
            color: #0c5460;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .step {
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #667eea;
            margin: 10px 0;
            border-radius: 5px;
        }
        .step-title {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }
        .btn {
            display: inline-block;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f85032 0%, #e73827 100%);
            box-shadow: 0 4px 15px rgba(248, 80, 50, 0.4);
        }
        .btn-danger:hover {
            box-shadow: 0 6px 20px rgba(248, 80, 50, 0.6);
        }
        .btn-group {
            text-align: center;
            margin-top: 30px;
        }
        pre {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            font-size: 14px;
            line-height: 1.6;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        table th {
            background: #667eea;
            color: white;
            font-weight: bold;
        }
        table tr:hover {
            background: #f8f9fa;
        }
        .progress-bar {
            width: 100%;
            height: 30px;
            background: #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            margin: 20px 0;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        .icon {
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍽️ Restaurant Database Import</h1>
            <p>Hệ thống quản lý nhà hàng - Complete Schema v3.0</p>
        </div>
        
        <div class="content">
<?php

if (!isset($_GET['confirm'])) {
    // Hiển thị trang xác nhận
    ?>
    <div class="warning">
        <h3><span class="icon">⚠️</span> CẢNH BÁO QUAN TRỌNG</h3>
        <ul>
            <li><strong>Script này sẽ XÓA hoàn toàn database "restaurant" hiện tại</strong></li>
            <li>Tất cả dữ liệu cũ sẽ bị mất (đơn hàng, menu, bàn, v.v.)</li>
            <li>Database mới sẽ được tạo với dữ liệu mẫu</li>
            <li>Chỉ nên sử dụng khi bạn muốn reset toàn bộ hệ thống</li>
        </ul>
    </div>
    
    <div class="info">
        <h3>📋 Những gì sẽ được tạo:</h3>
        <table>
            <tr>
                <th>Bảng</th>
                <th>Mô tả</th>
                <th>Dữ liệu mẫu</th>
            </tr>
            <tr>
                <td><strong>users</strong></td>
                <td>Người dùng hệ thống</td>
                <td>4 users (admin, manager, waiter, cashier)</td>
            </tr>
            <tr>
                <td><strong>category</strong></td>
                <td>Danh mục nguyên liệu</td>
                <td>5 categories</td>
            </tr>
            <tr>
                <td><strong>ingredient</strong></td>
                <td>Nguyên liệu</td>
                <td>12 ingredients</td>
            </tr>
            <tr>
                <td><strong>inventory_stock</strong></td>
                <td>Tồn kho</td>
                <td>12 records với số lượng ban đầu</td>
            </tr>
            <tr>
                <td><strong>menu_item</strong></td>
                <td>Món ăn</td>
                <td>12 món (Phở, Cơm tấm, Bún chả, v.v.)</td>
            </tr>
            <tr>
                <td><strong>recipe</strong></td>
                <td>Công thức món</td>
                <td>Công thức cho các món chính</td>
            </tr>
            <tr>
                <td><strong>restaurant_table</strong></td>
                <td>Bàn ăn (có QR code)</td>
                <td>10 bàn (B01-B10) với QR token</td>
            </tr>
            <tr>
                <td><strong>customer_orders</strong></td>
                <td>Đơn từ QR code</td>
                <td>Rỗng (sẵn sàng nhận đơn)</td>
            </tr>
            <tr>
                <td><strong>customer_order_items</strong></td>
                <td>Chi tiết đơn QR</td>
                <td>Rỗng</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: center; background: #f8f9fa;">
                    <em>+ 4 bảng khác (customer_order, order_item, revenue, inventory_log, audit_log)</em>
                </td>
            </tr>
        </table>
    </div>
    
    <div class="info">
        <h3>🔑 Thông tin đăng nhập:</h3>
        <pre>URL:      http://localhost/restaurant/admin/login

Username: admin
Password: admin123
Role:     Administrator (full access)

Username: manager
Password: admin123
Role:     Manager

Username: waiter
Password: admin123
Role:     User (Waiter)</pre>
    </div>
    
    <div class="info">
        <h3>✅ Yêu cầu:</h3>
        <ul>
            <li>XAMPP đã được khởi động (Apache + MySQL)</li>
            <li>MySQL port 3306 đang chạy</li>
            <li>User 'root' với password 'root' (hoặc chỉnh sửa trong file này)</li>
        </ul>
    </div>
    
    <div class="btn-group">
        <a href="?confirm=yes" class="btn btn-danger">
            🚀 XÁC NHẬN - Tạo Database Mới
        </a>
    </div>
    <?php
} else {
    // Thực hiện import
    echo '<div class="progress-bar"><div class="progress-fill" style="width: 10%">Đang kết nối...</div></div>';
    flush();
    
    try {
        // Kết nối MySQL (không chỉ định database)
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ]
        );
        
        echo '<div class="success"><strong>✅ Kết nối MySQL thành công!</strong></div>';
        
        // Đọc file SQL
        $sqlFile = __DIR__ . '/database/complete_schema.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception("Không tìm thấy file: database/complete_schema.sql");
        }
        
        $sql = file_get_contents($sqlFile);
        echo '<div class="info">📄 Đã đọc file: complete_schema.sql (' . number_format(strlen($sql)) . ' bytes)</div>';
        
        // Tách các câu lệnh
        $statements = array_filter(
            array_map('trim', explode(';', $sql)),
            function($stmt) {
                $stmt = trim($stmt);
                return !empty($stmt) && 
                       !preg_match('/^--/', $stmt);
            }
        );
        
        echo '<div class="info">📊 Tìm thấy ' . count($statements) . ' câu lệnh SQL</div>';
        
        // Thực thi
        $successCount = 0;
        $totalStatements = count($statements);
        
        foreach ($statements as $index => $statement) {
            $statement = trim($statement);
            if (empty($statement)) continue;
            
            try {
                $pdo->exec($statement);
                $successCount++;
                
                // Hiển thị progress
                $progress = round(($successCount / $totalStatements) * 100);
                
                // Hiển thị các câu lệnh quan trọng
                if (stripos($statement, 'CREATE TABLE') !== false) {
                    preg_match('/CREATE TABLE\s+(\w+)/i', $statement, $matches);
                    $tableName = $matches[1] ?? 'unknown';
                    echo '<div class="step">';
                    echo '<div class="step-title">✅ Tạo bảng: ' . htmlspecialchars($tableName) . '</div>';
                    echo '</div>';
                    flush();
                } elseif (stripos($statement, 'INSERT INTO') !== false) {
                    preg_match('/INSERT (?:IGNORE )?INTO\s+(\w+)/i', $statement, $matches);
                    $tableName = $matches[1] ?? 'unknown';
                    if ($index % 5 == 0) { // Chỉ hiển thị 1 số insert
                        echo '<div class="step">➕ Thêm dữ liệu vào: ' . htmlspecialchars($tableName) . '</div>';
                        flush();
                    }
                }
                
            } catch (PDOException $e) {
                // Bỏ qua lỗi database already exists
                if (stripos($e->getMessage(), 'database exists') === false) {
                    echo '<div class="error">❌ Lỗi: ' . htmlspecialchars($e->getMessage()) . '</div>';
                }
            }
        }
        
        echo '<div class="progress-bar"><div class="progress-fill" style="width: 100%">100% - Hoàn thành</div></div>';
        
        // Kiểm tra kết quả
        $pdo->exec("USE " . DB_NAME);
        
        echo '<div class="success">';
        echo '<h3>🎉 IMPORT THÀNH CÔNG!</h3>';
        echo '<p>Đã thực thi <strong>' . $successCount . '</strong> câu lệnh SQL</p>';
        echo '</div>';
        
        // Hiển thị thống kê
        echo '<div class="info">';
        echo '<h3>📊 Thống kê dữ liệu:</h3>';
        echo '<table>';
        echo '<tr><th>Bảng</th><th>Số bản ghi</th></tr>';
        
        $tables = ['users', 'category', 'ingredient', 'inventory_stock', 'menu_item', 
                   'recipe', 'restaurant_table', 'customer_orders', 'customer_order_items'];
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo '<tr><td>' . htmlspecialchars($table) . '</td><td>' . $count . '</td></tr>';
        }
        
        echo '</table>';
        echo '</div>';
        
        // Hiển thị sample QR tokens
        echo '<div class="info">';
        echo '<h3>🔗 Sample QR Tokens (Bàn ăn):</h3>';
        $stmt = $pdo->query("SELECT table_number, qr_token FROM restaurant_table LIMIT 5");
        $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo '<table>';
        echo '<tr><th>Bàn</th><th>QR URL</th></tr>';
        foreach ($tables as $table) {
            $url = 'http://localhost/restaurant/customer-order/scan/' . $table['qr_token'];
            echo '<tr>';
            echo '<td>' . htmlspecialchars($table['table_number']) . '</td>';
            echo '<td><small>' . htmlspecialchars($url) . '</small></td>';
            echo '</tr>';
        }
        echo '</table>';
        echo '</div>';
        
        // Buttons
        echo '<div class="btn-group">';
        echo '<a href="/restaurant/admin/login" class="btn">🔐 Đăng nhập Admin</a> ';
        echo '<a href="/restaurant/admin/menuitem" class="btn">📋 Quản lý Menu</a> ';
        echo '<a href="/restaurant/admin/table" class="btn">🪑 Quản lý Bàn</a>';
        echo '</div>';
        
    } catch (PDOException $e) {
        echo '<div class="error">';
        echo '<h3>❌ Lỗi kết nối MySQL</h3>';
        echo '<p><strong>Chi tiết:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<h4>Kiểm tra:</h4>';
        echo '<ul>';
        echo '<li>XAMPP đã khởi động chưa?</li>';
        echo '<li>MySQL service đang chạy?</li>';
        echo '<li>Username/password đúng chưa? (Mặc định: root/root)</li>';
        echo '<li>Port 3306 có bị chiếm không?</li>';
        echo '</ul>';
        echo '</div>';
    } catch (Exception $e) {
        echo '<div class="error">';
        echo '<h3>❌ Lỗi</h3>';
        echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '</div>';
    }
}
?>
        </div>
    </div>
</body>
</html>
