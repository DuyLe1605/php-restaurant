<?php
// Check if QR columns exist in restaurant_table
require_once __DIR__ . '/config/database.php';

try {
    $db = Database::getInstance()->getConnection();
    
    // Check table structure
    $stmt = $db->query("DESCRIBE restaurant_table");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Cấu trúc bảng restaurant_table:</h2>";
    echo "<pre>";
    
    $hasQrToken = false;
    $hasQrGeneratedAt = false;
    $hasQrRegenerateCount = false;
    
    foreach ($columns as $column) {
        echo "Column: {$column['Field']} | Type: {$column['Type']}\n";
        
        if ($column['Field'] === 'qr_token') $hasQrToken = true;
        if ($column['Field'] === 'qr_generated_at') $hasQrGeneratedAt = true;
        if ($column['Field'] === 'qr_regenerate_count') $hasQrRegenerateCount = true;
    }
    
    echo "</pre>";
    
    echo "<h3>Kiểm tra cột QR:</h3>";
    echo "<ul>";
    echo "<li>qr_token: " . ($hasQrToken ? "✓ Có" : "✗ CHƯA CÓ - CẦN CHẠY MIGRATION") . "</li>";
    echo "<li>qr_generated_at: " . ($hasQrGeneratedAt ? "✓ Có" : "✗ CHƯA CÓ - CẦN CHẠY MIGRATION") . "</li>";
    echo "<li>qr_regenerate_count: " . ($hasQrRegenerateCount ? "✓ Có" : "✗ CHƯA CÓ - CẦN CHẠY MIGRATION") . "</li>";
    echo "</ul>";
    
    if (!$hasQrToken || !$hasQrGeneratedAt || !$hasQrRegenerateCount) {
        echo "<div style='background: #fee; padding: 15px; border-left: 4px solid #f00;'>";
        echo "<strong>⚠️ CẢNH BÁO:</strong> Bạn cần chạy migration SQL!<br>";
        echo "Chạy lệnh sau:<br>";
        echo "<code>cd C:\\xampp\\mysql\\bin<br>";
        echo "mysql.exe -u root -proot restaurant < C:\\xampp\\htdocs\\restaurant\\database\\migration_add_qr_code.sql</code>";
        echo "</div>";
    } else {
        echo "<div style='background: #efe; padding: 15px; border-left: 4px solid #0f0;'>";
        echo "<strong>✓ OK:</strong> Tất cả các cột QR đã được tạo!";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #fee; padding: 15px; border-left: 4px solid #f00;'>";
    echo "<strong>LỖI:</strong> " . $e->getMessage();
    echo "</div>";
}
