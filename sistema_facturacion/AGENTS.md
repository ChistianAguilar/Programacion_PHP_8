# Laravel Project - Agent Guidelines

## Essential Commands

**Setup:**
```bash
composer run setup  # Full setup: deps, .env, key, migrate, npm build
```

**Development:**
```bash
composer run dev    # Start dev servers (Laravel, Queue, Logs, Vite)
```

**Testing:**
```bash
composer run test   # Clear config and run PHPUnit tests
```

## Project Structure

- **Entry point:** `public/index.php` (Laravel front controller)
- **Application code:** `app/` directory
- **Routes:** `routes/web.php` and `routes/api.php`
- **Views:** `resources/views/`
- **Configuration:** `config/` directory
- **Database:** `database/` (migrations, factories, seeders)
- **Tests:** `tests/` directory

## Key Conventions

- **PHP version:** Requires PHP 8.2+
- **Environment:** Uses `.env` file (copy from `.env.example`)
- **Database:** SQLite default at `database/database.sqlite`
- **Artisan CLI:** Use `php artisan` for Laravel commands
- **Frontend:** Uses Vite with Tailwind CSS (see `vite.config.js`, `tailwind.config.js`)
- **Testing:** Uses PHPUnit (configured in `phpunit.xml`)

## Common Tasks

**Migrations:**
```bash
php artisan migrate        # Run migrations
php artisan migrate:rollback # Rollback last batch
php artisan migrate:fresh  # Drop all tables and re-run migrations
```

**Queue Workers:**
```bash
php artisan queue:listen --tries=1 --timeout=0  # Process queue jobs
```

**Cache:**
```bash
php artisan cache:clear    # Clear application cache
php artisan config:cache   # Cache configuration
php artisan route:cache    # Cache routes
```