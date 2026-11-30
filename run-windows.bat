@echo off
REM ============================================================
REM Honey Nut Sell - Windows One-Click Setup Script
REM Run this AFTER installing PHP + Composer (or Laragon)
REM ============================================================

title Honey Nut Sell - Setup
COLOR 0E

echo.
echo ============================================================
echo   Honey Nut Sell - Windows Setup Script
echo ============================================================
echo.

REM Check PHP
where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP is not installed or not in PATH.
    echo.
    echo Please install PHP first:
    echo   Option 1: Install Laragon from https://laragon.org/download/
    echo             ^then run this script from Laragon's Terminal
    echo   Option 2: Install PHP manually from https://windows.php.net/download/
    echo             ^and add C:\php to PATH
    echo.
    pause
    exit /b 1
)

echo [OK] PHP found:
php -v | findstr /R "PHP 8"
echo.

REM Check Composer
where composer >nul 2>nul
if errorlevel 1 (
    echo [ERROR] Composer is not installed or not in PATH.
    echo.
    echo Please install Composer from: https://getcomposer.org/download/
    echo.
    pause
    exit /b 1
)

echo [OK] Composer found:
composer -V
echo.

REM Check Git
where git >nul 2>nul
if errorlevel 1 (
    echo [ERROR] Git is not installed.
    echo.
    echo Please install Git from: https://git-scm.com/download/win
    echo.
    pause
    exit /b 1
)

echo [OK] Git found.
echo.
echo ============================================================
echo Step 1/8: Installing PHP dependencies (composer install)
echo ============================================================
composer install --no-interaction --prefer-dist
if errorlevel 1 (
    echo [ERROR] composer install failed.
    pause
    exit /b 1
)

echo.
echo ============================================================
echo Step 2/8: Setting up environment (.env)
echo ============================================================
if not exist ".env" (
    copy .env.example .env >nul
    echo [OK] .env file created from .env.example
) else (
    echo [SKIP] .env already exists
)
php artisan key:generate --force
echo.

echo ============================================================
echo Step 3/8: Creating SQLite database
echo ============================================================
if not exist "database\database.sqlite" (
    type nul > database\database.sqlite
    echo [OK] Empty SQLite database created
) else (
    echo [SKIP] database.sqlite already exists
)
echo.

echo ============================================================
echo Step 4/8: Running migrations (creating tables)
echo ============================================================
php artisan migrate --force
if errorlevel 1 (
    echo [ERROR] Migration failed. Trying fresh migration...
    php artisan migrate:fresh --force
)
echo.

echo ============================================================
echo Step 5/8: Seeding sample data (admin, products, payment settings)
echo ============================================================
php artisan db:seed --force
if errorlevel 1 (
    echo [WARNING] Seeder had an issue. Continuing anyway...
)
echo.

echo ============================================================
echo Step 6/8: Linking storage (for image uploads)
echo ============================================================
php artisan storage:link
echo.

echo ============================================================
echo Step 7/8: Generating SMS Webhook token (for auto-payment-verify)
echo ============================================================
php artisan sms:generate-token
if errorlevel 1 (
    echo [WARNING] SMS token generation failed. You can run it later manually.
)
echo.

echo ============================================================
echo Step 8/8: Clearing cache
REM ============================================================
php artisan optimize:clear >nul 2>nul
echo.

echo ============================================================
echo   SETUP COMPLETE!
echo ============================================================
echo.
echo Admin Login:
echo   URL:      http://localhost:8000/admin
echo   Phone:    01000000000
echo   Password: admin123
echo.
echo Demo Customer:
echo   Phone:    01700000000
echo   Password: customer123
echo.
echo SMS Auto-Verify (zero-cost payment verification):
echo   Read:    SMS-AUTO-VERIFY.md
    echo   Webhook: http://localhost:8000/api/sms-webhook
echo.
echo ============================================================
echo   Starting Laravel dev server...
echo   Press Ctrl+C to stop the server later.
echo ============================================================
echo.
echo Open your browser to: http://localhost:8000
echo.
php artisan serve
pause
