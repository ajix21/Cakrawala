# Docker Production Setup — SIGMAP Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Set up a production-ready Docker environment with PHP-FPM + Nginx for SIGMAP, connecting to an external MariaDB, with auto-migrate and first-deploy seeding.

**Architecture:** Multi-stage Dockerfile with 4 named targets — `composer-builder` (PHP deps), `node-builder` (Vite assets), `app` (PHP-FPM runtime), `nginx` (static file server). `docker-compose.yml` orchestrates `app` and `nginx` services. SSL is handled by Cloudflare Tunnel outside Docker.

**Tech Stack:** PHP 8.2-FPM Alpine, Nginx Alpine, Node 20 Alpine, Composer 2, MariaDB external, Docker Compose v2

---

## Files

| Path | Action | Purpose |
|---|---|---|
| `.dockerignore` | Create | Exclude vendor/, node_modules/, .env, built assets from build context |
| `.env.docker` | Create | Production env template — copy to `.env` and fill values before deploy |
| `docker/nginx/default.conf` | Create | Nginx config for Laravel: static files + FastCGI to `app:9000` |
| `docker/php/entrypoint.sh` | Create | Startup script: migrate, seed if fresh, optimize, start PHP-FPM |
| `Dockerfile` | Create | 4-stage multi-stage build |
| `docker-compose.yml` | Create | Orchestrate `app` and `nginx` services |

---

### Task 1: Create `.dockerignore`

**Files:**
- Create: `.dockerignore`

- [ ] **Step 1: Create `.dockerignore`**

```
vendor/
node_modules/
public/build/
.env
.env.local
.env.*.local
storage/logs/
storage/framework/cache/data/
storage/framework/sessions/
storage/framework/views/
storage/app/public/
*.log
.git/
.gitignore
docs/
tests/
README.md
```

- [ ] **Step 2: Commit**

```bash
git add .dockerignore
git commit -m "chore: add .dockerignore for Docker build"
```

---

### Task 2: Create `.env.docker`

**Files:**
- Create: `.env.docker`

- [ ] **Step 1: Create `.env.docker`**

```env
APP_NAME=SIGMAP
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-domain.com

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=sigmap_laravel
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database

FILESYSTEM_DISK=local
BROADCAST_CONNECTION=log

VITE_APP_NAME="${APP_NAME}"
```

Cara generate `APP_KEY` (jalankan di server atau mesin apapun yang punya Docker):
```bash
docker run --rm php:8.2-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
```

- [ ] **Step 2: Commit**

```bash
git add .env.docker
git commit -m "chore: add .env.docker template for production deployment"
```

---

### Task 3: Create `docker/nginx/default.conf`

**Files:**
- Create: `docker/nginx/default.conf`

- [ ] **Step 1: Create directory dan config**

```nginx
server {
    listen 80;
    server_name _;
    root /var/www/html/public;
    index index.php;

    access_log /var/log/nginx/access.log;
    error_log  /var/log/nginx/error.log;

    client_max_body_size 20M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass        app:9000;
        fastcgi_index       index.php;
        fastcgi_param       SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include             fastcgi_params;
        fastcgi_read_timeout 300;
        fastcgi_buffers     16 16k;
        fastcgi_buffer_size 32k;
    }

    location /build/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

- [ ] **Step 2: Commit**

```bash
git add docker/nginx/default.conf
git commit -m "chore: add nginx config for Laravel Docker production"
```

---

### Task 4: Create `docker/php/entrypoint.sh`

**Files:**
- Create: `docker/php/entrypoint.sh`

- [ ] **Step 1: Create entrypoint script**

```sh
#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY tidak di-set di .env"
    echo "Generate: docker run --rm php:8.2-cli php -r \"echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;\""
    exit 1
fi

echo "[entrypoint] Running migrations..."
php artisan migrate --force

SEED_FLAG="/var/www/html/storage/app/.db_seeded"
if [ ! -f "$SEED_FLAG" ]; then
    echo "[entrypoint] Deploy pertama — menjalankan seeders..."
    mkdir -p /var/www/html/storage/app
    php artisan db:seed --force
    touch "$SEED_FLAG"
else
    echo "[entrypoint] Seeders sudah pernah jalan, dilewati."
fi

echo "[entrypoint] Caching config/routes/views..."
php artisan optimize

echo "[entrypoint] Membuat storage symlink..."
mkdir -p /var/www/html/storage/app/public
php artisan storage:link --force 2>/dev/null || true

echo "[entrypoint] Memulai PHP-FPM..."
exec "$@"
```

- [ ] **Step 2: Commit**

```bash
git add docker/php/entrypoint.sh
git commit -m "chore: add PHP-FPM entrypoint with migrate and seed logic"
```

---

### Task 5: Create `Dockerfile`

**Files:**
- Create: `Dockerfile`

- [ ] **Step 1: Create multi-stage Dockerfile**

```dockerfile
# ─── Stage 1: PHP dependencies ────────────────────────────────────────────────
FROM composer:2 AS composer-builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# ─── Stage 2: Frontend assets ─────────────────────────────────────────────────
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
# Vendor dibutuhkan agar Tailwind dapat scan Laravel pagination blade views
COPY --from=composer-builder /app/vendor ./vendor
COPY resources/ ./resources/
COPY public/ ./public/
COPY vite.config.js postcss.config.js tailwind.config.js ./
RUN npm run build

# ─── Stage 3: PHP-FPM production image ────────────────────────────────────────
FROM php:8.2-fpm-alpine AS app

RUN apk add --no-cache \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        freetype-dev \
        libxml2-dev \
        oniguruma-dev \
        curl-dev \
        icu-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        xml \
        bcmath \
        gd \
        curl \
        opcache \
        intl \
        pcntl

RUN { \
        echo "opcache.enable=1"; \
        echo "opcache.memory_consumption=128"; \
        echo "opcache.max_accelerated_files=10000"; \
        echo "opcache.validate_timestamps=0"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html

# Salin source code (vendor/ dan public/build/ sudah di-exclude oleh .dockerignore)
COPY --chown=www-data:www-data . .

# Timpa dengan vendor yang sudah di-install dengan benar
COPY --chown=www-data:www-data --from=composer-builder /app/vendor ./vendor

# Timpa dengan Vite assets yang baru di-build
COPY --chown=www-data:www-data --from=node-builder /app/public/build ./public/build

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ─── Stage 4: Nginx image ──────────────────────────────────────────────────────
FROM nginx:alpine AS nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Salin file public dari source (index.php, favicon, robots.txt, dll)
COPY public/ /var/www/html/public/

# Timpa dengan Vite assets yang baru di-build
COPY --from=node-builder /app/public/build /var/www/html/public/build
```

- [ ] **Step 2: Commit**

```bash
git add Dockerfile
git commit -m "chore: add multi-stage Dockerfile for production"
```

---

### Task 6: Create `docker-compose.yml`

**Files:**
- Create: `docker-compose.yml`

- [ ] **Step 1: Create `docker-compose.yml`**

```yaml
services:
  app:
    build:
      context: .
      target: app
    restart: unless-stopped
    env_file: .env
    volumes:
      # storage/ di-mount agar log, cache, dan file upload persist saat rebuild
      - ./storage:/var/www/html/storage
    networks:
      - sigmap

  nginx:
    build:
      context: .
      target: nginx
    restart: unless-stopped
    ports:
      - "80:80"
    volumes:
      # File yang diupload user tersedia di nginx via path /storage/
      - ./storage/app/public:/var/www/html/public/storage:ro
    networks:
      - sigmap
    depends_on:
      - app

networks:
  sigmap:
    driver: bridge
```

- [ ] **Step 2: Commit**

```bash
git add docker-compose.yml
git commit -m "chore: add docker-compose.yml for production deployment"
```

---

### Task 7: Deploy dan verifikasi (dijalankan di server)

- [ ] **Step 1: Copy env template dan isi nilainya**

```bash
cp .env.docker .env
```

Edit `.env`, isi field berikut:
- `APP_KEY` — generate dengan: `docker run --rm php:8.2-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"`
- `APP_URL` — domain Cloudflare Tunnel (misal `https://sigmap.example.com`)
- `DB_HOST` — IP atau hostname MariaDB server
- `DB_DATABASE` — nama database (default: `sigmap_laravel`)
- `DB_USERNAME` dan `DB_PASSWORD`

- [ ] **Step 2: Pastikan database sudah ada di MariaDB**

```sql
CREATE DATABASE IF NOT EXISTS sigmap_laravel
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

- [ ] **Step 3: Build images**

```bash
docker compose build
```

Expected: kedua image (`app` dan `nginx`) build sukses tanpa error.

- [ ] **Step 4: Jalankan services**

```bash
docker compose up -d
```

- [ ] **Step 5: Cek startup log app**

```bash
docker compose logs app
```

Expected output (urutan):
```
[entrypoint] Running migrations...
[entrypoint] Deploy pertama — menjalankan seeders...
[entrypoint] Caching config/routes/views...
[entrypoint] Membuat storage symlink...
[entrypoint] Memulai PHP-FPM...
```

- [ ] **Step 6: Test HTTP response**

```bash
curl -I http://localhost/login
```

Expected: `HTTP/1.1 200 OK`

- [ ] **Step 7: Verifikasi login default**

Buka browser via domain Cloudflare Tunnel:
- Admin: `admin@sigmap.id` / `sigmap2024`
- Viewer: `viewer@sigmap.id` / `viewer2024`

---

## Catatan Operasional

**Rebuild setelah code update:**
```bash
docker compose build && docker compose up -d
```

**Lihat log:**
```bash
docker compose logs -f app
docker compose logs -f nginx
```

**Jalankan artisan command:**
```bash
docker compose exec app php artisan <command>
```

**Reset database (hapus seed flag agar seed jalan ulang):**
```bash
docker compose exec app rm /var/www/html/storage/app/.db_seeded
docker compose restart app
```
