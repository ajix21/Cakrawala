# Docker Production Setup — SIGMAP

**Date:** 2026-05-17
**Status:** Approved

## Context

SIGMAP (Laravel 12, PHP 8.2, Breeze auth) perlu di-deploy ke VPS yang menggunakan Cloudflare Tunnel untuk akses publik. Database MariaDB dikelola di luar Docker (shared across projects). Assets frontend dibangun dengan Vite (Leaflet.js, Chart.js).

## Architecture

```
Internet (HTTPS)
  ↓
Cloudflare Edge
  ↓ HTTP
cloudflared daemon (host)
  ↓ :80
[nginx container]  — serve public/ static files directly
  ↓ FastCGI :9000
[app container]    — PHP-FPM 8.2, app code baked in
  ↓ TCP
MariaDB (external, shared, configured via .env)
```

## Files

| File | Purpose |
|---|---|
| `Dockerfile` | Multi-stage build |
| `docker-compose.yml` | Orchestrate app + nginx |
| `docker/nginx/default.conf` | Nginx Laravel config |
| `docker/php/entrypoint.sh` | Startup: migrate, seed if fresh, optimize |
| `.env.docker` | Env template for Docker deployment |

## Dockerfile — 3 Stages

**Stage 1 — node:20-alpine**
- `npm ci && npm run build`
- Output: `public/build/`

**Stage 2 — composer:2**
- `composer install --no-dev --optimize-autoloader`
- Output: `vendor/`

**Stage 3 — php:8.2-fpm-alpine** (final image)
- Copy app source, `vendor/` from stage 2, `public/build/` from stage 1
- Install PHP extensions: `pdo_mysql`, `mbstring`, `xml`, `bcmath`, `gd`, `curl`, `opcache`
- Set `www-data` as owner of `storage/` and `bootstrap/cache/`
- Entrypoint: `docker/php/entrypoint.sh`

Target image size: ~150–200MB.

## Entrypoint Script Logic

```
1. php artisan migrate --force
2. if [ $(users table row count) -eq 0 ]; then
       php artisan db:seed --force
   fi
3. php artisan optimize
4. php artisan storage:link
5. exec php-fpm
```

Seed check menggunakan row count tabel `users` — jika 0 berarti deploy pertama, jalankan seeder.

## docker-compose.yml Services

**app**
- Build dari Dockerfile
- Expose port 9000 ke nginx (internal network saja)
- Volume: `./storage:/var/www/html/storage` untuk file uploads & logs yang persist

**nginx**
- Image: `nginx:alpine`
- Port: `80:80`
- Mount config: `./docker/nginx/default.conf`
- Mount public dir dari host atau shared volume

## Nginx Config

- Root: `/var/www/html/public`
- `try_files $uri $uri/ /index.php?$query_string`
- FastCGI pass ke `app:9000`
- Serve `public/build/` static files langsung (no PHP)

## Environment (.env.docker)

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<your-domain>

DB_CONNECTION=mysql
DB_HOST=           # ← diisi: IP/hostname MariaDB external
DB_PORT=3306
DB_DATABASE=sigmap_laravel
DB_USERNAME=       # ← diisi
DB_PASSWORD=       # ← diisi
```

## Constraints

- MariaDB **tidak** di-containerkan — external shared DB
- SSL tidak di-handle Docker (Cloudflare Tunnel menangani HTTPS)
- Seeder hanya jalan sekali (cek row count), tidak duplikasi data
- Storage di-mount sebagai volume agar file uploads persist saat rebuild
