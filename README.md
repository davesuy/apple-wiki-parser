# 🍎 Apple Wiki Parser

A Laravel-based application that parses Apple device data from [TheAppleWiki Models page](https://theapplewiki.com/wiki/Models), stores it in a MySQL database, and provides both a standalone HTML interface and a Laravel-powered search interface.

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Database Schema](#database-schema)
- [Project Structure](#project-structure)
- [Documentation](#documentation)
- [Testing](#testing)
- [License](#license)

## 🎯 Overview

This project was created as a full-stack development exercise to demonstrate:

- **Backend Skills**: PHP parsing, database design, Laravel development
- **Problem Solving**: Working with messy external data sources
- **Full-Stack Development**: Both standalone and framework-integrated solutions
- **Data Engineering**: Schema design, normalization, data quality assessment

## ✨ Features

### Data Processing
- ✅ PHP-based HTML parser (no Python dependencies)
- ✅ Extracts Apple device data from local HTML file
- ✅ Generates MySQL INSERT statements
- ✅ Handles inconsistent and missing data gracefully
- ✅ Duplicate prevention with composite unique constraints

### Database
- ✅ Well-structured MySQL schema
- ✅ Laravel migration for easy deployment
- ✅ Database seeder for automated imports
- ✅ Optimized indexes for search performance
- ✅ Suggested schema improvements documented

### User Interface
- ✅ **Standalone HTML page** with DataTables (no backend required)
- ✅ **Laravel-powered interface** with server-side pagination
- ✅ Real-time search functionality
- ✅ Responsive design with Bootstrap 5
- ✅ Sortable columns and filtering

## 📦 Requirements

- **PHP**: 8.2 or higher
- **Composer**: 2.x
- **MySQL**: 5.7+ or MariaDB 10.3+
- **Node.js**: 18+ (for frontend assets)
- **NPM**: 9+

## 🚀 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/davesuy/apple-wiki-parser.git
cd apple-wiki-parser
```

### Step 2: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Step 3: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apple_wiki_parser
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4: Create Database

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE apple_wiki_parser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 5: Run Migrations

```bash
php artisan migrate
```

### Step 6: Download Source Data

1. Visit [https://theapplewiki.com/wiki/Models](https://theapplewiki.com/wiki/Models)
2. Save the page as HTML (File → Save As → Webpage, HTML Only)
3. Save it to: `storage/app/apple_wiki_models.html`

### Step 7: Parse and Import Data

```bash
# Parse the HTML file
php scripts/parse_apple_wiki.php

# Seed the database
php artisan db:seed --class=DevicesSeeder
```

### Step 8: Build Assets

```bash
npm run build
```

### Step 9: Start the Application

```bash
php artisan serve
```

Visit: [http://localhost:8000](http://localhost:8000)

## 📖 Usage

### Using the Laravel Interface

1. Start the server: `php artisan serve`
2. Open: [http://localhost:8000](http://localhost:8000)
3. Use the search box to filter devices by:
   - Model number
   - Identifier
   - Generation
   - Internal name
   - A-Number

### Using the Standalone HTML Page

1. Copy files to any web directory:
   ```bash
   cp public/standalone.html /path/to/webroot/
   cp storage/app/parsed_devices.json /path/to/webroot/
   ```

2. Open `standalone.html` in a web browser

**Note**: The standalone page loads data from `parsed_devices.json` via AJAX, so it must be served via HTTP (not file://).

### Re-parsing Data

To update the database with fresh data:

```bash
# Parse again
php scripts/parse_apple_wiki.php

# Re-seed (will update existing records)
php artisan db:seed --class=DevicesSeeder
```

### Exporting Database

```bash
# Create mysqldump
mysqldump -u root -p apple_wiki_parser devices__ios > storage/app/devices_dump.sql

# With structure
mysqldump -u root -p apple_wiki_parser > storage/app/full_dump.sql
```

## 🗄️ Database Schema

### Table: `devices__ios`

```sql
CREATE TABLE `devices__ios` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `generation` VARCHAR(64) NOT NULL DEFAULT '',
  `a_number` VARCHAR(244) NOT NULL DEFAULT '',
  `bootrom` VARCHAR(64) NOT NULL DEFAULT '',
  `fcc_id` VARCHAR(64) NOT NULL DEFAULT '',
  `internal_name` VARCHAR(64) NOT NULL DEFAULT '',
  `identifier` VARCHAR(32) NOT NULL DEFAULT '',
  `finish` VARCHAR(32) NOT NULL DEFAULT '',
  `capacity` VARCHAR(8) NOT NULL DEFAULT '',
  `model` VARCHAR(16) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `model` (`model`),
  KEY `identifier` (`identifier`),
  UNIQUE KEY `unique_device_variant` (`model`,`identifier`,`finish`,`capacity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Key Features

- **Composite Unique Index**: Prevents duplicate device variants based on (model, identifier, finish, capacity)
- **Indexed Columns**: `model` and `identifier` for fast searches
- **Default Values**: Empty strings instead of NULL for consistency

### Suggested Improvements

See [DEVELOPMENT_NOTES.md](DEVELOPMENT_NOTES.md) for detailed schema improvement recommendations including:
- Normalization strategies
- Additional indexes
- Data type optimizations
- Timestamp tracking

## 📁 Project Structure

```
apple-wiki-parser/
├── app/
│   ├── Http/Controllers/
│   │   └── DeviceController.php      # Main controller for device views
│   └── Models/
│       └── Device.php                 # Eloquent model for devices__ios table
├── database/
│   ├── migrations/
│   │   └── 2025_01_01_000000_create_devices_ios_table.php
│   └── seeders/
│       └── DevicesSeeder.php          # Seeds database from parsed JSON
├── public/
│   └── standalone.html                # Standalone HTML page with DataTables
├── resources/
│   └── views/
│       └── devices/
│           └── index.blade.php        # Laravel view for device listing
├── routes/
│   └── web.php                        # Route definitions
├── scripts/
│   └── parse_apple_wiki.php           # HTML parser script
├── storage/app/
│   ├── apple_wiki_models.html         # Source HTML file (you provide)
│   ├── parsed_devices.json            # Parsed output (JSON)
│   ├── devices_insert.sql             # Generated INSERT statements
│   └── devices_dump.sql               # mysqldump output
├── DEVELOPMENT_NOTES.md               # Detailed development documentation
├── DATA_ASSESSMENT.md                 # Data quality analysis
└── README.md                          # This file
```

## 📚 Documentation

### Included Documentation

1. **[DEVELOPMENT_NOTES.md](DEVELOPMENT_NOTES.md)**
   - Assumptions and approach
   - Problems encountered and solutions
   - Schema improvements
   - Data standardization recommendations
   - Code quality considerations

2. **[DATA_ASSESSMENT.md](DATA_ASSESSMENT.md)**
   - Dataset quality analysis
   - Issues identified (duplicates, inconsistencies, missing data)
   - Long-term maintenance risks
   - Process improvement recommendations
   - Alternative data sources
   - Conclusions and recommendations

### Parser Documentation

The `AppleWikiParser` class (`scripts/parse_apple_wiki.php`) provides:

- **HTML Parsing**: Uses DOMDocument/DOMXPath to extract table data
- **Flexible Mapping**: Tries multiple column name variations
- **Data Cleaning**: Removes wiki artifacts, normalizes whitespace
- **Generation Extraction**: Finds preceding headings to determine device generation
- **Output Formats**: JSON and SQL INSERT statements

### API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/` | GET | Main device listing page |
| `/api/devices` | GET | DataTables API endpoint |

**API Response Format** (DataTables):
```json
{
  "draw": 1,
  "recordsTotal": 500,
  "recordsFiltered": 50,
  "data": [
    {
      "id": 1,
      "generation": "iPhone 14",
      "model": "MQ123LL/A",
      "identifier": "iPhone14,2",
      "internal_name": "D27AP",
      "a_number": "A2884",
      "capacity": "128GB",
      "finish": "Space Black",
      "bootrom": "iBoot-8419.80.7",
      "fcc_id": "BCG-E3646A"
    }
  ]
}
```

## 🧪 Testing

### Manual Testing

```bash
# Test parser
php scripts/parse_apple_wiki.php

# Check output files exist
ls -lh storage/app/parsed_devices.json
ls -lh storage/app/devices_insert.sql

# Test seeder
php artisan db:seed --class=DevicesSeeder

# Verify data imported
php artisan tinker
>>> \App\Models\Device::count()
>>> \App\Models\Device::where('generation', 'like', '%iPhone 14%')->get()
```

### Automated Testing (Future Enhancement)

Suggested test coverage:

```bash
# Create test files
php artisan make:test DeviceParserTest --unit
php artisan make:test DeviceImportTest
php artisan make:test DeviceSearchTest

# Run tests
php artisan test
```

## 🔍 Key Decisions & Trade-offs

### Parser Implementation

**Decision**: Use PHP's native DOMDocument instead of a third-party library

**Reasoning**:
- ✅ No additional dependencies
- ✅ Sufficient for well-formed HTML
- ✅ Built-in XPath support
- ✅ Consistent with Laravel ecosystem

**Trade-off**: Less robust than libraries like Goutte for handling malformed HTML

### Database Design

**Decision**: Start with denormalized single-table schema

**Reasoning**:
- ✅ Matches provided schema requirements
- ✅ Simple to implement and query
- ✅ Good performance for read-heavy operations
- ✅ Easy to normalize later if needed

**Trade-off**: Some data redundancy, harder to maintain referential integrity

### Duplicate Prevention

**Decision**: Composite unique index on (model, identifier, finish, capacity)

**Reasoning**:
- ✅ Prevents exact duplicates at database level
- ✅ Allows updateOrCreate in seeder
- ✅ Fast lookups on natural key

**Trade-off**: Requires all four fields to be consistent; variants with missing data may slip through

## 🛠️ Troubleshooting

### Issue: "HTML file not found"

**Solution**: Ensure you've saved the Apple Wiki page to `storage/app/apple_wiki_models.html`

### Issue: "SQLSTATE[42S02]: Base table or view not found"

**Solution**: Run migrations: `php artisan migrate`

### Issue: "No devices found in JSON file"

**Solution**: Run parser first: `php scripts/parse_apple_wiki.php`

### Issue: Standalone HTML shows "Error loading data"

**Solution**: 
1. Ensure `parsed_devices.json` is in same directory as `standalone.html`
2. Serve via HTTP (not file://)
3. Check browser console for CORS errors

### Issue: Search not working

**Solution**: Clear Laravel cache: `php artisan cache:clear && php artisan config:clear`

## 🔒 Security Considerations

- ✅ Laravel CSRF protection enabled
- ✅ SQL injection prevented (Eloquent ORM)
- ✅ XSS prevention (Blade auto-escaping)
- ⚠️ **Production**: Enable rate limiting on API endpoints
- ⚠️ **Production**: Validate all user inputs
- ⚠️ **Production**: Use HTTPS

## 🚀 Deployment

### Production Checklist

```bash
# Optimize Composer autoloader
composer install --no-dev --optimize-autoloader

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build production assets
npm run build

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Set APP_ENV to production in .env
APP_ENV=production
APP_DEBUG=false
```

### Environment Variables

```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password
```

## 📊 Performance

### Current Performance

- **Dataset Size**: ~500-800 devices (estimated)
- **Parse Time**: ~2-5 seconds
- **Import Time**: ~3-10 seconds
- **Search Response**: <100ms (server-side)
- **Page Load**: <1s (with DataTables CDN)

### Optimization Recommendations

1. **Database**: Add covering indexes for common queries
2. **Caching**: Implement Redis for frequently accessed data
3. **CDN**: Host static assets on CDN
4. **Compression**: Enable gzip/brotli compression
5. **Database Connection**: Use persistent connections

## 🤝 Contributing

This is a demonstration project, but suggestions are welcome!

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a Pull Request

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Acknowledgments

- **Data Source**: [TheAppleWiki](https://theapplewiki.com/) community
- **Framework**: [Laravel](https://laravel.com/)
- **Frontend Library**: [DataTables](https://datatables.net/)
- **UI Framework**: [Bootstrap 5](https://getbootstrap.com/)

## 📧 Contact

For questions or issues, please open a GitHub issue.

---

**Built with ❤️ as a full-stack development demonstration**
