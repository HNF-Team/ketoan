@echo off
REM Auto-start script for Quản Lý Việt

echo.
echo ========================================
echo Quản Lý Việt - Docker Setup
echo ========================================
echo.

REM Check if Docker is running
docker info >nul 2>&1
if errorlevel 1 (
    echo ERROR: Docker is not running. Please start Docker Desktop first.
    pause
    exit /b 1
)

echo Starting services...
docker compose up -d

REM Wait for services
echo Waiting for services to be ready...
timeout /t 10 /nobreak

REM Check if containers are running
docker ps | findstr quanlyviet_php >nul
if errorlevel 1 (
    echo ERROR: PHP container failed to start
    docker compose logs
    pause
    exit /b 1
)

docker ps | findstr quanlyviet_mysql >nul
if errorlevel 1 (
    echo ERROR: MySQL container failed to start
    docker compose logs
    pause
    exit /b 1
)

echo.
echo ========================================
echo Successfully Started!
echo ========================================
echo.
echo Web Application: http://localhost
echo.
echo Database:
echo   Host: mysql
echo   User: quanlyviet
echo   Password: quanlyviet123
echo.
echo To view logs: docker compose logs -f
echo To stop:      docker compose down
echo.

start http://localhost

pause
