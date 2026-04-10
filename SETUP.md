# Guía de Configuración - Sistema de Facturación

Esta guía está diseñada para que cualquier persona pueda configurar 
el proyecto desde cero sin conocimiento previo del mismo.

## Objetivo
Tener la aplicación funcionando en http://localhost:8080

---

## Fase 1: Verificación de Requisitos

### 1.1 Instalar Docker
```bash
# Verificar si está instalado
docker --version
# Debe mostrar: Docker version 20.x o superior

docker-compose --version  
# Debe mostrar: Docker Compose version 2.x o superior
```

Si no está instalado, seguir la guía oficial:
- Windows/Mac: https://docs.docker.com/desktop/
- Linux: https://docs.docker.com/engine/install/

### 1.2 Verificar puertos disponibles
```bash
# Verificar que los puertos 8080 y 3308 no estén en uso
lsof -i :8080
lsof -i :3308
```

Si algún puerto está en uso, cambiar en `docker-compose.yml`:
```yaml
# Para cambiar puerto web (ejemplo 8081):
ports:
  - "8081:80"

# Para cambiar puerto MySQL (ejemplo 3309):
ports:
  - "3309:3306"
```

---

## Fase 2: Estructura del Proyecto

### 2.1 Verificar estructura de archivos
Después de clonar, verificar que existan estos archivos/directorios:

```
/home/christian/Mi-Curso-PHP/
├── docker-compose.yml          # ← Debe existir
├── Dockerfile                  # ← Debe existir
├── nginx/
│   └── conf.d/
│       └── app.conf           # ← Debe existir
└── sistema_facturacion/
    ├── .env.docker            # ← Debe existir
    ├── storage/               # ← Debe existir (directorio vacío o con archivos)
    └── bootstrap/
        └── cache/             # ← Debe existir (directorio vacío o con archivos)
```

### 2.2 Si falta algún archivo
Si falta `docker-compose.yml`, `Dockerfile` o `nginx/conf.d/app.conf`,
estos deben ser incluídos en el repositorio (no deben estar en .gitignore).

Si falta `.env.docker`, copiar de `.env.example` y configurar MySQL:
```bash
cd sistema_facturacion
cp .env.example .env.docker
```

Editar `.env.docker` con:
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laraveluser
DB_PASSWORD=laravelpassword
```

---

## Fase 3: Construcción y Ejecución

### 3.1 Construir imagen Docker
```bash
cd /home/christian/Mi-Curso-PHP

# Este comando construye la imagen PHP-FPM
docker-compose build --no-cache app
```
⚠️ **Esto puede tomar 2-5 minutos** dependiendo de la velocidad de internet y CPU.

### 3.2 Iniciar contenedores
```bash
# -d = modo detach (en background)
docker-compose up -d
```

Verificar que estén corriendo:
```bash
docker-compose ps
```

Debería mostrar:
```
NAME            IMAGE          STATUS
laravel_app     laravel-app    Up
laravel_nginx   nginx:alpine   Up
laravel_mysql   mysql:5.7      Up
```

### 3.3 IMPORTANTE: Esperar a que MySQL esté listo
MySQL puede tomar 10-15 segundos en estar completamente disponible.

```bash
# Esperar y verificar
sleep 15
docker-compose ps
```

Si MySQL muestra "Exit" o no está "Up", revisar logs:
```bash
docker-compose logs mysql
```

---

## Fase 4: Configuración de Laravel

### 4.1 Fix de permisos (CRÍTICO)
Este paso es NECESARIO cada vez que se construye la imagen por primera vez:

```bash
# Cambiar propietario de storage y bootstrap/cache a www-data
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

**¿Por qué?**
- El contenedor PHP-FPM corre como usuario `www-data`
- Los archivos fueron copiados como `root` durante el build
- Sin este paso, Laravel no puede escribir en esos directorios

### 4.2 Ejecutar migraciones
```bash
docker-compose exec app php artisan migrate
```

Debería mostrar:
```
INFO  Preparing database.
Creating migration table .... 10ms DONE
INFO  Running migrations.
...
```

Si muestra error de conexión:
```
SQLSTATE[HY000] [2002] Connection refused
```
→ Significa que MySQL aún no está listo. Esperar más tiempo y repetir.

### 4.3 Limpiar caché
```bash
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear
```

---

## Fase 5: Verificación

### 5.1 Probar aplicación web
```bash
curl -s -o /dev/null -w "%{http_code}" http://localhost:8080
```

Debe devolver: `200`

Si devuelve `000`: El contenedor no está respondiendo. Ver logs:
```bash
docker-compose logs app
docker-compose logs nginx
```

### 5.2 Verificar contenido de la página
```bash
curl -s http://localhost:8080 | head -5
```

Debería mostrar HTML de Laravel (DOCTYPE, title, etc.)

### 5.3 Verificar base de datos
```bash
# Entrar a MySQL desde el contenedor
docker-compose exec mysql bash -c "mysql -u laraveluser -plaravelpassword laravel -e 'SHOW TABLES;'"
```

Debería mostrar las tablas de migraciones.

---

## Fase 6: Comandos de Desarrollo Diario

### Iniciar el proyecto (cada día)
```bash
cd /home/christian/Mi-Curso-PHP
docker-compose up -d
```

### Ver logs en tiempo real
```bash
# Todos los servicios
docker-compose logs -f

# Solo PHP
docker-compose logs -f app

# Solo Nginx
docker-compose logs -f nginx
```

### Detener el proyecto
```bash
docker-compose down
```

### Después de hacer cambios en código
```bash
# Rebuild y reiniciar
docker-compose build --no-cache app && docker-compose up -d
```

### Ejecutar una migración nueva
```bash
# Crear migración
docker-compose exec app php artisan make:migration create_orders_table

# Ejecutar
docker-compose exec app php artisan migrate
```

### Rollback de última migración
```bash
docker-compose exec app php artisan migrate:rollback
```

### Reset completo de base de datos
```bash
docker-compose exec app php artisan migrate:fresh
```

---

## Solución de Problemas

### Error: "Permission denied" en storage/logs/laravel.log
```bash
docker-compose exec --user root app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
```

### Error: "Connection refused" en MySQL
```bash
# Verificar que MySQL esté corriendo
docker-compose ps

# Ver logs de MySQL
docker-compose logs mysql

# Si está detenido, revisar configuración en docker-compose.yml
```

### Error: "tempnam(): file created in the system's temporary directory"
```bash
# Este error indica que PHP no puede escribir en /tmp
# Verificar que el directorio /tmp/laravel exista y tenga permisos
docker-compose exec app ls -la /tmp/laravel

# Si no existe, crearlo
docker-compose exec --user root app mkdir -p /tmp/laravel && chmod 1777 /tmp/laravel && chown www-data:www-data /tmp/laravel
```

### La página carga pero está en blanco o muestra errores
```bash
# Ver logs de PHP
docker-compose logs app

# Limpiar caché
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
docker-compose exec app php artisan cache:clear
```

### Cambiar puerto de la aplicación
Editar `docker-compose.yml`:
```yaml
nginx:
  ports:
    - "8090:80"  # Cambiar 8080 a 8090
```

---

## Referencias

- Laravel: https://laravel.com/docs
- Docker Compose: https://docs.docker.com/compose/
- MySQL 5.7: https://dev.mysql.com/doc/refman/5.7/en/