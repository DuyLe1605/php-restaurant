<?php
/**
 * Test QR Order System
 * Chạy file này để kiểm tra hệ thống đặt món QR
 * URL: http://localhost/restaurant/test_qr_system.php
 */

require_once 'config/config.php';
require_once 'config/database.php';

$db = Database::getInstance()->getConnection();

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Test QR Order System</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 1000px; margin: 0 auto; }
        .success { color: #059669; background: #d1fae5; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: #dc2626; background: #fee2e2; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .info { color: #2563eb; background: #dbeafe; padding: 10px; border-radius: 5px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .qr-link { display: inline-block; padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .qr-link:hover { background: #5a67d8; }
        h2 { color: #1f2937; border-bottom: 2px solid #667eea; padding-bottom: 10px; margin-top: 30px; }
    </style>
</head>
<body>
    <h1>🧪 Test QR Order System</h1>
";

// 1. Check Database Tables
echo "<h2>1. Kiểm tra Database Tables</h2>";

$tables = ['restaurant_table', 'menu_item', 'customer_orders', 'customer_order_items'];
$allTablesExist = true;

foreach ($tables as $table) {
    try {
        $stmt = $db->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<div class='success'>✅ Bảng '$table' tồn tại</div>";
        } else {
            echo "<div class='error'>❌ Bảng '$table' KHÔNG tồn tại</div>";
            $allTablesExist = false;
        }
    } catch (PDOException $e) {
        echo "<div class='error'>❌ Lỗi kiểm tra bảng '$table': " . $e->getMessage() . "</div>";
        $allTablesExist = false;
    }
}

if (!$allTablesExist) {
    echo "<div class='info'>💡 Vui lòng chạy file: database/customer_orders_migration.sql</div>";
}

// 2. Check Tables with QR Codes
echo "<h2>2. Kiểm tra QR Code của các bàn</h2>";

try {
    $stmt = $db->query("SELECT id, table_number, capacity, status, qr_token FROM restaurant_table ORDER BY table_number");
    $tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($tables)) {
        echo "<div class='error'>❌ Không có bàn nào trong database</div>";
        echo "<div class='info'>💡 Vui lòng tạo bàn qua admin panel</div>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Số Bàn</th><th>Sức Chứa</th><th>Trạng Thái</th><th>QR Token</th><th>Action</th></tr>";
        
        $missingQR = 0;
        foreach ($tables as $table) {
            $qrStatus = !empty($table['qr_token']) 
                ? "<span style='color: #059669'>✅ Có</span>" 
                : "<span style='color: #dc2626'>❌ Không có</span>";
            
            if (empty($table['qr_token'])) {
                $missingQR++;
            }
            
            echo "<tr>";
            echo "<td>{$table['id']}</td>";
            echo "<td>Bàn {$table['table_number']}</td>";
            echo "<td>{$table['capacity']} người</td>";
            echo "<td>{$table['status']}</td>";
            echo "<td>{$qrStatus}</td>";
            echo "<td>";
            
            if (!empty($table['qr_token'])) {
                $url = BASE_URL . "/customer-order/scan/" . $table['qr_token'];
                echo "<a href='$url' class='qr-link' target='_blank'>🔗 Test QR</a>";
            } else {
                echo "<span style='color: #6b7280'>Chưa có QR</span>";
            }
            
            echo "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        if ($missingQR > 0) {
            echo "<div class='info'>💡 $missingQR bàn chưa có QR code. Tạo QR bằng cách:</div>";
            echo "<pre>UPDATE restaurant_table 
SET qr_token = CONCAT('TABLE-', UPPER(SUBSTR(MD5(RAND()), 1, 16)))
WHERE qr_token IS NULL OR qr_token = '';</pre>";
        }
    }
} catch (PDOException $e) {
    echo "<div class='error'>❌ Lỗi: " . $e->getMessage() . "</div>";
}

// 3. Check Menu Items
echo "<h2>3. Kiểm tra Menu Items</h2>";

try {
    $stmt = $db->query("SELECT COUNT(*) as total FROM menu_item");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['total'] > 0) {
        echo "<div class='success'>✅ Có {$result['total']} món ăn trong menu</div>";
        
        $stmt = $db->query("SELECT id, code, name, price FROM menu_item LIMIT 10");
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table>";
        echo "<tr><th>Mã</th><th>Tên Món</th><th>Giá</th></tr>";
        foreach ($items as $item) {
            echo "<tr>";
            echo "<td>{$item['code']}</td>";
            echo "<td>{$item['name']}</td>";
            echo "<td>" . number_format($item['price']) . " VNĐ</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='error'>❌ Chưa có món ăn nào</div>";
        echo "<div class='info'>💡 Chạy file database/customer_orders_migration.sql để thêm món mẫu</div>";
    }
} catch (PDOException $e) {
    echo "<div class='error'>❌ Lỗi: " . $e->getMessage() . "</div>";
}

// 4. Check JWT Config
echo "<h2>4. Kiểm tra JWT Configuration</h2>";

if (defined('JWT_SECRET_KEY')) {
    echo "<div class='success'>✅ JWT_SECRET_KEY: " . substr(JWT_SECRET_KEY, 0, 20) . "...</div>";
} else {
    echo "<div class='error'>❌ JWT_SECRET_KEY chưa được định nghĩa</div>";
}

if (defined('JWT_CUSTOMER_EXPIRATION')) {
    $hours = JWT_CUSTOMER_EXPIRATION / 3600;
    echo "<div class='success'>✅ JWT_CUSTOMER_EXPIRATION: " . JWT_CUSTOMER_EXPIRATION . " giây ($hours giờ)</div>";
} else {
    echo "<div class='error'>❌ JWT_CUSTOMER_EXPIRATION chưa được định nghĩa</div>";
}

// 5. Check Recent Orders
echo "<h2>5. Đơn hàng gần đây</h2>";

try {
    $stmt = $db->query("
        SELECT co.*, rt.table_number 
        FROM customer_orders co
        JOIN restaurant_table rt ON co.table_id = rt.id
        ORDER BY co.created_at DESC 
        LIMIT 5
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($orders)) {
        echo "<div class='info'>ℹ️ Chưa có đơn hàng nào</div>";
    } else {
        echo "<table>";
        echo "<tr><th>ID</th><th>Bàn</th><th>Khách</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thời gian</th></tr>";
        foreach ($orders as $order) {
            echo "<tr>";
            echo "<td>#{$order['id']}</td>";
            echo "<td>Bàn {$order['table_number']}</td>";
            echo "<td>{$order['customer_name']}</td>";
            echo "<td>" . number_format($order['total_amount']) . " VNĐ</td>";
            echo "<td>{$order['status']}</td>";
            echo "<td>{$order['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "<div class='error'>❌ Lỗi: " . $e->getMessage() . "</div>";
}

// 6. Test Links
echo "<h2>6. Test Links</h2>";

echo "<div class='info'>";
echo "<p>🔗 <a href='" . BASE_URL . "/admin/table' target='_blank'>Quản lý bàn (Admin)</a></p>";
echo "<p>🔗 <a href='" . BASE_URL . "/admin/menuitem' target='_blank'>Quản lý menu (Admin)</a></p>";

// Get first table with QR
try {
    $stmt = $db->query("SELECT qr_token FROM restaurant_table WHERE qr_token IS NOT NULL AND qr_token != '' LIMIT 1");
    $firstTable = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($firstTable) {
        $testUrl = BASE_URL . "/customer-order/scan/" . $firstTable['qr_token'];
        echo "<p>🔗 <a href='$testUrl' target='_blank' class='qr-link'>🧪 Test Scan QR Code</a></p>";
    }
} catch (Exception $e) {
    // Silent fail
}

echo "</div>";

// 7. Quick Fix Buttons
echo "<h2>7. Quick Actions</h2>";
echo "<div class='info'>";
echo "<p>Nếu có vấn đề, thử các action sau:</p>";
echo "<ol>";
echo "<li>Chạy migration: <code>mysql -u root -p restaurant < database/customer_orders_migration.sql</code></li>";
echo "<li>Tạo QR cho tất cả bàn: Chạy query UPDATE ở mục 2</li>";
echo "<li>Kiểm tra file JWT helper: <code>helpers/JWT.php</code></li>";
echo "<li>Xem logs: Browser Console (F12) và PHP error logs</li>";
echo "</ol>";
echo "</div>";

echo "<hr style='margin: 30px 0;'>";
echo "<p style='text-align: center; color: #6b7280;'>Test completed at " . date('Y-m-d H:i:s') . "</p>";

echo "</body></html>";
?>
