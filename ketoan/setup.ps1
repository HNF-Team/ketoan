# Auto-setup script for Quản Lý Việt
$ErrorActionPreference = "Stop"

Write-Host "========================================" -ForegroundColor Green
Write-Host "Quản Lý Việt - Automated Docker Setup" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""

# Check if Docker is installed
Write-Host "Checking Docker installation..." -ForegroundColor Yellow
try {
    $dockerVersion = docker --version
    Write-Host "✓ Docker found: $dockerVersion" -ForegroundColor Green
} catch {
    Write-Host "✗ Docker is not installed. Please install Docker Desktop from https://www.docker.com/products/docker-desktop" -ForegroundColor Red
    exit 1
}

# Check if Docker is running
Write-Host "Checking Docker daemon..." -ForegroundColor Yellow
try {
    docker info | Out-Null
    Write-Host "✓ Docker daemon is running" -ForegroundColor Green
} catch {
    Write-Host "✗ Docker daemon is not running. Please start Docker Desktop." -ForegroundColor Red
    exit 1
}

# Build and start services
Write-Host ""
Write-Host "Building and starting Docker services..." -ForegroundColor Yellow
docker compose up -d --build

# Wait for services
Write-Host ""
Write-Host "Waiting for services to be ready..." -ForegroundColor Yellow
$counter = 0
$phpReady = $false
$mysqlReady = $false

while ($counter -lt 60) {
    $phpStatus = docker ps --filter "name=quanlyviet_php" --format "{{.Status}}" 2>$null
    $mysqlStatus = docker ps --filter "name=quanlyviet_mysql" --format "{{.Status}}" 2>$null
    
    if ($phpStatus -like "*Up*" -and $mysqlStatus -like "*Up*") {
        $phpReady = $true
        $mysqlReady = $true
        break
    }
    
    Start-Sleep -Seconds 1
    $counter++
}

if ($phpReady -and $mysqlReady) {
    Write-Host "✓ All services are ready" -ForegroundColor Green
} else {
    Write-Host "✗ Services failed to start properly" -ForegroundColor Red
    Write-Host ""
    Write-Host "Checking Docker logs:" -ForegroundColor Yellow
    docker compose logs
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Green
Write-Host "Setup Complete! ✓" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Web Application:" -ForegroundColor Cyan
Write-Host "  http://localhost" -ForegroundColor White
Write-Host ""
Write-Host "Database Information:" -ForegroundColor Cyan
Write-Host "  Host: mysql" -ForegroundColor White
Write-Host "  User: quanlyviet" -ForegroundColor White
Write-Host "  Password: quanlyviet123" -ForegroundColor White
Write-Host "  Database: quanlyviet" -ForegroundColor White
Write-Host ""
Write-Host "Useful commands:" -ForegroundColor Cyan
Write-Host "  View logs:     docker compose logs -f" -ForegroundColor White
Write-Host "  Stop services: docker compose down" -ForegroundColor White
Write-Host "  Restart:       docker compose restart" -ForegroundColor White
Write-Host "  Shell access:  docker compose exec php bash" -ForegroundColor White
Write-Host ""
Write-Host "Opening browser in 3 seconds..." -ForegroundColor Yellow
Start-Sleep -Seconds 3

# Open browser
Start-Process "http://localhost"
