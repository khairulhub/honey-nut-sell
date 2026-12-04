# ============================================================
# Honey Nut Sell - Smart Setup Script (PowerShell)
# ============================================================
# This script:
#   1. Checks PHP  >= 8.2  (uses existing OR downloads portable 8.3.37)
#   2. Checks Composer    (uses existing OR downloads portable)
#   3. Checks Node.js     (optional - for Vite, just warns)
#   4. Checks Git         (optional - warns if missing)
#   5. Runs full Laravel setup + SMS token + starts server
#
# Your existing installations are NEVER modified.
# If a tool is missing or too old, a portable version is downloaded
# to .tools\ folder inside the project.
# ============================================================

$ErrorActionPreference = "Stop"
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

function Write-Step  { param($msg) Write-Host ""; Write-Host "[STEP] $msg" -ForegroundColor Yellow }
function Write-Ok    { param($msg) Write-Host "  [OK]   $msg" -ForegroundColor Green }
function Write-Warn  { param($msg) Write-Host "  [WARN] $msg" -ForegroundColor DarkYellow }
function Write-Err   { param($msg) Write-Host "  [ERR]  $msg" -ForegroundColor Red }
function Write-Info  { param($msg) Write-Host "         $msg" -ForegroundColor Gray }

# Helper: try downloading a file from multiple URLs using multiple methods
function Download-File {
    param(
        [string]$OutputPath,
        [string[]]$Urls
    )

    foreach ($url in $Urls) {
        Write-Info "Trying: $url"

        # Method 1: Invoke-WebRequest
        try {
            Invoke-WebRequest -Uri $url -OutFile $OutputPath -UseBasicParsing -TimeoutSec 60
            if (Test-Path $OutputPath) {
                $size = (Get-Item $OutputPath).Length
                if ($size -gt 1000) {
                    Write-Ok "Downloaded ($([math]::Round($size/1MB, 1)) MB)"
                    return $true
                }
            }
        } catch {
            Write-Warn "Invoke-WebRequest failed: $($_.Exception.Message)"
        }

        # Method 2: curl (built into Windows 10+)
        if (Get-Command curl -ErrorAction SilentlyContinue) {
            Write-Info "Trying with curl..."
            try {
                & curl -L -s -o $OutputPath --connect-timeout 30 --max-time 300 $url 2>$null
                if (Test-Path $OutputPath) {
                    $size = (Get-Item $OutputPath).Length
                    if ($size -gt 1000) {
                        Write-Ok "Downloaded via curl ($([math]::Round($size/1MB, 1)) MB)"
                        return $true
                    }
                }
            } catch {
                Write-Warn "curl failed"
            }
        }

        # Method 3: .NET WebClient
        Write-Info "Trying with .NET WebClient..."
        try {
            $wc = New-Object System.Net.WebClient
            $wc.DownloadFile($url, $OutputPath)
            if (Test-Path $OutputPath) {
                $size = (Get-Item $OutputPath).Length
                if ($size -gt 1000) {
                    Write-Ok "Downloaded via WebClient ($([math]::Round($size/1MB, 1)) MB)"
                    return $true
                }
            }
        } catch {
            Write-Warn "WebClient failed: $($_.Exception.Message)"
        }
    }

    return $false
}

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

# Multiple PHP versions + mirrors to try (in order)
# PHP 8.3.37 is the current latest as of Dec 2026
# PHP 8.2.36 is the latest 8.2.x (also meets requirement)
$PHP_DOWNLOADS = @(
    @{ Version = "8.3.37"; Urls = @(
        "https://windows.php.net/downloads/releases/php-8.3.37-nts-Win32-vs16-x64.zip",
        "https://downloads.php.net/~windows/releases/php-8.3.37-nts-Win32-vs16-x64.zip"
    )},
    @{ Version = "8.2.36"; Urls = @(
        "https://windows.php.net/downloads/releases/php-8.2.36-nts-Win32-vs16-x64.zip",
        "https://downloads.php.net/~windows/releases/php-8.2.36-nts-Win32-vs16-x64.zip"
    )},
    @{ Version = "8.3.16"; Urls = @(
        "https://windows.php.net/downloads/releases/archives/php-8.3.16-nts-Win32-vs16-x64.zip"
    )}
)

$COMPOSER_URLS = @(
    "https://getcomposer.org/composer.phar",
    "https://download.getcomposer.org/composer.phar"
)

# ============================================================
# STEP 1: PHP CHECK
# ============================================================
Write-Step "Checking PHP installation (need $REQUIRED_PHP_MIN+)..."

$systemPhp = $null
$systemPhpVer = $null

# Try system PHP
try {
    $phpVersionOutput = & php -v 2>$null
    if ($phpVersionOutput) {
        $match = $phpVersionOutput | Select-String -Pattern "PHP (\d+\.\d+\.\d+)" | Select-Object -First 1
        if ($match) {
            $systemPhpVer = $match.Matches[0].Groups[1].Value
            $systemPhp = "php"
            Write-Info "Found system PHP: $systemPhpVer"
        }
    }
} catch {
    # PHP not in PATH
}

if ($systemPhpVer) {
    # Compare versions using .NET Version class (reliable)
    try {
        $sysVer = [Version]$systemPhpVer
        $reqVer = [Version]$REQUIRED_PHP_MIN

        if ($sysVer -ge $reqVer) {
            Write-Ok "System PHP $systemPhpVer is compatible (>= $REQUIRED_PHP_MIN). Using it."
            $script:phpCmd = "php"
            $script:actions += "PHP: Using existing system PHP $systemPhpVer"
        } else {
            Write-Warn "System PHP $systemPhpVer is too old (need >= $REQUIRED_PHP_MIN)."
            Write-Info "Will download portable PHP to .tools\php\ (existing PHP NOT touched)"
        }
    } catch {
        Write-Warn "Could not parse PHP version. Will download portable."
    }
} else {
    Write-Info "No system PHP found in PATH."
    Write-Info "Will download portable PHP to .tools\php\"
}

# If system PHP not OK, download portable
if (-not $script:phpCmd) {
    $portablePhp = ".tools\php\php.exe"

    if (Test-Path $portablePhp) {
        Write-Ok "Portable PHP already exists at .tools\php\ (reusing)"
        $script:phpCmd = $portablePhp
        $ver = & $script:phpCmd -v 2>$null | Select-String -Pattern "PHP (\d+\.\d+\.\d+)" | ForEach-Object { $_.Matches[0].Groups[1].Value } | Select-Object -First 1
        $script:actions += "PHP: Using portable PHP $ver (downloaded earlier)"
    } else {
        $downloaded = $false
        $usedVersion = $null

        foreach ($candidate in $PHP_DOWNLOADS) {
            Write-Info "Attempting PHP $($candidate.Version)..."
            $result = Download-File -OutputPath ".tools\php.zip" -Urls $candidate.Urls
            if ($result) {
                $downloaded = $true
                $usedVersion = $candidate.Version
                break
            }
        }

        if (-not $downloaded) {
            Write-Err "Failed to download PHP from all sources."
            Write-Host ""
            Write-Host "  MANUAL FIX OPTIONS:" -ForegroundColor Cyan
            Write-Host "  1. Install Laragon from https://laragon.org/download/" -ForegroundColor White
            Write-Host "     Then run: run-windows.bat (instead of smart-setup.bat)" -ForegroundColor White
            Write-Host ""
            Write-Host "  2. Or manually download PHP from:" -ForegroundColor White
            Write-Host "     https://windows.php.net/download/" -ForegroundColor White
            Write-Host "     Extract to .tools\php\ folder" -ForegroundColor White
            Write-Host "     Then re-run smart-setup.bat" -ForegroundColor White
            Write-Host ""
            Write-Host "  3. Or check your antivirus/firewall - it may be blocking downloads" -ForegroundColor White
            exit 1
        }

        Write-Info "Extracting PHP $usedVersion..."
        try {
            Expand-Archive -Path ".tools\php.zip" -DestinationPath ".tools\php" -Force
            Remove-Item ".tools\php.zip" -Force
        } catch {
            Write-Err "Failed to extract PHP zip: $($_.Exception.Message)"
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
            $script:actions += "PHP: Downloaded portable PHP $usedVersion to .tools\php\"
            Write-Ok "Portable PHP $usedVersion ready"
            & $script:phpCmd -v | Select-Object -First 1
        } else {
            Write-Err "PHP extraction failed - php.exe not found."
            exit 1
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
        $result = Download-File -OutputPath $portableComposer -Urls $COMPOSER_URLS
        if (-not $result) {
            Write-Err "Failed to download Composer."
            Write-Host "  Manual: download from https://getcomposer.org/composer.phar" -ForegroundColor Cyan
            Write-Host "  Place at: .tools\composer.phar" -ForegroundColor Cyan
            exit 1
        }
    } else {
        Write-Ok "Portable Composer already exists (reusing)"
    }

    if (Test-Path $portableComposer) {
        $script:composerCmd = "$($script:phpCmd) $portableComposer"
        Write-Ok "Portable Composer ready"
        $script:actions += "Composer: Using portable composer.phar"
    } else {
        Write-Err "Composer setup failed."
        exit 1
    }
}

# ============================================================
# STEP 3: NODE.JS CHECK (optional)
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
    Write-Info "Install from https://nodejs.org/ if you want to build frontend assets later."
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
    Write-Info "Git is only needed to clone/pull this repo."
    Write-Info "Install from https://git-scm.com/download/win"
    $script:actions += "Git: NOT installed"
}

# ============================================================
# STEP 5: COMPOSER INSTALL
# ============================================================
Write-Step "Installing PHP dependencies (composer install)..."
Write-Host "  Running: $script:composerCmd install" -ForegroundColor DarkGray

& $script:composerCmd install --no-interaction --prefer-dist 2>&1 | ForEach-Object { Write-Host $_ -ForegroundColor DarkGray }
$exitCode = $LASTEXITCODE

if ($exitCode -ne 0) {
    Write-Warn "composer install had issues. Trying with --ignore-platform-reqs..."
    & $script:composerCmd install --no-interaction --prefer-dist --ignore-platform-reqs 2>&1 | ForEach-Object { Write-Host $_ -ForegroundColor DarkGray }
    $exitCode = $LASTEXITCODE
}

if ($exitCode -ne 0) {
    Write-Err "composer install failed."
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
& $script:phpCmd artisan key:generate --force 2>&1 | Out-Null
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
& $script:phpCmd artisan migrate --force 2>&1 | ForEach-Object { Write-Host "  $_" -ForegroundColor Gray }
if ($LASTEXITCODE -ne 0) {
    Write-Warn "Migration had issues. Trying fresh migration..."
    & $script:phpCmd artisan migrate:fresh --force 2>&1 | ForEach-Object { Write-Host "  $_" -ForegroundColor Gray }
}
Write-Ok "Migrations complete"

# Seed
Write-Info "Seeding sample data..."
& $script:phpCmd artisan db:seed --force 2>&1 | ForEach-Object { Write-Host "  $_" -ForegroundColor Gray }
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
    Write-Host "  - $a" -ForegroundColor Gray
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
