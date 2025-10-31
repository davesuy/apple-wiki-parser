# 🚀 QUICK START GUIDE

## Instant Setup (Recommended)

```bash
# 1. Clone and enter directory
git clone <your-repo-url>
cd apple-wiki-parser

# 2. Run automated setup
./setup.sh

# 3. Start the server
php artisan serve
```

**Done!** Visit http://localhost:8000

---

## What You Get

### 🌐 Web Interfaces
- **Laravel App**: http://localhost:8000
  - Server-side DataTables
  - Real-time search
  - Paginated results
  
- **Standalone HTML**: http://localhost:8000/standalone.html
  - No backend required
  - Client-side DataTables
  - Works anywhere

### 📊 Data
- **14 sample devices** (iPhone, iPad, Apple Watch)
- Parsed from TheAppleWiki format
- Stored in SQLite database

### 📁 Files Generated
- `storage/app/parsed_devices.json` - JSON data
- `storage/app/devices_insert.sql` - SQL inserts
- `storage/app/devices_dump.sql` - Full database dump
- `database/mysql_schema.sql` - MySQL schema

---

## Using Real Data

### Step 1: Download Apple Wiki Page
1. Visit https://theapplewiki.com/wiki/Models
2. Save page as HTML (File → Save As → Webpage, HTML Only)
3. Save to: `storage/app/apple_wiki_models.html`

### Step 2: Parse & Import
```bash
# Parse the HTML
php scripts/parse_apple_wiki.php

# Import to database
php artisan db:seed --class=DevicesSeeder

# Copy for standalone page
cp storage/app/parsed_devices.json public/
```

### Step 3: Refresh Browser
The app will now show real Apple device data!

---

## Key Commands

```bash
# Parse HTML file
php scripts/parse_apple_wiki.php

# Run migrations
php artisan migrate

# Import data
php artisan db:seed --class=DevicesSeeder

# Start server
php artisan serve

# Run tests (future)
php artisan test

# Clear cache
php artisan cache:clear

# Generate database dump
sqlite3 database/database.sqlite ".dump devices__ios" > storage/app/devices_dump.sql
```

---

## Database Configuration

### Using SQLite (Default)
Already configured! Database at `database/database.sqlite`

### Using MySQL
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apple_wiki_parser
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Then:
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE apple_wiki_parser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate

# Import data
php artisan db:seed --class=DevicesSeeder
```

---

## Project Structure

```
📁 Key Files:
├── README.md                    → Full documentation
├── DEVELOPMENT_NOTES.md         → Technical details
├── DATA_ASSESSMENT.md           → Data quality analysis
├── DELIVERABLES.md              → Complete checklist
├── setup.sh                     → Automated setup
│
📁 Code:
├── scripts/parse_apple_wiki.php → HTML parser
├── app/Models/Device.php        → Eloquent model
├── app/Http/Controllers/        → Controllers
├── database/migrations/         → Schema
├── database/seeders/            → Data import
├── resources/views/devices/     → Laravel views
├── public/standalone.html       → Standalone page
│
📁 Data:
├── storage/app/*.html           → Source HTML
├── storage/app/*.json           → Parsed JSON
├── storage/app/*.sql            → SQL exports
└── public/parsed_devices.json   → For standalone
```

---

## Troubleshooting

### "HTML file not found"
```bash
# Use sample data
cp storage/app/sample_apple_wiki_models.html storage/app/apple_wiki_models.html
php scripts/parse_apple_wiki.php
```

### "Database connection error"
```bash
# Check .env file
cat .env | grep DB_

# Using SQLite? Ensure it's set
echo "DB_CONNECTION=sqlite" >> .env
```

### "No devices found"
```bash
# Parse and import
php scripts/parse_apple_wiki.php
php artisan db:seed --class=DevicesSeeder
```

### Standalone HTML not working
```bash
# Copy JSON to public directory
cp storage/app/parsed_devices.json public/

# Serve via HTTP (not file://)
php artisan serve
# Then visit: http://localhost:8000/standalone.html
```

---

## Features

### ✅ Parser
- PHP-based (no Python)
- Handles inconsistent data
- Multiple output formats
- Flexible column mapping

### ✅ Database
- Clean schema design
- Duplicate prevention
- Optimized indexes
- Easy to query

### ✅ Laravel App
- Server-side pagination
- Search functionality
- RESTful API
- Modern UI

### ✅ Standalone HTML
- No backend needed
- Portable
- Fast client-side search
- Responsive design

---

## Documentation

| File | Purpose |
|------|---------|
| README.md | Complete setup & usage guide |
| DEVELOPMENT_NOTES.md | Technical approach & decisions |
| DATA_ASSESSMENT.md | Data quality analysis |
| DELIVERABLES.md | Full checklist of deliverables |
| QUICKSTART.md | This file - get started fast |

---

## Search Examples

### In Laravel Interface
- Search: `iPhone 14` → Shows all iPhone 14 models
- Search: `MQ123` → Finds model MQ123LL/A
- Search: `Space Black` → All Space Black devices

### In Database
```sql
-- Find by model
SELECT * FROM devices__ios WHERE model = 'MQ123LL/A';

-- Find by generation
SELECT * FROM devices__ios WHERE generation LIKE '%iPhone 14%';

-- Search across fields
SELECT * FROM devices__ios WHERE 
  model LIKE '%MQ%' OR 
  identifier LIKE '%iPhone15%';

-- Count by generation
SELECT generation, COUNT(*) 
FROM devices__ios 
GROUP BY generation;
```

---

## What's Included

### ✅ All Required Deliverables
1. ✅ Development notes
2. ✅ Parsing scripts (PHP)
3. ✅ Database export (mysqldump)
4. ✅ Standalone HTML page
5. ✅ Laravel implementation
6. ✅ Data assessment

### ✅ Bonus Features
- Automated setup script
- Sample data included
- MySQL schema file
- Comprehensive documentation
- Quick start guide

---

## Next Steps

1. **Try the demo** with sample data
2. **Download real data** from Apple Wiki
3. **Parse and import** real dataset
4. **Explore the code** to understand approach
5. **Read documentation** for deeper insights

---

## Support

- 📖 Read README.md for detailed docs
- 🔧 Check DEVELOPMENT_NOTES.md for technical details
- 📊 Review DATA_ASSESSMENT.md for data insights
- ✅ See DELIVERABLES.md for full checklist

---

**Built as a full-stack development demonstration** ⚡

Time-boxed to 3-4 hours as specified ⏱️

Focus on problem-solving & code quality 🎯

