@echo off
REM ============================================================
REM Honey Nut Sell - Smart Setup (Wrapper)
REM This .bat just calls the PowerShell script for reliability.
REM PowerShell is much better at version checks + downloads.
REM ============================================================

title Honey Nut Sell - Smart Setup
COLOR 0E

echo.
echo ============================================================
echo   Honey Nut Sell - SMART SETUP
echo   (Auto-checks PHP, Composer, Node, Git)
echo   (Downloads/updates only what's needed)
echo ============================================================
echo.

powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0smart-setup.ps1"

if %errorlevel% neq 0 (
    echo.
    echo [ERROR] Setup failed. See messages above.
    pause
    exit /b %errorlevel%
)

echo.
pause
