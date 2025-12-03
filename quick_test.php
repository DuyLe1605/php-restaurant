<?php
/**
 * Quick Test Routing
 * Truy cập: http://localhost/restaurant/quick_test.php?url=admin/ingredient
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('BASE_PATH', __DIR__);

$testUrl = $_GET['url'] ?? 'admin/ingredient';

echo "<h1>🔍 Quick Routing Test</h1>";
echo "<p><strong>Test URL:</strong> <code>$testUrl</code></p>";

$url = rtrim($testUrl, '/');
$url = str_replace(['<', '>', '"', "'", '`'], '', $url);
$urlArray = explode('/', $url);

echo "<h3>1. Parse URL:</h3>";
echo "<pre>" . print_r($urlArray, true) . "</pre>";

$controller = 'HomeController';
$method = 'index';
$isAdminRoute = false;

// Check admin
if (isset($urlArray[0]) && $urlArray[0] === 'admin') {
    $isAdminRoute = true;
    unset($urlArray[0]);
    $urlArray = array_values($urlArray);
    echo "<p>✅ Admin route detected</p>";
    echo "<p>Remaining after removing 'admin': <code>" . print_r($urlArray, true) . "</code></p>";
}

// Check controller
if (isset($urlArray[0])) {
    $controllerName = ucfirst($urlArray[0]) . 'Controller';
    $controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';
    
    echo "<p>Looking for controller: <strong>$controllerName</strong></p>";
    echo "<p>File path: <code>$controllerFile</code></p>";
    
    if (file_exists($controllerFile)) {
        $controller = $controllerName;
        unset($urlArray[0]);
        $urlArray = array_values($urlArray);
        echo "<p>✅ Controller found!</p>";
    } else {
        echo "<p>❌ Controller NOT found!</p>";
    }
} else if ($isAdminRoute) {
    $controller = 'DashboardController';
    echo "<p>Using default DashboardController</p>";
}

// Check method
if (isset($urlArray[0])) {
    $method = $urlArray[0];
    unset($urlArray[0]);
    echo "<p>Method from URL: <strong>$method</strong></p>";
} else {
    echo "<p>Using default method: <strong>index</strong></p>";
}

echo "<h3>2. Final Routing:</h3>";
echo "<ul>";
echo "<li><strong>Controller:</strong> $controller</li>";
echo "<li><strong>Method:</strong> $method</li>";
echo "<li><strong>Is Admin:</strong> " . ($isAdminRoute ? 'Yes' : 'No') . "</li>";
echo "<li><strong>Params:</strong> " . print_r(array_values($urlArray), true) . "</li>";
echo "</ul>";

// Check if exists
$controllerFile = BASE_PATH . '/app/controllers/' . $controller . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controller)) {
        if (method_exists($controller, $method)) {
            echo "<p style='color: green; font-size: 1.5em;'>✅ ✅ ✅ ROUTING OK!</p>";
        } else {
            echo "<p style='color: red; font-size: 1.5em;'>❌ Method '$method' NOT found in $controller</p>";
            
            $methods = get_class_methods($controller);
            echo "<p><strong>Available methods:</strong></p>";
            echo "<pre>" . print_r($methods, true) . "</pre>";
        }
    } else {
        echo "<p style='color: red;'>❌ Class $controller not found</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Controller file not found: $controllerFile</p>";
}

echo "<hr>";
echo "<h3>Test other URLs:</h3>";
echo "<ul>";
echo "<li><a href='?url=admin/ingredient'>admin/ingredient</a></li>";
echo "<li><a href='?url=admin/menuitem'>admin/menuitem</a></li>";
echo "<li><a href='?url=admin/table'>admin/table</a></li>";
echo "<li><a href='?url=admin/order'>admin/order</a></li>";
echo "<li><a href='?url=admin/dashboard'>admin/dashboard</a></li>";
echo "<li><a href='?url=admin'>admin</a></li>";
echo "<li><a href='?url=auth/login'>auth/login</a></li>";
echo "</ul>";
?>
