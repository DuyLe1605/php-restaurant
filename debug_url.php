<?php
/**
 * Debug URL Script - Show exactly what URL is being processed
 */

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Debug URL</title>";
echo "<style>body{font-family:monospace;padding:20px;background:#f5f5f5}";
echo "table{background:white;border-collapse:collapse;width:100%;margin:20px 0}";
echo "th,td{border:1px solid #ddd;padding:12px;text-align:left}";
echo "th{background:#007bff;color:white}";
echo ".info{background:#d4edda;padding:15px;margin:20px 0;border-left:4px solid #28a745}";
echo "</style></head><body>";

echo "<h1>🔍 URL Debug Information</h1>";

echo "<div class='info'>";
echo "<strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "<br>";
echo "<strong>Request URI:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'N/A');
echo "</div>";

echo "<h2>$_GET Parameters</h2>";
echo "<table><tr><th>Key</th><th>Value</th></tr>";
if (!empty($_GET)) {
    foreach ($_GET as $key => $value) {
        echo "<tr><td>$key</td><td>" . htmlspecialchars($value) . "</td></tr>";
    }
} else {
    echo "<tr><td colspan='2'>No GET parameters</td></tr>";
}
echo "</table>";

echo "<h2>$_SERVER Variables (relevant)</h2>";
echo "<table><tr><th>Variable</th><th>Value</th></tr>";
$relevantKeys = [
    'REQUEST_URI', 'QUERY_STRING', 'REQUEST_METHOD', 'SCRIPT_NAME', 
    'PHP_SELF', 'SCRIPT_FILENAME', 'HTTP_HOST'
];
foreach ($relevantKeys as $key) {
    $value = $_SERVER[$key] ?? 'N/A';
    echo "<tr><td>$key</td><td>" . htmlspecialchars($value) . "</td></tr>";
}
echo "</table>";

echo "<h2>Test Links</h2>";
echo "<ul>";
echo "<li><a href='/restaurant/admin/ingredient'>Access /restaurant/admin/ingredient</a></li>";
echo "<li><a href='/restaurant/admin/table'>Access /restaurant/admin/table</a></li>";
echo "<li><a href='/restaurant/auth/login'>Access /restaurant/auth/login</a></li>";
echo "</ul>";

// Parse URL like App.php does
echo "<h2>URL Parsing Simulation</h2>";
if (isset($_GET['url'])) {
    $url = rtrim($_GET['url'], '/');
    $url = str_replace(['<', '>', '"', "'", '`'], '', $url);
    $urlArray = explode('/', $url);
    
    echo "<table>";
    echo "<tr><th>Step</th><th>Value</th></tr>";
    echo "<tr><td>Raw URL from GET</td><td>" . htmlspecialchars($_GET['url']) . "</td></tr>";
    echo "<tr><td>After rtrim</td><td>" . htmlspecialchars($url) . "</td></tr>";
    echo "<tr><td>Exploded Array</td><td><pre>" . print_r($urlArray, true) . "</pre></td></tr>";
    
    // Check admin route
    if (isset($urlArray[0]) && $urlArray[0] === 'admin') {
        echo "<tr><td>Is Admin Route?</td><td>✅ YES</td></tr>";
        unset($urlArray[0]);
        $urlArray = array_values($urlArray);
        echo "<tr><td>After removing 'admin'</td><td><pre>" . print_r($urlArray, true) . "</pre></td></tr>";
        
        if (isset($urlArray[0])) {
            $controllerName = ucfirst($urlArray[0]) . 'Controller';
            echo "<tr><td>Controller Name</td><td>$controllerName</td></tr>";
            
            $controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';
            echo "<tr><td>Controller File</td><td>$controllerFile</td></tr>";
            echo "<tr><td>File Exists?</td><td>" . (file_exists($controllerFile) ? "✅ YES" : "❌ NO") . "</td></tr>";
            
            if (file_exists($controllerFile)) {
                // Check if has index method
                $content = file_get_contents($controllerFile);
                $hasIndex = (strpos($content, 'function index') !== false);
                echo "<tr><td>Has index() method?</td><td>" . ($hasIndex ? "✅ YES" : "❌ NO") . "</td></tr>";
            }
        }
    } else {
        echo "<tr><td>Is Admin Route?</td><td>❌ NO</td></tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>No 'url' parameter in GET</p>";
}

echo "<hr><p><a href='clear_cache.php'>🔧 Clear Cache</a> | <a href='index.php'>🏠 Home</a></p>";
echo "</body></html>";
