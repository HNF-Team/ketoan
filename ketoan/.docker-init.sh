#!/bin/bash
# Initialize database for Quản Lý Việt

# Wait for MySQL to be ready
echo "Waiting for MySQL..."
sleep 10

# Create database if it doesn't exist
mysql -h mysql -u root -prootpassword -e "CREATE DATABASE IF NOT EXISTS quanlyviet;" 2>/dev/null || true

# Check if user exists and has permissions
mysql -h mysql -u root -prootpassword -e "GRANT ALL PRIVILEGES ON quanlyviet.* TO 'quanlyviet'@'%';" 2>/dev/null || true
mysql -h mysql -u root -prootpassword -e "FLUSH PRIVILEGES;" 2>/dev/null || true

echo "Database initialized"
