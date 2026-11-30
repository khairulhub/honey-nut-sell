#!/usr/bin/env bash
# Quick setup script for Honey Nut Sell (Linux/Mac)
# Run: bash setup.sh

set -e

echo "🍯 Honey Nut Sell - Setup"
echo "========================="

# Check PHP
if ! command -v php &> /dev/null; then
    echo "❌ PHP not found. Install PHP 8.2+ first."
    exit 1
fi

# Check composer
if ! command -v composer &> /dev/null; then
    echo "❌ Composer not found. Install from https://getcomposer.org"
    exit 1
fi

echo "→ Installing PHP dependencies..."
composer install --no-interaction --prefer-dist

echo "→ Environment setup..."
[ ! -f .env ] && cp .env.example .env
php artisan key:generate --force

echo "→ Database setup (SQLite)..."
touch database/database.sqlite
php artisan migrate --force

echo "→ Seeding sample data..."
php artisan db:seed --force

echo "→ Storage link..."
php artisan storage:link

echo "→ Generating SMS Webhook token..."
php artisan sms:generate-token

echo "→ Clearing cache..."
php artisan optimize:clear

echo ""
echo "✅ Setup complete!"
echo ""
echo "👉 Admin login:"
echo "   Phone:    01000000000"
echo "   Password: admin123"
echo ""
echo "👉 Demo customer:"
echo "   Phone:    01700000000"
echo "   Password: customer123"
echo ""
echo "📲 For SMS auto-verify setup (zero-cost payment verification):"
echo "   See: SMS-AUTO-VERIFY.md"
echo ""
echo "🚀 Start the server with: php artisan serve"
echo "   Then visit: http://localhost:8000"
