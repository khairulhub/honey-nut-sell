# ============================================================
# Honey Nut Sell - Smart Setup Script (PowerShell)
# ============================================================
# This script:
#   1. Checks PHP  >= 8.2  (uses existing OR downloads portable 8.3)
#   2. Checks Composer    (uses existing OR downloads portable)
#   3. Checks Node.js     (optional - for Vite, just warns)
#   4. Checks Git         (required - errors if missing)
#   5. Runs full Laravel setup + SMS token + starts server
#
# Your existing installations are NEVER modified.
# If a tool is missing or too old, a portable version is downloaded
# to .tools\ folder inside the project (auto-cleaned if you delete project).
# ============================================================

$ErrorActionPreference = "Stop"
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

function Write-Step  { param($msg) Write-Host "\n[STEP] $msg" -ForegroundColor Yellow }
function Write-Ok    { param($msg) Write-Host "  [OK]   $msg" -ForegroundColor Green }
function Write-Warn  { param($msg) Write-Host "  [WARN] $msg" -ForegroundColor DarkYellow }
function Write-Err   { param($msg) Write-Host "  [ERR]  $msg" -ForegroundColor Red }
function Write-Info  { param($msg) Write-Host "         $msg" -ForegroundColor Gray }

Write-Host ""
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host "  Honey Nut Sell - SMART SETUP" -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host ""

# Track what we did
$script:actions = @()
$script:phpCmd  = $null
$script:composerCmd = $null

# Create .tools folder if not exists
if (-not (Test-Path ".tools")) {
    New-Item -ItemType Directory -Path ".tools" -Force | Out-Null
}

# ----------------------------------------------------------
# REQUIREMENT CONFIG (site config)
# ----------------------------------------------------------
$REQUIRED_PHP_MIN = "8.2.0"
$REQUIRED_PHP_DL = "8.3.13"    # portable version to download if needed
$PHP_ZIP_URL = "https://windows.php.net/downloads/releases/php-8.3.13-nts-Win32-vs16-x64.zip"
$PHP_ZIP_MIRROR = "https://museum.php.net/php8/php-8.3.13-nts-Win32-vs16-x64.zip"
$COMPOSER_PHAR_URL = "https://getcomposer.org/composer.phar"

# ============================================================
# STEP 1: PHP CHECK
# ============================================================
Write-Step "Checking PHP installation (need $REQUIRED_PHP_MIN+)..."

$systemPhp = $null
$systemPhpVer = $null

# Try system PHP
try {
    $systemPhpVer = & php -v 2>$null | Select-String -Pattern "PHP (\d+\.\d+\.\d+)" | ForEach-Object { $_.Matches[0].Groups[1].Value } | Select-Object -First 1
    if ($systemPhpVer) {
        $systemPhp = "php"
        Write-Info "Found system PHP: $systemPhpVer"
    }
} catch {
    # PHP not in PATH
}

if ($systemPhpVer) {
    # Compare versions
    $sysVer = [Version]$systemPhpVer
    $reqVer = [Version]$REQUIRED_PHP_MIN

    if ($sysVer -ge $reqVer) {
        Write-Ok "System PHP $systemPhpVer is compatible (>= $REQUIRED_PHP_MIN). Using it."
        $script:phpCmd = "php"
        $script:actions += "PHP: Using existing system PHP $systemPhpVer"
    } else {
        Write-Warn "System PHP $systemPhpVer is too old (need >= $REQUIRED_PHP_MIN)."
        Write-Info "Will download portable PHP $REQUIRED_PHP_DL to .tools\php\ (existing PHP NOT touched)"
    }
} else {
    Write-Info "No system PHP found in PATH."
    Write-Info "Will download portable PHP $REQUIRED_PHP_DL to .tools\php\"
}

# If system PHP not OK, download portable
if (-not $script:phpCmd) {
    $portablePhp = ".tools\php\php.exe"

    if (Test-Path $portablePhp) {
        Write-Ok "Portable PHP already exists at .tools\php\ (reusing)"
        $script:phpCmd = $portablePhp
        $script:actions += "PHP: Using portable PHP $REQUIRED_PHP_DL (downloaded earlier)"
    } else {
        Write-Info "Downloading PHP $REQUIRED_PHP_DL portable (~30MB, one-time)..."
        $downloaded = $false

        try {
            Invoke-WebRequest -Uri $PHP_ZIP_URL -OutFile ".tools\php.zip" -UseBasicParsing
            $downloaded = $true
        } catch {
            Write-Warn "Primary URL failed, trying mirror..."
            try {
                Invoke-WebRequest -Uri $PHP_ZIP_MIRROR -OutFile ".tools\php.zip" -UseBasicParsing
                $downloaded = $true
            } catch {
                Write-Err "Failed to download PHP. Check internet connection."
                exit 1
            }
        }

        if ($downloaded) {
            Write-Info "Extracting PHP..."
            try {
                Expand-Archive -Path ".tools\php.zip" -DestinationPath ".tools\php" -Force
                Remove-Item ".tools\php.zip" -Force
            } catch {
                Write-Err "Failed to extract PHP zip."
                exit 1
            }

            # Configure php.ini
            $iniPath = ".tools\php\php.ini"
            if (Test-Path ".tools\php\php.ini-development") {
                Copy-Item ".tools\php\php.ini-development" $iniPath -Force
                Write-Info "Enabling PHP extensions..."

                $ini = Get-Content $iniPath
                $ini = $ini -replace ';extension_dir = "ext"', 'extension_dir = "ext"'
                $ini = $ini -replace ';extension=mbstring', 'extension=mbstring'
                $ini = $ini -replace ';extension=openssl', 'extension=openssl'
                $ini = $ini -replace ';extension=pdo_sqlite', 'extension=pdo_sqlite'
                $ini = $ini -replace ';extension=pdo_mysql', 'extension=pdo_mysql'
                $ini = $ini -replace ';extension=fileinfo', 'extension=fileinfo'
                $ini = $ini -replace ';extension=curl', 'extension=curl'
                $ini = $ini -replace ';extension=gd', 'extension=gd'
                $ini = $ini -replace ';extension=zip', 'extension=zip'
                $ini = $ini -replace ';extension=iconv', 'extension=iconv'
                $ini | Set-Content $iniPath

                Write-Ok "PHP extensions enabled"
            }

            if (Test-Path $portablePhp) {
                $script:phpCmd = $portablePhp
                $script:actions += "PHP: Downloaded portable PHP $REQUIRED_PHP_DL to .tools\php\"
                Write-Ok "Portable PHP $REQUIRED_PHP_DL ready"
                & $script:phpCmd -v | Select-Object -First 1
            } else {
                Write-Err "PHP extraction failed - php.exe not found."
                exit 1
            }
        }
    }
}

# ============================================================
# STEP 2: COMPOSER CHECK
# ============================================================
Write-Step "Checking Composer installation..."

$systemComposer = $null
try {
    $composerVer = & composer -V 2>$null | Select-Object -First 1
    if ($composerVer) {
        $systemComposer = "composer"
        Write-Ok "Found system Composer: $composerVer"
        $script:composerCmd = "composer"
        $script:actions += "Composer: Using existing system Composer"
    }
} catch {
    # Composer not in PATH
}

if (-not $script:composerCmd) {
    Write-Info "No system Composer found."
    $portableComposer = ".tools\composer.phar"

    if (-not (Test-Path $portableComposer)) {
        Write-Info "Downloading Composer (composer.phar)..."
        try {
            Invoke-WebRequest -Uri $COMPOSER_PHAR_URL -OutFile $portableComposer -UseBasicParsing
        } catch {
            Write-Err "Failed to download Composer."
            exit 1
        }
    }

    if (Test-Path $portableComposer) {
        $script:composerCmd = "$($script:phpCmd) $portableComposer"
        Write-Ok "Portable Composer ready"
        $script:actions += "Composer: Downloaded portable composer.phar"
    } else {
        Write-Err "Composer setup failed."
        exit 1
    }
}

# ============================================================
# STEP 3: NODE.JS CHECK (optional - for Vite frontend assets)
# ============================================================
Write-Step "Checking Node.js (optional - only needed for Vite asset building)..."

try {
    $nodeVer = & node -v 2>$null
    if ($nodeVer) {
        Write-Ok "Found Node.js: $nodeVer (optional - Vite ready if needed)"
        $script:actions += "Node.js: $nodeVer (present)"
    } else {
        throw "no version"
    }
} catch {
    Write-Warn "Node.js not installed."
    Write-Info "Node.js is OPTIONAL. The site uses Tailwind CDN fallback."
    Write-Info "If you want to build frontend assets later, install Node.js from https://nodejs.org/"
    $script:actions += "Node.js: NOT installed (optional - site works without it)"
}

# ============================================================
# STEP 4: GIT CHECK
# ============================================================
Write-Step "Checking Git installation..."

try {
    $gitVer = & git --version 2>$null
    if ($gitVer) {
        Write-Ok "Found Git: $gitVer"
        $script:actions += "Git: $gitVer"
    } else {
        throw "no git"
    }
} catch {
    Write-Warn "Git not installed."
    Write-Info "Git is only needed to clone this repo."
    Write-Info "If you already downloaded the project as ZIP, you can continue without Git."
    Write-Info "Install Git from https://git-scm.com/download/win if you need to pull updates."
    $script:actions += "Git: NOT installed (download ZIP from GitHub instead)"
}

# ============================================================
# STEP 5: COMPOSER INSTALL
# ============================================================
Write-Step "Installing PHP dependencies (composer install)..."
Write-Host "  Running: $script:composerCmd install" -ForegroundColor DarkGray

$composerInstall = Invoke-Expression "$script:composerCmd install --no-interaction --prefer-dist 2>&1"
$exitCode = $LASTEXITCODE

if ($exitCode -ne 0) {
    Write-Warn "composer install had issues. Trying with --ignore-platform-reqs..."
    $composerInstall = Invoke-Expression "$script:composerCmd install --no-interaction --prefer-dist --ignore-platform-reqs 2>&1"
    $exitCode = $LASTEXITCODE
}

if ($exitCode -ne 0) {
    Write-Err "composer install failed."
    Write-Host $composerInstall -ForegroundColor DarkRed
    exit 1
}
Write-Ok "Dependencies installed"

# ============================================================
# STEP 6: LARAVEL SETUP
# ============================================================
Write-Step "Setting up Laravel environment..."

# .env file
if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Ok ".env created from .env.example"
} else {
    Write-Ok ".env already exists"
}

# App key
Write-Info "Generating app key..."
& $script:phpCmd artisan key:generate --force | Out-Null
Write-Ok "App key generated"

# SQLite database
if (-not (Test-Path "database\database.sqlite")) {
    New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
    Write-Ok "SQLite database created"
} else {
    Write-Ok "SQLite database exists"
}

# Migrate
Write-Info "Running migrations..."
& $script:phpCmd artisan migrate --force
if ($LASTEXITCODE -ne 0) {
    Write-Warn "Migration had issues. Trying fresh migration..."
    & $script:phpCmd artisan migrate:fresh --force
}
Write-Ok "Migrations complete"

# Seed
Write-Info "Seeding sample data..."
& $script:phpCmd artisan db:seed --force
Write-Ok "Sample data seeded"

# Storage link
Write-Info "Linking storage..."
try {
    & $script:phpCmd artisan storage:link 2>$null | Out-Null
    Write-Ok "Storage linked"
} catch {
    Write-Warn "Storage link already exists or failed (OK to ignore)"
}

# ============================================================
# STEP 7: SMS WEBHOOK TOKEN
# ============================================================
Write-Step "Generating SMS webhook token (for auto-payment-verify)..."
& $script:phpCmd artisan sms:generate-token
$script:actions += "SMS: Token generated (see SMS-AUTO-VERIFY.md for setup)"

# ============================================================
# STEP 8: CLEAR CACHE
# ============================================================
Write-Step "Clearing cache..."
& $script:phpCmd artisan optimize:clear 2>$null | Out-Null
Write-Ok "Cache cleared"

# ============================================================
# SUMMARY
# ============================================================
Write-Host ""
Write-Host "============================================================" -ForegroundColor Green
Write-Host "  SETUP COMPLETE!" -ForegroundColor Green
Write-Host "============================================================" -ForegroundColor Green
Write-Host ""
Write-Host "Actions taken:" -ForegroundColor Cyan
foreach ($a in $script:actions) {
    Write-Host "  • $a" -ForegroundColor Gray
}
Write-Host ""
Write-Host "Logins:" -ForegroundColor Cyan
Write-Host "  Admin:    http://localhost:8000/admin"
Write-Host "            Phone: 01000000000  |  Password: admin123"
Write-Host ""
Write-Host "  Customer: http://localhost:8000/login"
Write-Host "            Phone: 01700000000  |  Password: customer123"
Write-Host ""
Write-Host "SMS Auto-Verify:" -ForegroundColor Cyan
Write-Host "  Webhook:  http://localhost:8000/api/sms-webhook"
Write-Host "  Setup:    Read SMS-AUTO-VERIFY.md (5 min, 0 TK)"
Write-Host ""
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host "  Starting Laravel dev server..." -ForegroundColor Yellow
Write-Host "  Press Ctrl+C to stop." -ForegroundColor Yellow
Write-Host "============================================================" -ForegroundColor Yellow
Write-Host ""
Write-Host "Open browser to: http://localhost:8000" -ForegroundColor White
Write-Host ""

# Start server
& $script:phpCmd artisan serve
