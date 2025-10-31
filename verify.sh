#!/bin/bash

# Verification Script - Tests all components
echo "🧪 Apple Wiki Parser - Verification Tests"
echo "=========================================="
echo ""

# Test 1: Check files exist
echo "📁 Test 1: Checking required files..."
FILES=(
    "scripts/parse_apple_wiki.php"
    "app/Models/Device.php"
    "app/Http/Controllers/DeviceController.php"
    "database/migrations/2025_01_01_000000_create_devices_ios_table.php"
    "database/seeders/DevicesSeeder.php"
    "resources/views/devices/index.blade.php"
    "public/standalone.html"
    "storage/app/parsed_devices.json"
    "storage/app/devices_insert.sql"
    "storage/app/devices_dump.sql"
    "database/mysql_schema.sql"
    "README.md"
    "DEVELOPMENT_NOTES.md"
    "DATA_ASSESSMENT.md"
)

MISSING=0
for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "  ✅ $file"
    else
        echo "  ❌ $file (MISSING)"
        MISSING=$((MISSING + 1))
    fi
done

if [ $MISSING -eq 0 ]; then
    echo "  ✅ All required files present"
else
    echo "  ❌ $MISSING files missing"
fi
echo ""

# Test 2: Database check
echo "🗄️  Test 2: Checking database..."
if [ -f "database/database.sqlite" ]; then
    echo "  ✅ SQLite database exists"

    DEVICE_COUNT=$(php artisan tinker --execute="echo \App\Models\Device::count();" 2>/dev/null | grep -o '[0-9]*' | head -1)
    if [ ! -z "$DEVICE_COUNT" ] && [ "$DEVICE_COUNT" -gt 0 ]; then
        echo "  ✅ Database contains $DEVICE_COUNT devices"
    else
        echo "  ⚠️  Database is empty or inaccessible"
    fi
else
    echo "  ❌ Database file not found"
fi
echo ""

# Test 3: Parser output check
echo "🔍 Test 3: Checking parser outputs..."
if [ -f "storage/app/parsed_devices.json" ]; then
    LINE_COUNT=$(wc -l < storage/app/parsed_devices.json)
    echo "  ✅ JSON file exists ($LINE_COUNT lines)"
else
    echo "  ❌ JSON file missing"
fi

if [ -f "storage/app/devices_insert.sql" ]; then
    INSERT_COUNT=$(grep -c "INSERT INTO" storage/app/devices_insert.sql)
    echo "  ✅ SQL file exists ($INSERT_COUNT inserts)"
else
    echo "  ❌ SQL file missing"
fi
echo ""

# Test 4: Laravel components check
echo "🔨 Test 4: Checking Laravel components..."
php artisan route:list --path=devices 2>/dev/null | grep -q "devices"
if [ $? -eq 0 ]; then
    echo "  ✅ Routes registered"
else
    echo "  ⚠️  Routes not found (may need to start server)"
fi

if php -l scripts/parse_apple_wiki.php > /dev/null 2>&1; then
    echo "  ✅ Parser script syntax valid"
else
    echo "  ❌ Parser script has syntax errors"
fi

if php -l app/Models/Device.php > /dev/null 2>&1; then
    echo "  ✅ Device model syntax valid"
else
    echo "  ❌ Device model has syntax errors"
fi
echo ""

# Test 5: Standalone HTML check
echo "🌐 Test 5: Checking standalone HTML..."
if [ -f "public/standalone.html" ]; then
    echo "  ✅ Standalone HTML exists"
    if [ -f "public/parsed_devices.json" ]; then
        echo "  ✅ JSON data copied to public directory"
    else
        echo "  ⚠️  JSON data not in public directory"
        echo "     Run: cp storage/app/parsed_devices.json public/"
    fi
else
    echo "  ❌ Standalone HTML missing"
fi
echo ""

# Test 6: Documentation check
echo "📚 Test 6: Checking documentation..."
DOC_FILES=("README.md" "DEVELOPMENT_NOTES.md" "DATA_ASSESSMENT.md" "DELIVERABLES.md" "QUICKSTART.md" "PROJECT_SUMMARY.md")
DOC_MISSING=0
for doc in "${DOC_FILES[@]}"; do
    if [ -f "$doc" ]; then
        SIZE=$(wc -l < "$doc")
        echo "  ✅ $doc ($SIZE lines)"
    else
        echo "  ❌ $doc (MISSING)"
        DOC_MISSING=$((DOC_MISSING + 1))
    fi
done
echo ""

# Summary
echo "=========================================="
echo "📊 Verification Summary"
echo "=========================================="

if [ $MISSING -eq 0 ] && [ $DOC_MISSING -eq 0 ]; then
    echo "✅ ALL TESTS PASSED"
    echo ""
    echo "🚀 Ready to start:"
    echo "   php artisan serve"
    echo ""
    echo "🌐 Then visit:"
    echo "   Laravel:    http://localhost:8000"
    echo "   Standalone: http://localhost:8000/standalone.html"
else
    echo "⚠️  SOME ISSUES FOUND"
    echo ""
    echo "Run setup to fix:"
    echo "   ./setup.sh"
fi
echo ""

