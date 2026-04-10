# Laravel Project - Agent Guidelines

## Project Info
- **Name:** Sistema de Facturación
- **Type:** Laravel application with Docker
- **PHP Version:** 8.2
- **Database:** MySQL 5.7
- **Port:** 8080 (web), 3308 (MySQL)

## Essential Commands

**Setup:**
```bash
# From root directory /home/christian/Mi-Curso-PHP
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
docker-compose ps
curl http://localhost:8080
docker-compose exec app php artisan migrate:status
```

## Project Structure

- **Entry point:** `public/index.php`
- **Application code:** `app/` directory
- **Routes:** `routes/web.php` and `routes/api.php`
- **Views:** `resources/views/`
- **Configuration:** `config/` directory
- **Database:** `database/` (migrations, factories, seeders)
- **Docker files:** Located in parent directory (`/home/christian/Mi-Curso-PHP/`)

## Key Conventions

- **PHP version:** Requires PHP 8.2+
- **Database:** MySQL (NOT SQLite)
- **Environment:** Uses `.env.docker` for Docker
- **Artisan CLI:** Use `docker-compose exec app php artisan <command>`
- **Frontend:** Uses Vite with Tailwind CSS
- **Testing:** Uses PHPUnit

## Configuration Files

- Parent directory contains: `docker-compose.yml`, `Dockerfile`, `nginx/conf.d/app.conf`
- Environment: `sistema_facturacion/.env.docker`

## Common Tasks

### Docker:
```bash
docker-compose up -d
docker-compose down
docker-compose build --no-cache app
docker-compose logs -f
docker-compose logs -f app
docker-compose ps
```

### Migrations:
```bash
docker-compose exec app php artisan migrate
docker-compose exec app php artisan migrate:rollback
docker-compose exec app php artisan migrate:fresh
docker-compose exec app php artisan migrate:status
```

### Artisan:
```bash
docker-compose exec app php artisan list
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan optimize
```

### Container Access:
```bash
docker-compose exec app bash
docker-compose exec --user root app bash
docker-compose exec mysql bash
```

## Initial Setup (New PC / Fork / Clone)

### Step 1: Verify structure
```bash
ls -la /home/christian/Mi-Curso-PHP/docker-compose.yml
ls -la /home/christian/Mi-Curso-PHP/Dockerfile
ls -la /home/christian/Mi-Curso-PHP/sistema_facturacion/.env.docker
```

### Step 2: Build and start
```bash
cd /home/christian/Mi-Curso-PHP
docker-compose build --no-cache app
docker-compose up -d
```

### Step 3: Wait for MySQL
```bash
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

### Step 7: Verify
```bash
curl http://localhost:8080  # Should return 200
```

## Troubleshooting

### Permission denied
```bash
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

### MySQL connection refused
```bash
sleep 15
docker-compose ps
docker-compose logs mysql
```

### tempnam error
```bash
docker-compose exec app ls -la /tmp/laravel
# If not exists:
docker-compose exec --user root app mkdir -p /tmp/laravel && chmod 1777 /tmp/laravel && chown www-data:www-data /tmp/laravel
```

### App errors/blank
```bash
docker-compose logs app
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
```

## MySQL Configuration
- Host: mysql (container) / localhost:3308 (host)
- Database: laravel
- User: laraveluser
- Password: laravelpassword