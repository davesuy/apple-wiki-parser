#!/bin/bash

# Apple Wiki Parser - Quick Setup Script
# This script automates the installation process

set -e  # Exit on error

echo "🍎 Apple Wiki Parser - Quick Setup"
echo "=================================="
echo ""

# Check if running in correct directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: Please run this script from the project root directory"
    exit 1
fi

# Step 1: Install Composer dependencies
echo "📦 Installing PHP dependencies..."
composer install --no-interaction

# Step 2: Check if .env exists
if [ ! -f ".env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
    php artisan key:generate
else
    echo "✅ .env file already exists"
fi

# Step 3: Configure database
echo "🗄️  Configuring database..."
if grep -q "DB_CONNECTION=mysql" .env; then
    echo "⚠️  MySQL configuration detected. Please ensure your database is set up."
    echo "   Database settings in .env:"
    grep "^DB_" .env || true
fi

# Step 4: Run migrations
echo "🔨 Running database migrations..."
php artisan migrate --force

# Step 5: Check for HTML source file
HTML_FILE="storage/app/apple_wiki_models.html"
if [ ! -f "$HTML_FILE" ]; then
    echo "⚠️  Warning: Source HTML file not found at $HTML_FILE"
    echo "   Please download the Apple Wiki Models page and save it to this location."
    echo "   URL: https://theapplewiki.com/wiki/Models"
    echo ""
    echo "   Using sample data for demonstration..."
    if [ -f "storage/app/sample_apple_wiki_models.html" ]; then
        cp storage/app/sample_apple_wiki_models.html "$HTML_FILE"
        echo "✅ Copied sample data"
    fi
fi

# Step 6: Parse HTML data
if [ -f "$HTML_FILE" ]; then
    echo "🔍 Parsing Apple Wiki HTML..."
    php scripts/parse_apple_wiki.php

    # Step 7: Seed database
    echo "📥 Importing devices into database..."
    php artisan db:seed --class=DevicesSeeder

    # Step 8: Copy JSON for standalone page
    echo "📋 Copying data for standalone HTML page..."
    cp storage/app/parsed_devices.json public/
else
    echo "❌ Cannot parse data: HTML file not found"
fi

# Step 9: Install Node dependencies (optional)
if command -v npm &> /dev/null; then
    echo "📦 Installing Node dependencies..."
    npm install --silent
else
    echo "⚠️  npm not found. Skipping Node dependencies."
    echo "   Frontend assets may not be compiled."
fi

# Step 10: Export database
echo "💾 Creating database dump..."
if [ -f "database/database.sqlite" ]; then
    sqlite3 database/database.sqlite ".dump devices__ios" > storage/app/devices_dump.sql
    echo "✅ SQLite dump created at storage/app/devices_dump.sql"
fi

echo ""
echo "✅ Setup Complete!"
echo ""
echo "📊 Database Statistics:"
php artisan tinker --execute="echo 'Total devices: ' . \App\Models\Device::count() . PHP_EOL;"

echo ""
echo "🚀 To start the application:"
echo "   php artisan serve"
echo ""
echo "🌐 Then visit:"
echo "   Laravel App:     http://localhost:8000"
echo "   Standalone HTML: http://localhost:8000/standalone.html"
echo ""
echo "📚 Documentation:"
echo "   README.md              - Setup and usage instructions"
echo "   DEVELOPMENT_NOTES.md   - Technical details and approach"
echo "   DATA_ASSESSMENT.md     - Data quality analysis"
echo ""

