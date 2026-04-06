<?php
echo "<h1>Quản Lý Việt ERP System</h1>";
echo "<p>Container Status: Running</p>";

echo "<h2>System Info:</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";

echo "<h2>Database Test:</h2>";
try {
    $mysqli = new mysqli("mysql", "quanlyviet", "quanlyviet123", "quanlyviet");
    if ($mysqli->connect_error) {
        echo "Database Connection Error: " . $mysqli->connect_error . "<br>";
    } else {
        echo "✓ Database Connection: SUCCESS<br>";
        
        // Check tables
        $result = $mysqli->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA='quanlyviet' LIMIT 10");
        if ($result) {
            echo "<p>Tables found: " . $result->num_rows . "</p>";
            if ($result->num_rows > 0) {
                echo "<pre>";
                while ($row = $result->fetch_assoc()) {
                    echo $row['TABLE_NAME'] . "\n";
                }
                echo "</pre>";
            }
        }
        $mysqli->close();
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "<br>";
}

echo "<h2>PHP Extensions:</h2>";
echo "Loaded: ";
$extensions = get_loaded_extensions();
echo implode(", ", array_filter($extensions, function($ext) {
    return in_array($ext, ['mysqli', 'pdo', 'pdo_mysql', 'curl', 'gd', 'xml']);
}));

echo "<hr>";
echo "<p><a href='index.php'>Go to Main Application</a></p>";
?>
