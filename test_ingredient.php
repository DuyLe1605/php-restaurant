<?php
/**
 * Test Ingredient API
 * URL: http://localhost/restaurant/test_ingredient.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/config/database.php';

echo "<h1>Test Ingredient API</h1>";

try {
    $db = Database::getInstance()->getConnection();
    echo "<p style='color: green;'>✅ Kết nối database thành công!</p>";
    
    // Test bảng category
    echo "<h2>1. Test bảng category</h2>";
    $stmt = $db->query("SELECT COUNT(*) as count FROM category");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Số lượng categories: <strong>{$result['count']}</strong></p>";
    
    if ($result['count'] > 0) {
        $stmt = $db->query("SELECT * FROM category LIMIT 3");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>" . print_r($categories, true) . "</pre>";
    }
    
    // Test bảng ingredient
    echo "<h2>2. Test bảng ingredient</h2>";
    $stmt = $db->query("SELECT COUNT(*) as count FROM ingredient");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Số lượng ingredients: <strong>{$result['count']}</strong></p>";
    
    if ($result['count'] > 0) {
        $stmt = $db->query("SELECT * FROM ingredient LIMIT 3");
        $ingredients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>" . print_r($ingredients, true) . "</pre>";
    }
    
    // Test query join
    echo "<h2>3. Test query với JOIN</h2>";
    $sql = "SELECT i.*, 
            c.name as category_name,
            COALESCE(s.quantity, 0) as stock_quantity,
            CASE 
                WHEN COALESCE(s.quantity, 0) <= i.min_stock THEN 'low'
                ELSE 'normal'
            END as stock_status
            FROM ingredient i
            LEFT JOIN category c ON i.category_id = c.id
            LEFT JOIN inventory_stock s ON i.id = s.ingredient_id
            LIMIT 3";
    
    $stmt = $db->query($sql);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($results, true) . "</pre>";
    
    // Test categories query
    echo "<h2>4. Test categories query (cho dropdown)</h2>";
    $sql = "SELECT DISTINCT i.category_id, c.code, c.name 
            FROM ingredient i
            INNER JOIN category c ON i.category_id = c.id
            WHERE c.name IS NOT NULL
            ORDER BY c.name";
    
    $stmt = $db->query($sql);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>Số categories: " . count($categories) . "</p>";
    echo "<pre>" . print_r($categories, true) . "</pre>";
    
    echo "<h2 style='color: green;'>✅ Tất cả tests đều PASS!</h2>";
    echo "<p><a href='/restaurant/admin/ingredient'>→ Đi tới trang Ingredient</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Lỗi database: " . $e->getMessage() . "</p>";
    echo "<h3>Các bước sửa lỗi:</h3>";
    echo "<ol>";
    echo "<li>Kiểm tra MySQL đã khởi động chưa</li>";
    echo "<li>Kiểm tra database 'restaurant' đã được tạo chưa</li>";
    echo "<li>Chạy import database: <a href='/restaurant/import_complete_database.php'>import_complete_database.php</a></li>";
    echo "</ol>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Lỗi: " . $e->getMessage() . "</p>";
}
?>
