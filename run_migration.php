<?php
/**
 * Run Migration - Tạo bảng customer_orders
 * Chạy file này một lần: http://localhost/restaurant/run_migration.php
 */

require_once 'config/config.php';
require_once 'config/database.php';

$db = Database::getInstance()->getConnection();

echo "<!DOCTYPE html>
<html lang='vi'>
<head>
    <meta charset='UTF-8'>
    <title>Run Migration</title>
    <style>
        body { font-family: Arial; padding: 20px; max-width: 900px; margin: 0 auto; }
        .success { color: #059669; background: #d1fae5; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .error { color: #dc2626; background: #fee2e2; padding: 10px; border-radius: 5px; margin: 10px 0; }
        pre { background: #f3f4f6; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🔧 Run Database Migration</h1>
";

try {
    // 1. Tạo bảng customer_orders
    echo "<h2>1. Tạo bảng customer_orders</h2>";
    $sql = "CREATE TABLE IF NOT EXISTS customer_orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        table_id INT NOT NULL,
        customer_name VARCHAR(100) NOT NULL,
        status ENUM('pending', 'confirmed', 'cooking', 'served', 'completed', 'cancelled') DEFAULT 'pending',
        total_amount DECIMAL(14,2) DEFAULT 0,
        note TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (table_id) REFERENCES restaurant_table(id),
        INDEX idx_table (table_id),
        INDEX idx_status (status),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $db->exec($sql);
    echo "<div class='success'>✅ Bảng customer_orders đã tạo thành công</div>";
    
    // 2. Tạo bảng customer_order_items
    echo "<h2>2. Tạo bảng customer_order_items</h2>";
    $sql = "CREATE TABLE IF NOT EXISTS customer_order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        menu_item_id INT NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        price DECIMAL(14,2) NOT NULL,
        note TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
        FOREIGN KEY (menu_item_id) REFERENCES menu_item(id),
        INDEX idx_order (order_id),
        INDEX idx_menu_item (menu_item_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $db->exec($sql);
    echo "<div class='success'>✅ Bảng customer_order_items đã tạo thành công</div>";
    
    // 3. Tạo triggers
    echo "<h2>3. Tạo Triggers</h2>";
    
    // Drop existing triggers first
    $db->exec("DROP TRIGGER IF EXISTS calculate_order_total_insert");
    $db->exec("DROP TRIGGER IF EXISTS calculate_order_total_update");
    $db->exec("DROP TRIGGER IF EXISTS calculate_order_total_delete");
    
    // Create triggers
    $db->exec("
        CREATE TRIGGER calculate_order_total_insert
        AFTER INSERT ON customer_order_items
        FOR EACH ROW
        BEGIN
            UPDATE customer_orders 
            SET total_amount = (
                SELECT SUM(quantity * price) 
                FROM customer_order_items 
                WHERE order_id = NEW.order_id
            )
            WHERE id = NEW.order_id;
        END
    ");
    
    $db->exec("
        CREATE TRIGGER calculate_order_total_update
        AFTER UPDATE ON customer_order_items
        FOR EACH ROW
        BEGIN
            UPDATE customer_orders 
            SET total_amount = (
                SELECT SUM(quantity * price) 
                FROM customer_order_items 
                WHERE order_id = NEW.order_id
            )
            WHERE id = NEW.order_id;
        END
    ");
    
    $db->exec("
        CREATE TRIGGER calculate_order_total_delete
        AFTER DELETE ON customer_order_items
        FOR EACH ROW
        BEGIN
            UPDATE customer_orders 
            SET total_amount = (
                SELECT COALESCE(SUM(quantity * price), 0) 
                FROM customer_order_items 
                WHERE order_id = OLD.order_id
            )
            WHERE id = OLD.order_id;
        END
    ");
    
    echo "<div class='success'>✅ Tạo 3 triggers thành công</div>";
    
    // 4. Insert sample menu
    echo "<h2>4. Thêm dữ liệu mẫu menu</h2>";
    $menuData = [
        ['M001', 'Phở Bò', 50000, 'Phở bò truyền thống với nước dùng hầm xương'],
        ['M002', 'Bún Chả', 45000, 'Bún chả Hà Nội với thịt nướng thơm ngon'],
        ['M003', 'Cơm Tấm', 40000, 'Cơm tấm sườn bì chả'],
        ['M004', 'Bánh Mì', 25000, 'Bánh mì thịt nguội pate'],
        ['M005', 'Gỏi Cuốn', 35000, 'Gỏi cuốn tôm thịt'],
        ['M006', 'Nem Rán', 30000, 'Nem rán giòn rụm'],
        ['M007', 'Trà Đá', 5000, 'Trà đá mát lạnh'],
        ['M008', 'Nước Ngọt', 15000, 'Coca, Pepsi, 7Up'],
    ];
    
    $insertCount = 0;
    foreach ($menuData as $item) {
        $stmt = $db->prepare("INSERT IGNORE INTO menu_item (code, name, price, description) VALUES (?, ?, ?, ?)");
        if ($stmt->execute($item)) {
            $insertCount++;
        }
    }
    
    echo "<div class='success'>✅ Đã thêm $insertCount món ăn mẫu</div>";
    
    // 5. Generate QR tokens if needed
    echo "<h2>5. Tạo QR tokens cho các bàn</h2>";
    $sql = "UPDATE restaurant_table 
            SET qr_token = CONCAT('TABLE-', UPPER(SUBSTR(MD5(CONCAT(id, RAND(), NOW())), 1, 16))),
                qr_generated_at = NOW()
            WHERE qr_token IS NULL OR qr_token = '' OR LENGTH(qr_token) < 10";
    
    $stmt = $db->exec($sql);
    echo "<div class='success'>✅ Đã tạo QR token cho các bàn</div>";
    
    // 6. Summary
    echo "<hr><h2>📊 Tổng Kết</h2>";
    
    $tables = $db->query("SELECT COUNT(*) as count FROM restaurant_table")->fetch();
    $menu = $db->query("SELECT COUNT(*) as count FROM menu_item")->fetch();
    $orders = $db->query("SELECT COUNT(*) as count FROM customer_orders")->fetch();
    
    echo "<ul>";
    echo "<li><strong>Số bàn:</strong> " . $tables['count'] . "</li>";
    echo "<li><strong>Số món ăn:</strong> " . $menu['count'] . "</li>";
    echo "<li><strong>Số đơn hàng:</strong> " . $orders['count'] . "</li>";
    echo "</ul>";
    
    echo "<div class='success'>";
    echo "<h3>✅ Migration hoàn tất!</h3>";
    echo "<p>Bây giờ bạn có thể test hệ thống:</p>";
    echo "<ul>";
    echo "<li><a href='test_scan.php'>Test Scan QR</a></li>";
    echo "<li><a href='test_qr_system.php'>Test Full System</a></li>";
    echo "<li><a href='admin/table'>Quản lý bàn (Admin)</a></li>";
    echo "</ul>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Lỗi khi chạy migration:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "</div>";
}

echo "</body></html>";
?>
