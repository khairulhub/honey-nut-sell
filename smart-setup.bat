@echo off
REM ============================================================
REM Honey Nut Sell - SMART Setup Script
REM ============================================================
REM This script:
REM   1. Checks your existing PHP version (need 8.2+)
REM   2. If PHP is fine → uses it (doesn't touch your setup)
REM   3. If PHP too old or missing → downloads portable PHP 8.3 to .tools\php\
REM   4. Same for Composer (uses existing OR downloads portable)
REM   5. Runs full Laravel setup + SMS token + starts server
REM
REM Your existing PHP/Node/Apache installation is NEVER touched.
REM ============================================================

title Honey Nut Sell - Smart Setup
COLOR 0E
setlocal enabledelayedexpansion

echo.
echo ============================================================
echo   Honey Nut Sell - SMART Setup
echo   (Auto-detects PHP/Composer, downloads if needed)
echo ============================================================
echo.

REM Create tools directory (won't be pushed to git)
if not exist ".tools" mkdir ".tools"

REM ============================================================
REM STEP 1: PHP DETECTION
REM ============================================================
echo [1/6] Checking PHP installation...
set "PHP_CMD="
set "PHP_OK=0"
set "PHP_VER="

REM Try system PHP first
where php >nul 2>nul
if !errorlevel! equ 0 (
    for /f "tokens=2" %%v in ('php -v 2^>nul ^| findstr /R "PHP [0-9]"') do set "PHP_VER=%%v"
    if defined PHP_VER (
        echo   Found system PHP: !PHP_VER!
        
        REM Extract major and minor version
        for /f "tokens=1,2 delims=." %%a in ("!PHP_VER!") do (
            set "PHP_MAJOR=%%a"
            set "PHP_MINOR=%%b"
        )
        
        REM Remove leading zeros for proper numeric comparison
        if "!PHP_MAJOR:~0,1!"=="0" set "PHP_MAJOR=!PHP_MAJOR:~1!"
        if "!PHP_MINOR:~0,1!"=="0" set /a "PHP_MINOR=!PHP_MINOR!+0"
        
        REM Check if version >= 8.2
        set "PHP_COMPATIBLE=0"
        if !PHP_MAJOR! GTR 8 set "PHP_COMPATIBLE=1"
        if !PHP_MAJOR! EQU 8 if !PHP_MINOR! GEQ 2 set "PHP_COMPATIBLE=1"
        
        if !PHP_COMPATIBLE! equ 1 (
            echo   ✓ System PHP !PHP_VER! is compatible (need 8.2+)
            set "PHP_OK=1"
            set "PHP_CMD=php"
        ) else (
            echo   ✗ System PHP !PHP_VER! is too old (need 8.2+)
            echo   → Will download portable PHP 8.3 (your existing PHP won't be touched)
        )
    ) else (
        echo   ✗ Could not detect PHP version
        echo   → Will download portable PHP 8.3
    )
) else (
    echo   ✗ No system PHP found
    echo   → Will download portable PHP 8.3
)
echo.

REM If system PHP is not OK, download portable PHP 8.3
if !PHP_OK! equ 0 (
    if exist ".tools\php\php.exe" (
        echo   ✓ Portable PHP already downloaded at .tools\php\
        set "PHP_CMD=.tools\php\php.exe"
        set "PHP_OK=1"
    ) else (
        echo   Downloading PHP 8.3.13 portable (NTS VS16 x64)...
        echo   This is a one-time download (~30MB). Please be patient.
        echo.
        
        powershell -NoProfile -ExecutionPolicy Bypass -Command "try { [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://windows.php.net/downloads/releases/php-8.3.13-nts-Win32-vs16-x64.zip' -OutFile '.tools\php.zip' -UseBasicParsing } catch { Write-Host 'Primary URL failed, trying mirror...'; Invoke-WebRequest -Uri 'https://museum.php.net/php8/php-8.3.13-nts-Win32-vs16-x64.zip' -OutFile '.tools\php.zip' -UseBasicParsing }"
        
        if exist ".tools\php.zip" (
            echo   Extracting PHP...
            powershell -NoProfile -ExecutionPolicy Bypass -Command "Expand-Archive -Path '.tools\php.zip' -DestinationPath '.tools\php' -Force"
            del ".tools\php.zip"
            
            REM Configure php.ini — enable required extensions
            if exist ".tools\php\php.ini-development" (
                copy ".tools\php\php.ini-development" ".tools\php\php.ini" >nul
                echo   Enabling PHP extensions...
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension_dir = \"ext\"', 'extension_dir = \"ext\"' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=mbstring', 'extension=mbstring' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=openssl', 'extension=openssl' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=pdo_sqlite', 'extension=pdo_sqlite' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=fileinfo', 'extension=fileinfo' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=curl', 'extension=curl' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=gd', 'extension=gd' | Set-Content '.tools\php\php.ini'"
                powershell -NoProfile -ExecutionPolicy Bypass -Command "(Get-Content '.tools\php\php.ini') -replace ';extension=zip', 'extension=zip' | Set-Content '.tools\php\php.ini'"
                echo   ✓ PHP extensions enabled
            )
            
            if exist ".tools\php\php.exe" (
                set "PHP_CMD=.tools\php\php.exe"
                set "PHP_OK=1"
                echo   ✓ Portable PHP 8.3 ready
                !PHP_CMD! -v | findstr /R "PHP [0-9]"
            ) else (
                echo [ERROR] PHP extraction failed.
                echo Please install Laragon from https://laragon.org/download/
                pause
                exit /b 1
            )
        ) else (
            echo [ERROR] Failed to download PHP.
            echo.
            echo Options:
            echo   1. Check your internet connection
            echo   2. Install Laragon from https://laragon.org/download/
            echo   3. Manually install PHP 8.2+ from https://windows.php.net/
            pause
            exit /b 1
        )
    )
)
echo.

REM ============================================================
REM STEP 2: COMPOSER DETECTION
REM ============================================================
echo [2/6] Checking Composer installation...
set "COMPOSER_CMD="
set "COMPOSER_OK=0"

where composer >nul 2>nul
if !errorlevel! equ 0 (
    echo   ✓ Found system Composer:
    composer -V 2>nul
    set "COMPOSER_OK=1"
    set "COMPOSER_CMD=composer"
) else (
    echo   ✗ No system Composer found
    
    REM Check if we have composer.phar locally
    if not exist ".tools\composer.phar" (
        echo   Downloading Composer (composer.phar)...
        powershell -NoProfile -ExecutionPolicy Bypass -Command "[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -Uri 'https://getcomposer.org/composer.phar' -OutFile '.tools\composer.phar' -UseBasicParsing"
    )
    
    if exist ".tools\composer.phar" (
        echo   ✓ Portable Composer ready
        set "COMPOSER_OK=1"
        set "COMPOSER_CMD=!PHP_CMD! .tools\composer.phar"
    ) else (
        echo [ERROR] Failed to download Composer.
        echo Please install Composer from https://getcomposer.org/download/
        pause
        exit /b 1
    )
)
echo.

REM ============================================================
REM STEP 3: GIT DETECTION
REM ============================================================
echo [3/6] Checking Git installation...
where git >nul 2>nul
if !errorlevel! neq 0 (
    echo [ERROR] Git is not installed.
    echo.
    echo Please install Git from: https://git-scm.com/download/win
    pause
    exit /b 1
)
echo   ✓ Git found
echo.

REM ============================================================
REM STEP 4: COMPOSER INSTALL
REM ============================================================
echo [4/6] Installing PHP dependencies (composer install)...
echo ============================================================
!COMPOSER_CMD! install --no-interaction --prefer-dist
if !errorlevel! neq 0 (
    echo [ERROR] composer install failed.
    echo Try running: !COMPOSER_CMD! install --no-interaction --prefer-dist --ignore-platform-reqs
    pause
    exit /b 1
)
echo.

REM ============================================================
REM STEP 5: LARAVEL SETUP
REM ============================================================
echo [5/6] Setting up Laravel (env, database, migrations, seed)...
echo ============================================================

REM .env file
if not exist ".env" (
    copy .env.example .env >nul
    echo ✓ .env created
) else (
    echo ✓ .env already exists
)

REM App key
!PHP_CMD! artisan key:generate --force

REM SQLite database
if not exist "database\database.sqlite" (
    type nul > database\database.sqlite
    echo ✓ SQLite database created
)

REM Migrate
!PHP_CMD! artisan migrate --force
if !errorlevel! neq 0 (
    echo [WARNING] Migration had issues. Trying fresh migration...
    !PHP_CMD! artisan migrate:fresh --force
)

REM Seed
!PHP_CMD! artisan db:seed --force

REM Storage link
!PHP_CMD! artisan storage:link

echo.

REM ============================================================
REM STEP 6: SMS TOKEN + CACHE CLEAR
REM ============================================================
echo [6/6] Generating SMS webhook token + clearing cache...
echo ============================================================
!PHP_CMD! artisan sms:generate-token
!PHP_CMD! artisan optimize:clear >nul 2>nul
echo.

echo ============================================================
echo   ✓✓✓ SETUP COMPLETE! ✓✓✓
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
echo 📲 SMS Auto-Verify Setup:
echo   Read:    SMS-AUTO-VERIFY.md (5 min setup, 0 cost)
echo   Webhook: http://localhost:8000/api/sms-webhook
echo.
echo ============================================================
echo   Starting Laravel dev server...
echo   Press Ctrl+C to stop the server.
echo ============================================================
echo.
echo Open browser to: http://localhost:8000
echo.

!PHP_CMD! artisan serve
pause
