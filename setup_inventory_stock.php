<?php
/**
 * Setup inventory_stock table
 * Run this file once to create the inventory_stock table
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/database.php';

try {
    $db = getDB();
    
    echo "<h2>Setting up inventory_stock table...</h2>";
    
    // Check if table exists
    $check = $db->query("SHOW TABLES LIKE 'inventory_stock'");
    $exists = $check->rowCount() > 0;
    
    if ($exists) {
        echo "<p style='color: orange;'>✓ Table inventory_stock already exists</p>";
    } else {
        // Create table
        $sql = "CREATE TABLE inventory_stock (
            ingredient_id INT PRIMARY KEY,
            quantity DECIMAL(10,3) DEFAULT 0,
            last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (ingredient_id) REFERENCES ingredient(id) ON DELETE CASCADE
        )";
        
        $db->exec($sql);
        echo "<p style='color: green;'>✓ Table inventory_stock created successfully</p>";
    }
    
    // Insert stock records for existing ingredients
    $sql = "INSERT IGNORE INTO inventory_stock (ingredient_id, quantity)
            SELECT id, 0 FROM ingredient";
    
    $stmt = $db->exec($sql);
    echo "<p style='color: green;'>✓ Initialized stock records for existing ingredients</p>";
    
    // Show current state
    $count = $db->query("SELECT COUNT(*) as cnt FROM inventory_stock")->fetch();
    echo "<p><strong>Total inventory_stock records:</strong> " . $count['cnt'] . "</p>";
    
    $ingredientCount = $db->query("SELECT COUNT(*) as cnt FROM ingredient")->fetch();
    echo "<p><strong>Total ingredients:</strong> " . $ingredientCount['cnt'] . "</p>";
    
    echo "<hr>";
    echo "<p style='color: green; font-weight: bold;'>✓ Setup completed successfully!</p>";
    echo "<p><a href='" . BASE_URL . "/admin/ingredient'>Go to Ingredient Management</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
