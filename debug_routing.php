<?php
// Debug routing
require_once 'config/config.php';

echo "<h1>Debug Routing</h1>";

// Test URL
$testUrl = 'customer-order/scan/TABLE-42A4E54C4C6D8F13CD';
$_GET['url'] = $testUrl;

echo "<h2>Test URL: $testUrl</h2>";

$url = explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));

echo "<pre>";
print_r($url);
echo "</pre>";

echo "<p>url[0]: " . ($url[0] ?? 'NULL') . "</p>";
echo "<p>url[1]: " . ($url[1] ?? 'NULL') . "</p>";
echo "<p>url[2]: " . ($url[2] ?? 'NULL') . "</p>";

if (isset($url[0]) && $url[0] === 'customer-order') {
    echo "<p style='color: green;'>✅ Detected customer-order route</p>";
    
    if (isset($url[1]) && $url[1] === 'scan') {
        echo "<p style='color: green;'>✅ Method is 'scan'</p>";
        
        if (isset($url[2])) {
            echo "<p style='color: green;'>✅ QR Token: " . $url[2] . "</p>";
        } else {
            echo "<p style='color: red;'>❌ No QR Token found</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Not customer-order route</p>";
}
