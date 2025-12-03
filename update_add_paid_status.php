<?php
/**
 * Script thêm status 'paid' vào ENUM và cột payment_time
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "🔧 Đang cập nhật cột status...\n\n";
    
    // Kiểm tra cột payment_time có tồn tại chưa
    $stmt = $db->query("SHOW COLUMNS FROM customer_orders LIKE 'payment_time'");
    $paymentTimeExists = $stmt->rowCount() > 0;
    
    if (!$paymentTimeExists) {
        echo "➕ Thêm cột payment_time...\n";
        $sql = "ALTER TABLE customer_orders 
                ADD COLUMN payment_time TIMESTAMP NULL COMMENT 'Thời gian thanh toán' 
                AFTER total_amount";
        $db->exec($sql);
        echo "  ✅ Đã thêm cột payment_time\n\n";
    } else {
        echo "  ✓ Cột payment_time đã tồn tại\n\n";
    }
    
    // Cập nhật ENUM để thêm 'paid'
    echo "🔧 Cập nhật ENUM status để thêm 'paid'...\n";
    
    $sql = "ALTER TABLE customer_orders 
            MODIFY COLUMN status ENUM('pending','confirmed','preparing','served','paid','cancelled') 
            DEFAULT 'pending'";
    
    $db->exec($sql);
    
    echo "  ✅ Đã thêm 'paid' vào ENUM\n\n";
    
    // Kiểm tra kết quả
    echo "📋 Kiểm tra cột status:\n";
    $stmt = $db->query("SHOW COLUMNS FROM customer_orders LIKE 'status'");
    $column = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  - Type: {$column['Type']}\n";
    echo "  - Default: {$column['Default']}\n\n";
    
    // Thống kê
    echo "📊 Thống kê đơn hàng:\n";
    $stmt = $db->query("SELECT status, COUNT(*) as count FROM customer_orders GROUP BY status");
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($stats as $stat) {
        $statusDisplay = $stat['status'] === '' ? '(RỖNG)' : $stat['status'];
        echo "  - {$statusDisplay}: {$stat['count']} đơn\n";
    }
    
    echo "\n✅ Cập nhật hoàn tất!\n";
    echo "Giờ bạn có thể thanh toán và status sẽ chuyển thành 'paid'.\n";
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
