# Sistema de Facturación

## Descripción
Proyecto Laravel con Docker para gestión de facturación.

## Requisitos
- Docker >= 20.x
- Docker Compose >= 2.x
- Puerto 8080 disponible (web)
- Puerto 3308 disponible (MySQL)

## Estructura de Archivos
```
/home/christian/Mi-Curso-PHP/
├── Dockerfile                    # Imagen PHP-FPM 8.2
├── docker-compose.yml            # Servicios: app, nginx, mysql
├── nginx/conf.d/app.conf         # Configuración Nginx
├── sistema_facturacion/          # Código Laravel
│   ├── .env.docker              # Variables de entorno para Docker
│   ├── storage/                 # Archivos Laravel (no incluir en git)
│   └── bootstrap/cache/         # Caché Laravel (no incluir en git)
└── SETUP.md                      # Guía de configuración detallada
```

## Servicios
| Servicio  | Imagen          | Puerto  |
|-----------|-----------------|---------|
| app       | PHP-FPM 8.2     | 9000    |
| nginx     | nginx:alpine   | 8080    |
| mysql     | MySQL 5.7       | 3308    |

## Primeros Pasos

### 1. Verificar requisitos
```bash
docker --version
docker-compose --version
```

### 2. Construir y levantar contenedores
```bash
cd /home/christian/Mi-Curso-PHP
docker-compose build --no-cache app
docker-compose up -d
```

### 3. Esperar a que MySQL esté listo (~10-15 segundos)
```bash
docker-compose ps  # Verificar que mysql muestre "Up"
```

### 4. Ejecutar migraciones y configuración
```bash
# Fix de permisos (importante - el contenedor corre como www-data)
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Ejecutar migraciones
docker-compose exec app php artisan migrate

# Limpiar caché
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear
```

### 5. Verificar funcionamiento
```bash
curl -s -o /dev/null -w "%{http_code}" http://localhost:8080
# Debe devolver: 200
```

## Comandos Útiles

### Desarrollo
```bash
docker-compose up -d                    # Iniciar servicios
docker-compose down                     # Detener servicios
docker-compose logs -f                  # Ver logs
docker-compose logs -f app              # Ver logs de PHP
docker-compose logs -f nginx            # Ver logs de Nginx
docker-compose logs -f mysql            # Ver logs de MySQL

# Reiniciar después de cambios
docker-compose build --no-cache app && docker-compose up -d
```

### Base de datos
```bash
# Ejecutar migraciones
docker-compose exec app php artisan migrate

# Rollback
docker-compose exec app php artisan migrate:rollback

# Reset total
docker-compose exec app php artisan migrate:fresh

# Ver SQL de migración sin ejecutar
docker-compose exec app php artisan migrate --pretend
```

### Artisan
```bash
docker-compose exec app php artisan list
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan optimize
```

### Acceso al contenedor
```bash
docker-compose exec app bash            # Entrar al contenedor PHP
docker-compose exec mysql bash          # Entrar al contenedor MySQL
```

### Verificar estado
```bash
docker-compose ps                       # Ver contenedores activos
docker-compose exec app php -v          # Ver versión de PHP
docker-compose exec app composer -V     # Ver versión de Composer
```

## Configuración de MySQL (ya configurado)
- Host: mysql (desde contenedor) / localhost:3308 (desde host)
- Database: laravel
- User: laraveluser
- Password: laravelpassword
- Root Password: rootpassword

## Notas Importantes

1. **Permisos**: Los directorios `storage/` y `bootstrap/cache/` deben ser propiedad de www-data
2. **MySQL**: El contenedor MySQL puede tomar 10-15 segundos en estar listo después de iniciar
3. **Sesiones**: Configurado para usar sesiones en base de datos (SESSION_DRIVER=database)
4. **Caché**: Configurado para usar caché en base de datos (CACHE_STORE=database)