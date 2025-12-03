<?php
/**
 * Kiểm tra cấu trúc cột status trong bảng customer_orders
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "🔍 Kiểm tra cấu trúc bảng customer_orders...\n\n";
    
    // Kiểm tra cấu trúc cột status
    $sql = "SHOW COLUMNS FROM customer_orders LIKE 'status'";
    $stmt = $db->query($sql);
    $column = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "📋 Thông tin cột 'status':\n";
    echo "  - Field: " . $column['Field'] . "\n";
    echo "  - Type: " . $column['Type'] . "\n";
    echo "  - Null: " . $column['Null'] . "\n";
    echo "  - Default: " . ($column['Default'] ?? 'NULL') . "\n";
    echo "  - Extra: " . $column['Extra'] . "\n";
    
    echo "\n";
    
    // Test INSERT với status rỗng
    echo "🧪 Test 1: INSERT với status = '' (empty string)...\n";
    $db->beginTransaction();
    try {
        $sql = "INSERT INTO customer_orders (table_id, customer_name, status, created_at) 
                VALUES (1, 'TEST_EMPTY', '', NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $testId1 = $db->lastInsertId();
        
        // Đọc lại
        $sql = "SELECT status FROM customer_orders WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$testId1]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "  ❌ Kết quả: status = '" . $result['status'] . "' (length: " . strlen($result['status']) . ")\n";
        
        $db->rollBack();
    } catch (Exception $e) {
        $db->rollBack();
        echo "  ⚠️ Lỗi: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
    
    // Test INSERT với status = 'pending'
    echo "🧪 Test 2: INSERT với status = 'pending'...\n";
    $db->beginTransaction();
    try {
        $sql = "INSERT INTO customer_orders (table_id, customer_name, status, created_at) 
                VALUES (1, 'TEST_PENDING', 'pending', NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $testId2 = $db->lastInsertId();
        
        // Đọc lại
        $sql = "SELECT status FROM customer_orders WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$testId2]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "  ✅ Kết quả: status = '" . $result['status'] . "' (length: " . strlen($result['status']) . ")\n";
        
        $db->rollBack();
    } catch (Exception $e) {
        $db->rollBack();
        echo "  ⚠️ Lỗi: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
    
    // Test UPDATE với status = 'paid' (không hợp lệ)
    echo "🧪 Test 3: UPDATE một đơn hiện tại với status = 'paid' (không hợp lệ)...\n";
    $db->beginTransaction();
    try {
        // Tạo đơn test
        $sql = "INSERT INTO customer_orders (table_id, customer_name, status, created_at) 
                VALUES (1, 'TEST_PAID', 'pending', NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $testId3 = $db->lastInsertId();
        
        // Update với status không hợp lệ
        $sql = "UPDATE customer_orders SET status = 'paid' WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$testId3]);
        
        // Đọc lại
        $sql = "SELECT status FROM customer_orders WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$testId3]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "  ❌ Kết quả: status = '" . $result['status'] . "' (length: " . strlen($result['status']) . ")\n";
        echo "  ⚠️ MySQL đã set về: '" . $result['status'] . "' vì 'paid' không có trong ENUM\n";
        
        $db->rollBack();
    } catch (Exception $e) {
        $db->rollBack();
        echo "  ⚠️ Lỗi: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
    
    // Kiểm tra SQL_MODE
    echo "⚙️ Kiểm tra SQL_MODE:\n";
    $sql = "SELECT @@sql_mode as sql_mode";
    $stmt = $db->query($sql);
    $mode = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  - " . $mode['sql_mode'] . "\n";
    
    if (strpos($mode['sql_mode'], 'STRICT') !== false) {
        echo "  ✅ STRICT mode đang BẬT (MySQL sẽ báo lỗi với giá trị không hợp lệ)\n";
    } else {
        echo "  ⚠️ STRICT mode đang TẮT (MySQL sẽ chấp nhận giá trị không hợp lệ và set về '')\n";
    }
    
    echo "\n";
    echo "📊 Thống kê các đơn hàng hiện tại:\n";
    $sql = "SELECT status, COUNT(*) as count FROM customer_orders GROUP BY status";
    $stmt = $db->query($sql);
    $stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($stats as $stat) {
        $statusDisplay = $stat['status'] === '' ? '(RỖNG)' : $stat['status'];
        echo "  - {$statusDisplay}: {$stat['count']} đơn\n";
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
