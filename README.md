
### 1. Clone Repository
```bash
# Clone the repository
git clone <repository-url>
cd news-aggregator
```

### 2. Setup
```bash
# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Add your NewsAPI key to .env
NEWSAPI_KEY=your_api_key_here
```

### 3. Database
```bash
php artisan migrate:fresh --seed 
```

### 4. Start Application
```bash
npm run build
php artisan serve
```

Visit: **http://localhost:8000**

## 📥 Fetch Articles

```bash
# Basic fetching
php artisan news:fetch --q=technology --limit=10
php artisan news:fetch --q=business --limit=10
php artisan news:fetch --q=sports --limit=10

# Large collections
php artisan news:fetch --q=world --limit=100
php artisan news:fetch --q=politics --limit=50

# By source
php artisan news:fetch --source=bbc-news --limit=20
php artisan news:fetch --source=cnn --limit=20

# With date range
php artisan news:fetch --from=2024-01-01 --to=2024-01-31 --limit=50
```

## 🎯 Features

- **📰 Article Management**: Fetch, categorize, and display news articles
- **🔍 Search & Filter**: Find articles by keywords, category, source, or date
- **👤 User Accounts**: Register, login, and bookmark articles
- **📱 Responsive Design**: Works on desktop, tablet, and mobile
- **🌙 Dark Mode**: Toggle between light and dark themes
- **📊 Export**: Download articles as CSV files
- **🔔 Notifications**: Email alerts for new articles

## 🛠️ Management Commands

```bash
# Server management
php artisan serve
php artisan queue:work

# Database
php artisan migrate:status
php artisan migrate:fresh --seed

# Cache
php artisan cache:clear
php artisan config:clear

# Assets
npm run build
npm run dev
```

## 🔔 Email Notifications

```bash
# Start queue worker (required for notifications)
php artisan queue:work --daemon

# Subscribe to categories
php artisan subscriptions:manage subscribe --category=technology
php artisan subscriptions:manage subscribe --category=business
php artisan subscriptions:manage subscribe --category=sports

# List subscriptions
php artisan subscriptions:manage list

# Send notifications
php artisan notify:category-subscribers --category=technology
php artisan notify:category-subscribers
```

## 🔧 Troubleshooting

### API Issues
```bash
php test-api.php                    # Test API connection
php configure-api.php              # Reconfigure API key
```

### Database Issues
```bash
php artisan migrate:status         # Check migrations
php artisan tinker --execute="echo App\Models\Article::count();"  # Check articles
```

### Server Issues
```bash
php artisan cache:clear            # Clear cache
php artisan key:generate           # Regenerate key
npm run build                      # Rebuild assets
```

## 📋 Complete Setup (What We Did)

```bash
# 1. Setup
composer install
npm install
cp .env.example .env
php artisan key:generate

# 2. Configure API
php configure-api.php
php test-api.php

# 3. Database
php artisan migrate
php artisan db:seed

# 4. Fetch articles
php artisan news:fetch --q=technology --limit=5
php artisan news:fetch --q=business --limit=5
php artisan news:fetch --q=sports --limit=5
php artisan news:fetch --q=news --limit=20
php artisan news:fetch --q=world --limit=100

# 5. Start
npm run build
php artisan serve

# 6. Setup Email Notifications
php artisan queue:work --daemon &
php artisan subscriptions:manage subscribe --category=technology
php artisan subscriptions:manage subscribe --category=business
```


## 🎨 Web Interface

- **Homepage**: Browse articles with search and filters
- **Article Details**: Full article view with related articles
- **User Dashboard**: Manage bookmarks and preferences
- **Export**: Download articles as CSV

## 📚 API Reference

### Fetch Command Options
- `--q=query` - Search query
- `--limit=N` - Number of articles (max 100)
- `--source=name` - Specific news source
- `--from=date` - Start date (YYYY-MM-DD)
- `--to=date` - End date (YYYY-MM-DD)
- `--country=code` - Country code (us, gb, etc.)
- `--language=code` - Language code (en, es, etc.)

## 🔑 Environment Variables

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=news_aggregator
DB_USERNAME=root
DB_PASSWORD=

# NewsAPI
NEWSAPI_KEY=your_api_key_here
NEWSAPI_BASE_URL=https://newsapi.org/v2

# Mail (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

## 📦 Requirements

- PHP 8.0+
- Composer
- MySQL/MariaDB
- Node.js & NPM
- NewsAPI account (free)

## 🎉 That's It!

Your News Aggregator is ready to use. Visit **http://localhost:8000** to start browsing news!
