<?php
// check_login.php - Check what's in your login.php file
echo "<h2>Checking login.php content</h2>";
echo "<pre>";
$content = file_get_contents('login.php');
// Show first 500 characters
echo htmlspecialchars(substr($content, 0, 500));
echo "</pre>";

// Check if it has require_once
if (strpos($content, 'require_once') !== false) {
    echo "<p style='color:red;'>⚠️ Your login.php still has require_once in it!</p>";
} else {
    echo "<p style='color:green;'>✅ Your login.php looks good!</p>";
}

// Check if it has session_start
if (strpos($content, 'session_start()') !== false) {
    echo "<p style='color:green;'>✅ Has session_start()</p>";
} else {
    echo "<p style='color:red;'>❌ Missing session_start()</p>";
}

// Check if it has include connection
if (strpos($content, 'include') !== false) {
    echo "<p style='color:green;'>✅ Has include connection</p>";
} else {
    echo "<p style='color:red;'>❌ Missing include connection</p>";
}
?>