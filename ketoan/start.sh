#!/bin/bash

# Run Docker setup
echo "Starting Quản Lý Việt..."
docker compose up -d

# Wait for services
echo "Waiting for services to be ready..."
sleep 15

# Check if services are running
if docker ps | grep -q quanlyviet_php && docker ps | grep -q quanlyviet_mysql; then
    echo "✓ Services are running!"
    echo ""
    echo "🌐 Access the application at: http://localhost"
    echo ""
    echo "Database connection details:"
    echo "  Host: mysql"
    echo "  User: quanlyviet"
    echo "  Password: quanlyviet123"
    echo ""
else
    echo "✗ Services failed to start"
    docker compose logs
    exit 1
fi
