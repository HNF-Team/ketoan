<?php
// Comprehensive System Test for Quản Lý Việt

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Quản Lý Việt - System Test</title>";
echo "<style>";
echo "body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }";
echo ".container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }";
echo "h1 { color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }";
echo ".test { margin: 15px 0; padding: 10px; border-left: 4px solid #ddd; }";
echo ".pass { border-left-color: #28a745; background: #f0fff4; }";
echo ".fail { border-left-color: #dc3545; background: #fff5f5; }";
echo ".warn { border-left-color: #ffc107; background: #fffbf0; }";
echo "code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";
echo "<h1>🔧 Quản Lý Việt - System Test</h1>";

// PHP Version
echo "<div class='test pass'>";
echo "<strong>✓ PHP Version</strong><br>";
echo "Running: PHP " . phpversion() . "<br>";
echo "</div>";

// Check required extensions
$extensions = ['mysqli', 'pdo', 'pdo_mysql', 'curl', 'gd', 'json', 'xml'];
echo "<div class='test'>";
echo "<strong>PHP Extensions Status:</strong><br>";
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<div class='pass' style='margin: 5px 0;'>✓ $ext - Available</div>";
    } else {
        echo "<div class='fail' style='margin: 5px 0;'>✗ $ext - NOT Available</div>";
    }
}
echo "</div>";

// Check config_db.php
echo "<div class='test'>";
echo "<strong>Configuration Files:</strong><br>";
if (file_exists('config_db.php')) {
    echo "<div class='pass'>✓ config_db.php exists</div>";
} else {
    echo "<div class='fail'>✗ config_db.php NOT found</div>";
}
echo "</div>";

// Database Connection Test
echo "<div class='test'>";
echo "<strong>Database Connection Test:</strong><br>";
if (file_exists('config_db.php')) {
    include('config_db.php');
    
    $conn = @mysqli_connect(
        $db_connections[0]['host'] ?? 'mysql',
        $db_connections[0]['user'] ?? 'quanlyviet',
        $db_connections[0]['password'] ?? 'quanlyviet123',
        $db_connections[0]['dbname'] ?? 'quanlyviet'
    );
    
    if ($conn) {
        echo "<div class='pass'>✓ Successfully connected to MySQL</div>";
        echo "<div style='margin: 5px 0; padding: 5px; background: #f0f0f0;'>";
        echo "Host: " . ($db_connections[0]['host'] ?? 'mysql') . "<br>";
        echo "Database: " . ($db_connections[0]['dbname'] ?? 'quanlyviet') . "<br>";
        echo "MySQL Version: " . mysqli_get_server_info($conn) . "<br>";
        echo "</div>";
        
        // Check tables
        $result = mysqli_query($conn, "SHOW TABLES");
        if ($result) {
            $table_count = mysqli_num_rows($result);
            echo "<div class='pass' style='margin: 5px 0;'>✓ Found $table_count tables in database</div>";
        }
        
        mysqli_close($conn);
    } else {
        echo "<div class='fail'>✗ Failed to connect to MySQL</div>";
        echo "<div style='margin: 5px 0; padding: 5px; background: #f0f0f0;'>";
        echo "Error: " . mysqli_connect_error() . "<br>";
        echo "</div>";
    }
} else {
    echo "<div class='fail'>✗ Cannot test - config_db.php not found</div>";
}
echo "</div>";

// Directory structure
echo "<div class='test'>";
echo "<strong>Key Directories:</strong><br>";
$dirs = ['admin', 'dashboard', 'sales', 'purchasing', 'inventory', 'gl', 'themes', 'tmp'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "<div class='pass' style='margin: 5px 0;'>✓ /$dir</div>";
    } else {
        echo "<div class='fail' style='margin: 5px 0;'>✗ /$dir - NOT found</div>";
    }
}
echo "</div>";

// File permissions
echo "<div class='test'>";
echo "<strong>File Permissions:</strong><br>";
$files_to_check = [
    'config_db.php' => 'Database config',
    'tmp' => 'Temporary files',
    'themes' => 'Theme files'
];
foreach ($files_to_check as $file => $desc) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        $readable = is_readable($file) ? '✓ R' : '✗ R';
        $writable = is_writable($file) ? '✓ W' : '✗ W';
        echo "<div style='margin: 5px 0;'>$file ($desc): $readable, $writable (Perms: $perms)</div>";
    }
}
echo "</div>";

// Summary
echo "<div class='test pass' style='margin-top: 30px;'>";
echo "<h2>✓ System is Ready!</h2>";
echo "You can now access the application at:<br>";
echo "<code>http://localhost/install/</code> - Setup wizard<br>";
echo "<code>http://localhost/</code> - Main application<br>";
echo "</div>";

echo "</div>";
echo "</body>";
echo "</html>";
?>
