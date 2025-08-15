<?php
// Test debug untuk routing auth
error_log("DEBUG: Auth test file accessed");

// Check if routing works
if (isset($_GET['url'])) {
    error_log("DEBUG: URL parameter = " . $_GET['url']);
} else {
    error_log("DEBUG: No URL parameter found");
}

// Test basic PHP
echo "<!DOCTYPE html>";
echo "<html><head><title>Auth Debug Test</title></head><body>";
echo "<h1>Auth Debug Test</h1>";
echo "<p>Current URL: " . (isset($_GET['url']) ? $_GET['url'] : 'Not set') . "</p>";
echo "<p>Server Time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>If you see this, PHP is working but MVC routing might have issues.</p>";
echo "<a href='../'>Back to Home</a>";
echo "</body></html>";
?>
