<?php
/**
 * Test API endpoints for Ingredient
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/app/models/Ingredient.php';

header('Content-Type: application/json');

try {
    $ingredientModel = new Ingredient();
    
    // Test getAll
    echo "Testing getAll()...\n";
    $ingredients = $ingredientModel->getAll('', 1, 20);
    
    echo json_encode([
        'success' => true,
        'message' => 'API test successful',
        'data' => $ingredients,
        'count' => count($ingredients)
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ], JSON_PRETTY_PRINT);
}
