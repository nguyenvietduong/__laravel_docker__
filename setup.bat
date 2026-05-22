@echo off
echo ========================================
echo   Laravel 12 + Docker Setup Script
echo ========================================
echo.

REM Check Docker is running
docker info > nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Docker is not running! Please start Docker Desktop.
    pause
    exit /b 1
)

echo [1/4] Building Docker containers...
docker-compose build

echo.
echo [2/4] Starting containers...
docker-compose up -d

echo.
echo [3/4] Installing Laravel 12...
docker-compose exec app composer create-project laravel/laravel . "^12.0" --prefer-dist

echo.
echo Installing Redis client (predis)...
docker-compose exec app composer require predis/predis

echo.
echo [4/4] Setting up Laravel...
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo   App:        http://localhost:8080
echo   phpMyAdmin: http://localhost:8081
echo.
pause
