<?php
/**
 * Script chạy migration sửa lỗi schema
 * Chạy file này để cập nhật database
 * URL: http://localhost/restaurant/run_fix_migration.php
 */

// Bật hiển thị lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cấu hình database
define('DB_HOST', 'localhost');
define('DB_NAME', 'restaurant');
define('DB_USER', 'root');
define('DB_PASS', 'root');

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Database Migration - Fix Schema</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .step {
            background: #f8f9fa;
            padding: 10px 15px;
            margin: 10px 0;
            border-left: 4px solid #007bff;
        }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 13px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔧 Database Migration - Sửa lỗi Schema</h1>";

try {
    // Kết nối database
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ]);
    
    echo "<div class='success'>✅ Kết nối database thành công!</div>";
    
    // Đọc file migration
    $sqlFile = __DIR__ . '/database/fix_schema_migration.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("Không tìm thấy file migration: {$sqlFile}");
    }
    
    $sql = file_get_contents($sqlFile);
    
    echo "<div class='info'>📄 Đã đọc file migration: fix_schema_migration.sql</div>";
    
    // Tách các câu lệnh SQL
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && 
                   !preg_match('/^--/', $stmt) && 
                   !preg_match('/^\/\*/', $stmt);
        }
    );
    
    echo "<div class='info'>📊 Tìm thấy " . count($statements) . " câu lệnh SQL</div>";
    
    // Thực thi từng câu lệnh
    $successCount = 0;
    $errorCount = 0;
    $results = [];
    
    foreach ($statements as $index => $statement) {
        $statement = trim($statement);
        if (empty($statement)) continue;
        
        try {
            $stmt = $pdo->prepare($statement);
            $stmt->execute();
            
            // Lấy kết quả nếu có
            if ($stmt->columnCount() > 0) {
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($result)) {
                    $results[] = $result;
                }
            }
            
            $successCount++;
            
            // Hiển thị một số câu lệnh quan trọng
            if (stripos($statement, 'ALTER TABLE') !== false || 
                stripos($statement, 'CREATE TABLE') !== false) {
                $shortStatement = substr($statement, 0, 100);
                echo "<div class='step'>✅ " . htmlspecialchars($shortStatement) . "...</div>";
            }
            
        } catch (PDOException $e) {
            $errorCount++;
            
            // Bỏ qua lỗi "duplicate column" và "table already exists"
            if (stripos($e->getMessage(), 'Duplicate column') !== false ||
                stripos($e->getMessage(), 'Duplicate key') !== false ||
                stripos($e->getMessage(), 'already exists') !== false) {
                $successCount++;
                echo "<div class='step'>⚠️ " . htmlspecialchars(substr($statement, 0, 100)) . "... (Đã tồn tại, bỏ qua)</div>";
            } else {
                echo "<div class='error'><strong>Lỗi câu lệnh #" . ($index + 1) . ":</strong><br>";
                echo htmlspecialchars($e->getMessage()) . "<br>";
                echo "<pre>" . htmlspecialchars(substr($statement, 0, 200)) . "...</pre>";
                echo "</div>";
            }
        }
    }
    
    echo "<div class='success'>";
    echo "<h3>✅ Migration hoàn thành!</h3>";
    echo "<p>Thành công: <strong>{$successCount}</strong> câu lệnh</p>";
    if ($errorCount > 0) {
        echo "<p>Lỗi: <strong>{$errorCount}</strong> câu lệnh (có thể bỏ qua nếu là lỗi trùng lặp)</p>";
    }
    echo "</div>";
    
    // Hiển thị kết quả kiểm tra
    if (!empty($results)) {
        echo "<div class='info'><h3>📊 Kiểm tra kết quả:</h3>";
        foreach ($results as $result) {
            echo "<pre>" . print_r($result, true) . "</pre>";
        }
        echo "</div>";
    }
    
    // Kiểm tra cấu trúc bảng sau khi migration
    echo "<div class='info'><h3>🔍 Kiểm tra cấu trúc bảng:</h3>";
    
    // Kiểm tra menu_item
    $stmt = $pdo->query("DESCRIBE menu_item");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h4>Bảng menu_item:</h4>";
    echo "<pre>";
    foreach ($columns as $col) {
        echo sprintf("%-20s %-30s %s\n", $col['Field'], $col['Type'], $col['Null']);
    }
    echo "</pre>";
    
    // Kiểm tra restaurant_table
    $stmt = $pdo->query("DESCRIBE restaurant_table");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<h4>Bảng restaurant_table:</h4>";
    echo "<pre>";
    foreach ($columns as $col) {
        echo sprintf("%-20s %-30s %s\n", $col['Field'], $col['Type'], $col['Null']);
    }
    echo "</pre>";
    
    // Đếm số bản ghi
    $stmt = $pdo->query("SELECT 
        (SELECT COUNT(*) FROM menu_item) as menu_items,
        (SELECT COUNT(*) FROM restaurant_table) as tables,
        (SELECT COUNT(*) FROM customer_orders) as customer_orders");
    $counts = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h4>Số lượng bản ghi:</h4>";
    echo "<pre>";
    echo "Menu items: " . $counts['menu_items'] . "\n";
    echo "Tables: " . $counts['tables'] . "\n";
    echo "Customer orders: " . $counts['customer_orders'] . "\n";
    echo "</pre>";
    
    echo "</div>";
    
    echo "<div class='success'>";
    echo "<h3>🎉 Hoàn tất!</h3>";
    echo "<p>Database đã được cập nhật thành công. Bạn có thể:</p>";
    echo "<ul>";
    echo "<li>Truy cập trang admin để kiểm tra</li>";
    echo "<li>Kiểm tra chức năng menu items</li>";
    echo "<li>Kiểm tra hệ thống QR code</li>";
    echo "</ul>";
    echo "<a href='/restaurant/admin/menuitem' class='btn'>Đi tới Quản lý Menu</a> ";
    echo "<a href='/restaurant/admin/table' class='btn'>Đi tới Quản lý Bàn</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Lỗi kết nối database</h3>";
    echo "<p><strong>Chi tiết lỗi:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>Kiểm tra:</strong></p>";
    echo "<ul>";
    echo "<li>XAMPP đã khởi động chưa?</li>";
    echo "<li>MySQL service đang chạy?</li>";
    echo "<li>Database 'restaurant' đã được tạo chưa?</li>";
    echo "<li>Username/password database đúng chưa? (root/root)</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Lỗi</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "
    </div>
</body>
</html>";
?>
