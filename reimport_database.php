<?php
/**
 * Script import lại database từ complete_schema.sql
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    echo "🔄 Đang import database từ complete_schema.sql...\n\n";
    
    // Đọc file SQL
    $sqlFile = __DIR__ . '/database/complete_schema.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("Không tìm thấy file: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    
    if (!$sql) {
        throw new Exception("Không thể đọc file SQL");
    }
    
    echo "📄 File SQL đã đọc (" . strlen($sql) . " bytes)\n";
    echo "⚠️  WARNING: Tất cả dữ liệu hiện tại sẽ BỊ XÓA!\n\n";
    
    // Xác nhận
    echo "Bạn có chắc muốn tiếp tục? (nhập 'yes' để xác nhận): ";
    $confirm = trim(fgets(STDIN));
    
    if (strtolower($confirm) !== 'yes') {
        echo "❌ Đã hủy.\n";
        exit;
    }
    
    echo "\n🚀 Đang thực thi...\n\n";
    
    // Tắt foreign key checks
    $db->exec('SET FOREIGN_KEY_CHECKS=0');
    
    // Execute từng câu lệnh
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    $success = 0;
    $errors = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue;
        }
        
        try {
            $db->exec($statement);
            $success++;
        } catch (PDOException $e) {
            // Bỏ qua lỗi "database exists" và các lỗi không quan trọng
            if (strpos($e->getMessage(), 'already exists') === false && 
                strpos($e->getMessage(), 'does not exist') === false) {
                echo "⚠️  Warning: " . $e->getMessage() . "\n";
                $errors++;
            }
        }
    }
    
    // Bật lại foreign key checks
    $db->exec('SET FOREIGN_KEY_CHECKS=1');
    
    echo "\n✅ Hoàn thành!\n";
    echo "  - Thành công: $success câu lệnh\n";
    echo "  - Cảnh báo: $errors lỗi\n\n";
    
    // Kiểm tra kết quả
    echo "📊 Kiểm tra kết quả:\n";
    
    $db->exec('USE restaurant');
    
    $tables = ['users', 'category', 'ingredient', 'menu_item', 'restaurant_table', 'customer_orders'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "  - $table: {$result['count']} records\n";
        } catch (PDOException $e) {
            echo "  - $table: ❌ Lỗi\n";
        }
    }
    
    echo "\n";
    echo "📋 Kiểm tra cột status:\n";
    $stmt = $db->query("SHOW COLUMNS FROM customer_orders LIKE 'status'");
    $column = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "  - Type: {$column['Type']}\n";
    echo "  - Default: {$column['Default']}\n";
    
    echo "\n✅ Xong! Bạn có thể đăng nhập với:\n";
    echo "  Username: admin\n";
    echo "  Password: admin123\n";
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
