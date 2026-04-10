# Laravel Project - Agent Guidelines

## Project Info
- **Name:** Sistema de Facturación
- **Type:** Laravel application with Docker
- **PHP Version:** 8.2
- **Database:** MySQL 5.7 (not SQLite)
- **Port:** 8080 (web), 3308 (MySQL)

## Essential Commands

**Setup:**
```bash
# Full setup for new PC / fork / clone
docker-compose build --no-cache app
docker-compose up -d
sleep 15
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
docker-compose exec app php artisan migrate
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear
```

**Development:**
```bash
docker-compose up -d                    # Start services
docker-compose logs -f                 # View logs
docker-compose down                     # Stop services
```

**Testing:**
```bash
# Verify app works
docker-compose ps
curl http://localhost:8080

# Verify database
docker-compose exec app php artisan migrate:status
```

## Project Structure

- **Entry point:** `public/index.php` (Laravel front controller)
- **Application code:** `sistema_facturacion/app/` directory
- **Routes:** `sistema_facturacion/routes/web.php` and `routes/api.php`
- **Views:** `sistema_facturacion/resources/views/`
- **Configuration:** `sistema_facturacion/config/` directory
- **Database:** `sistema_facturacion/database/` (migrations, factories, seeders)
- **Tests:** `sistema_facturacion/tests/` directory
- **Docker:** Root directory contains Dockerfile, docker-compose.yml, nginx/conf.d/

## Key Conventions

- **PHP version:** Requires PHP 8.2+
- **Database:** MySQL (NOT SQLite)
- **Environment file:** `sistema_facturacion/.env.docker` (used by docker-compose)
- **Artisan CLI:** Use `docker-compose exec app php artisan <command>`
- **Frontend:** Uses Vite with Tailwind CSS
- **Testing:** Uses PHPUnit (configured in phpunit.xml)

## Configuration Files

- `docker-compose.yml` - Defines app, nginx, mysql services
- `Dockerfile` - PHP-FPM 8.2 image configuration
- `nginx/conf.d/app.conf` - Nginx configuration
- `sistema_facturacion/.env.docker` - Environment variables (MySQL config)

## Common Tasks

### Docker Management:
```bash
docker-compose up -d                    # Start all services
docker-compose down                     # Stop all services
docker-compose build --no-cache app    # Rebuild PHP image
docker-compose restart app              # Restart PHP container
docker-compose logs -f                 # View all logs
docker-compose logs -f app              # View PHP logs
docker-compose logs -f nginx           # View Nginx logs
docker-compose logs -f mysql           # View MySQL logs
docker-compose ps                       # View container status
```

### Migrations:
```bash
docker-compose exec app php artisan migrate        # Run migrations
docker-compose exec app php artisan migrate:rollback # Rollback last batch
docker-compose exec app php artisan migrate:fresh  # Drop all and re-run
docker-compose exec app php artisan migrate:status  # Show migration status
```

### Artisan Commands:
```bash
docker-compose exec app php artisan list
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan optimize
```

### Container Access:
```bash
docker-compose exec app bash              # Enter PHP container
docker-compose exec mysql bash            # Enter MySQL container
docker-compose exec --user root app bash  # Enter as root
```

### Database:
```bash
# Access MySQL
docker-compose exec mysql bash -c "mysql -u laraveluser -plaravelpassword laravel"

# Run SQL query
docker-compose exec mysql bash -c "mysql -u laraveluser -plaravelpassword laravel -e 'SHOW TABLES;'"
```

## Initial Setup (For openCode on New PC)

When working on this project for the first time (after clone/fork), follow these steps IN ORDER:

### Step 1: Verify project structure
```bash
# Verify these files exist:
ls -la docker-compose.yml          # Must exist
ls -la Dockerfile                  # Must exist
ls -la nginx/conf.d/app.conf       # Must exist
ls -la sistema_facturacion/.env.docker  # Must exist
```

### Step 2: Build and start containers
```bash
docker-compose build --no-cache app
docker-compose up -d
```

### Step 3: Wait for MySQL to be ready
```bash
# MySQL takes 10-15 seconds to be fully available
sleep 15
docker-compose ps  # Verify mysql shows "Up"
```

### Step 4: Fix permissions (CRITICAL)
```bash
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

### Step 5: Run migrations
```bash
docker-compose exec app php artisan migrate
```

### Step 6: Clear caches
```bash
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear
```

### Step 7: Verify everything works
```bash
docker-compose ps                              # All services should be "Up"
curl -s -o /dev/null -w "%{http_code}" http://localhost:8080  # Should return 200
```

## Troubleshooting

### Error: "Permission denied" on storage/logs/laravel.log
```bash
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

### Error: "Connection refused" on MySQL
```bash
# MySQL might not be ready yet
sleep 10
docker-compose ps
docker-compose logs mysql
```

### Error: "tempnam(): file created in the system's temporary directory"
```bash
# Verify /tmp/laravel exists with proper permissions
docker-compose exec app ls -la /tmp/laravel

# If not, create it
docker-compose exec --user root app mkdir -p /tmp/laravel && chmod 1777 /tmp/laravel && chown www-data:www-data /tmp/laravel
```

### App returns blank or errors
```bash
docker-compose logs app
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
```

## MySQL Configuration (Pre-configured)
- Host: mysql (from container) / localhost:3308 (from host)
- Database: laravel
- User: laraveluser
- Password: laravelpassword
- Root Password: rootpassword

## Notes
- This project uses Docker with MySQL (NOT SQLite)
- The PHP container runs as www-data user
- Storage and bootstrap/cache directories must be owned by www-data
- MySQL container may take 10-15 seconds to be ready after start
- Session driver is database (SESSION_DRIVER=database)
- Cache driver is database (CACHE_STORE=database)