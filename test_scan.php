<?php
// Test scan QR directly
require_once 'config/config.php';
require_once 'config/database.php';

$qrToken = 'TABLE-42A4E54C4C6D8F13CD';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Test Scan</title></head><body>";
echo "<h1>Test Scan QR: $qrToken</h1>";

// Check if table exists
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM restaurant_table WHERE qr_token = ?");
$stmt->execute([$qrToken]);
$table = $stmt->fetch(PDO::FETCH_ASSOC);

if ($table) {
    echo "<div style='color: green;'>";
    echo "<h2>✅ Tìm thấy bàn!</h2>";
    echo "<ul>";
    echo "<li>ID: " . $table['id'] . "</li>";
    echo "<li>Số bàn: " . $table['table_number'] . "</li>";
    echo "<li>Sức chứa: " . $table['capacity'] . "</li>";
    echo "<li>Trạng thái: " . $table['status'] . "</li>";
    echo "<li>QR Token: " . $table['qr_token'] . "</li>";
    echo "</ul>";
    
    $scanUrl = BASE_URL . "/customer-order/scan/" . $qrToken;
    echo "<h3>Test Links:</h3>";
    echo "<p><a href='$scanUrl' target='_blank' style='font-size: 1.2rem; padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 5px;'>🔗 Test Scan URL</a></p>";
    
    echo "</div>";
} else {
    echo "<div style='color: red;'>";
    echo "<h2>❌ Không tìm thấy bàn với QR token này!</h2>";
    echo "<p>Vui lòng chạy:</p>";
    echo "<pre>mysql -u root -p restaurant < database/generate_qr_tokens.sql</pre>";
    echo "</div>";
}

// List all tables
echo "<hr><h2>Danh sách tất cả các bàn:</h2>";
$stmt = $db->query("SELECT id, table_number, qr_token, status FROM restaurant_table ORDER BY table_number");
$tables = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($tables)) {
    echo "<p>Chưa có bàn nào</p>";
} else {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Số bàn</th><th>QR Token</th><th>Trạng thái</th><th>Link</th></tr>";
    foreach ($tables as $t) {
        $url = BASE_URL . "/customer-order/scan/" . $t['qr_token'];
        echo "<tr>";
        echo "<td>" . $t['id'] . "</td>";
        echo "<td>Bàn " . $t['table_number'] . "</td>";
        echo "<td><code>" . $t['qr_token'] . "</code></td>";
        echo "<td>" . $t['status'] . "</td>";
        echo "<td><a href='$url' target='_blank'>Test</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "</body></html>";
