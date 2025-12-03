<?php
/**
 * Clear Cache Script
 * Xóa opcache và các cache khác để fix lỗi method không tồn tại
 */

echo "<h1>🔧 Clear Cache & Verify Controllers</h1>";
echo "<style>body{font-family:Arial;padding:20px}pre{background:#f5f5f5;padding:10px;border-radius:5px}</style>";

// 1. Clear opcache if available
if (function_exists('opcache_reset')) {
    $result = opcache_reset();
    echo "<p>✅ OPcache cleared: " . ($result ? "SUCCESS" : "FAILED") . "</p>";
} else {
    echo "<p>⚠️ OPcache not enabled</p>";
}

// 2. Clear realpath cache
clearstatcache(true);
echo "<p>✅ Realpath cache cleared</p>";

// 3. Verify AuthController file
$authControllerFile = __DIR__ . '/app/controllers/AuthController.php';
echo "<h2>Verify AuthController</h2>";
echo "<p><strong>File path:</strong> $authControllerFile</p>";
echo "<p><strong>File exists:</strong> " . (file_exists($authControllerFile) ? "✅ YES" : "❌ NO") . "</p>";
echo "<p><strong>File size:</strong> " . filesize($authControllerFile) . " bytes</p>";
echo "<p><strong>Last modified:</strong> " . date('Y-m-d H:i:s', filemtime($authControllerFile)) . "</p>";

// 4. Include and check AuthController
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/helpers/JWT.php';
require_once $authControllerFile;

echo "<h2>Check AuthController Methods</h2>";

if (class_exists('AuthController')) {
    echo "<p>✅ AuthController class loaded</p>";
    
    $reflection = new ReflectionClass('AuthController');
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    
    echo "<p><strong>Public methods found:</strong></p>";
    echo "<ul>";
    foreach ($methods as $method) {
        if ($method->class === 'AuthController') {
            echo "<li>" . $method->name . "()</li>";
        }
    }
    echo "</ul>";
    
    // Check specifically for index
    if (method_exists('AuthController', 'index')) {
        echo "<p>✅ <strong>index() method EXISTS</strong></p>";
        
        // Try to instantiate
        try {
            $controller = new AuthController();
            echo "<p>✅ AuthController instantiated successfully</p>";
            
            if (method_exists($controller, 'index')) {
                echo "<p>✅ <strong>index() method CALLABLE on instance</strong></p>";
            }
        } catch (Exception $e) {
            echo "<p>❌ Error instantiating: " . $e->getMessage() . "</p>";
        }
    } else {
        echo "<p>❌ <strong>index() method NOT FOUND</strong></p>";
    }
} else {
    echo "<p>❌ AuthController class NOT loaded</p>";
}

// 5. Check all controllers
echo "<h2>All Controllers Status</h2>";
$controllersDir = __DIR__ . '/app/controllers/';
$controllers = glob($controllersDir . '*Controller.php');

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>Controller</th><th>Has index()</th><th>File Modified</th></tr>";

foreach ($controllers as $file) {
    $className = basename($file, '.php');
    
    // Check if has index method
    $content = file_get_contents($file);
    $hasIndex = (strpos($content, 'public function index') !== false || 
                 strpos($content, 'function index') !== false);
    
    $modTime = date('H:i:s', filemtime($file));
    
    $status = $hasIndex ? '✅' : '❌';
    echo "<tr><td>$className</td><td>$status</td><td>$modTime</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
echo "<li><strong>Restart Apache</strong> in XAMPP Control Panel</li>";
echo "<li><strong>Clear browser cache</strong> (Ctrl + Shift + Delete)</li>";
echo "<li>Try accessing <a href='/restaurant/admin/ingredient'>/restaurant/admin/ingredient</a> again</li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a></p>";
