# Deploy — Terma Thermal & Spa Resort

Hedef: **https://termal.demo.dijifa.com** · Branch: **demo/termal** · Coolify (Dockerfile build pack).

## Mimari

Tek konteyner: `serversideup/php:8.3-fpm-nginx` (PHP-FPM + Nginx).
Çok aşamalı `Dockerfile`:

1. **vendor** — `composer install --no-dev` ile PHP bağımlılıkları
2. **assets** — `npm ci && npm run build` ile Vite/Tailwind derlemesi
3. **runtime** — uygulama + vendor + `public/build` kopyalanır, autoloader optimize edilir

Konteyner açılışında `docker/entrypoint.d/99-laravel-init.sh` çalışır:
- SQLite dosyasını hazırlar, `storage:link`
- `php artisan migrate --force --seed` (seeder'lar idempotent — `updateOrCreate`)
- `config:cache` / `route:cache` / `view:cache`

> Seeder, oda/paket/galeri görsellerini Unsplash'tan indirir (try/catch korumalı).
> Görsel indirilemezse uygulama yine de açılır; ön yüz tema-uyumlu yedek görsel kullanır.

## Coolify Ayarları

1. **New Resource → Public/Private Repository**
   - Repo: `https://github.com/itugayk/termal`
   - Branch: `demo/termal`
   - Build Pack: **Dockerfile**
2. **Domain**: `https://termal.demo.dijifa.com` (Coolify SSL'i otomatik üretir)
3. **Port**: `8080` (serversideup imajının dinlediği port)
4. **Environment Variables** (en az):
   ```
   APP_KEY=            # boşsa entrypoint üretir; sabitlemek önerilir
   APP_URL=https://termal.demo.dijifa.com
   APP_ENV=production
   APP_DEBUG=false
   ```
   `APP_KEY` üretmek için yerelde: `php artisan key:generate --show`

### (Opsiyonel) Veri kalıcılığı
SQLite ve yüklenen medya konteyner ile birlikte yeniden oluşur. Kalıcılık için
Coolify'da iki volume bağlayın:
- `/var/www/html/database` (SQLite)
- `/var/www/html/storage/app/public` (yüklenen medya)

## Yönetim Girişi

- `/admin` · `admin@terma.com` / `password`

## Sağlık Kontrolü

Laravel health endpoint: `/up` (Coolify health check için kullanılabilir).
