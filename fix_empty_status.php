<?php
/**
 * Script sửa các đơn hàng có status rỗng trong database
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Kiểm tra các đơn hàng có status rỗng
    echo "🔍 Kiểm tra các đơn hàng có status rỗng...\n\n";
    
    $sql = "SELECT id, table_id, customer_name, status, created_at 
            FROM customer_orders 
            WHERE status = '' OR status IS NULL";
    $stmt = $db->query($sql);
    $emptyOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($emptyOrders)) {
        echo "✅ Không có đơn hàng nào có status rỗng.\n";
        exit;
    }
    
    echo "❌ Tìm thấy " . count($emptyOrders) . " đơn hàng có status rỗng:\n";
    foreach ($emptyOrders as $order) {
        echo "  - ID: {$order['id']}, Customer: {$order['customer_name']}, Status: '{$order['status']}', Created: {$order['created_at']}\n";
    }
    
    echo "\n";
    echo "🔧 Đang sửa...\n";
    
    // Sửa các đơn hàng có status rỗng thành 'pending'
    $sql = "UPDATE customer_orders 
            SET status = 'pending' 
            WHERE status = '' OR status IS NULL";
    $stmt = $db->prepare($sql);
    $updated = $stmt->execute();
    $count = $stmt->rowCount();
    
    if ($updated) {
        echo "✅ Đã cập nhật $count đơn hàng thành status = 'pending'\n";
    } else {
        echo "❌ Không thể cập nhật\n";
    }
    
    echo "\n";
    echo "📊 Thống kê status hiện tại:\n";
    
    $sql = "SELECT status, COUNT(*) as count 
            FROM customer_orders 
            GROUP BY status 
            ORDER BY count DESC";
    $stmt = $db->query($sql);
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($stats as $stat) {
        $statusText = $stat['status'] ?: '(rỗng)';
        echo "  - $statusText: {$stat['count']} đơn\n";
    }
    
    echo "\n✅ Hoàn tất!\n";
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
