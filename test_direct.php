<?php
// Direct test - Không qua routing
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/config.php';
require_once 'config/database.php';

echo "<h1>Direct Test CustomerOrderController</h1>";
echo "<pre>";

// Test 1: Check table exists
echo "\n1. Kiểm tra bàn:\n";
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM restaurant_table WHERE qr_token = ?");
$qrToken = 'TABLE-42A4E54C4C6D8F13CD';
$stmt->execute([$qrToken]);
$table = $stmt->fetch(PDO::FETCH_ASSOC);

if ($table) {
    echo "✅ Tìm thấy bàn: {$table['table_number']}\n";
    print_r($table);
} else {
    echo "❌ KHÔNG tìm thấy bàn với QR token: $qrToken\n";
    echo "Danh sách bàn hiện có:\n";
    $tables = $db->query("SELECT id, table_number, qr_token FROM restaurant_table")->fetchAll(PDO::FETCH_ASSOC);
    print_r($tables);
}

// Test 2: Load controller directly
echo "\n\n2. Test load controller:\n";
try {
    require_once BASE_PATH . '/core/Controller.php';
    require_once BASE_PATH . '/app/models/Table.php';
    require_once BASE_PATH . '/app/models/MenuItem.php';
    require_once BASE_PATH . '/app/models/CustomerOrder.php';
    require_once BASE_PATH . '/helpers/JWT.php';
    require_once BASE_PATH . '/app/controllers/CustomerOrderController.php';
    
    echo "✅ Tất cả file đã load thành công\n";
    
    $controller = new CustomerOrderController();
    echo "✅ Controller khởi tạo thành công\n";
    
    // Test method exists
    if (method_exists($controller, 'scan')) {
        echo "✅ Method scan() tồn tại\n";
    } else {
        echo "❌ Method scan() KHÔNG tồn tại\n";
    }
    
} catch (Exception $e) {
    echo "❌ LỖI: " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString();
}

// Test 3: Simulate URL routing
echo "\n\n3. Test URL routing:\n";
$_GET['url'] = 'customer-order/scan/' . $qrToken;
$url = rtrim($_GET['url'], '/');
$url = str_replace(['<', '>', '"', "'", '`'], '', $url);
$urlParts = explode('/', $url);

echo "URL parts:\n";
print_r($urlParts);

echo "\n</pre>";

echo "<hr>";
echo "<h2>Quick Actions:</h2>";
echo "<p><a href='run_migration.php' style='padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px;'>1. Chạy Migration</a></p>";
echo "<p><a href='test_scan.php' style='padding: 10px 20px; background: #10b981; color: white; text-decoration: none; border-radius: 5px;'>2. Test Scan</a></p>";

if ($table) {
    $scanUrl = BASE_URL . "/customer-order/scan/" . $qrToken;
    echo "<p><a href='$scanUrl' style='padding: 10px 20px; background: #f59e0b; color: white; text-decoration: none; border-radius: 5px;' target='_blank'>3. Test Actual URL</a></p>";
}
?>
