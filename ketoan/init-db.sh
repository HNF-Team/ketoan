#!/bin/bash
# Database initialization script for Quản Lý Việt

set -e

echo "Initializing Quản Lý Việt Database..."

# Wait for MySQL to start
echo "Waiting for MySQL to be ready..."
until mysql -h"mysql" -u"quanlyviet" -p"quanlyviet123" -e "SELECT 1" > /dev/null 2>&1; do
    printf '.'
    sleep 1
done
echo " MySQL is ready!"

# Find and import the first available SQL file
echo "Looking for SQL files..."
SQL_FILES=$(find /sql -name "*new.sql" -type f 2>/dev/null | head -1)

if [ -z "$SQL_FILES" ]; then
    SQL_FILES=$(find /sql -name "*.sql" -type f 2>/dev/null | head -1)
fi

if [ -n "$SQL_FILES" ]; then
    echo "Importing database from: $SQL_FILES"
    mysql -h"mysql" -u"quanlyviet" -p"quanlyviet123" quanlyviet < "$SQL_FILES" && echo "✓ Database imported successfully" || echo "✗ Import failed"
else
    echo "⚠ No SQL files found in /sql directory"
fi

# Create default config if needed
if [ ! -f /var/www/html/config_db.php ]; then
    echo "Creating config_db.php..."
    cat > /var/www/html/config_db.php << 'EOF'
<?php
$db_connections = array(
    array(
        'name' => 'default',
        'host' => 'mysql',
        'user' => 'quanlyviet',
        'password' => 'quanlyviet123',
        'dbname' => 'quanlyviet',
    )
);
$def_coy = 1;
$tbpref = '';
?>
EOF
    echo "✓ config_db.php created"
fi

echo "Database initialization complete!"
