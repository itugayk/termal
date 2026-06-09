# Terma Thermal & Spa Resort

Dingin, sağlık & wellness odaklı bir **termal otel / kaplıca** demo sitesi — rezervasyon sistemi ve yönetim paneli ile birlikte. Butik otel lüksünden çok **şifa, dinginlik ve termal** vurgusuyla tasarlandı.

> Premium portföy çalışması · Deploy: **termal.demo.dijifa.com**

## Teknoloji

- **Laravel 12** · PHP 8.2+
- **Filament 3** — yönetim paneli
- **Livewire 3** + **Alpine.js** — çok adımlı rezervasyon sihirbazı
- **Tailwind CSS v4** (Vite) — şifa veren mineral mavi/yeşil + sıcak taş paleti
- **Spatie Media Library** — oda / paket / galeri görselleri
- **SQLite** (varsayılan, self-contained)

## Özellikler

### Public site
- **Ana Sayfa** — sinematik hero + müsaitlik arama widget'ı (tarih + kişi)
- **Termal & Wellness** — termal havuzlar, kaplıca kürleri, spa terapileri, masaj
- **Odalar** — oda tipleri, özellikler, fiyatlar, galeri
- **Sağlık Programları** — detoks, romatizma kürü, yenilenme & aile paketleri
- **Olanaklar**, **Galeri** (kategori filtreli), **İletişim**
- **JSON-LD** — `Resort` / `LodgingBusiness` + `HealthAndBeautyBusiness`

### Rezervasyon sistemi (Livewire)
Tarih aralığı → müsait oda + opsiyonel wellness paketi → otomatik fiyat hesabı
(gece × oda fiyatı + paket) → misafir bilgileri → DB kaydı + rezervasyon kodu.
**Dolu tarihler engellenir** (oda stoğu üzerinden gerçek müsaitlik kontrolü).

### Yönetim paneli (`/admin`)
- Oda tipleri & wellness paketleri CRUD (fiyat, kapsam, galeri — Spatie media)
- Termal & spa hizmetleri (kür / terapi) CRUD, olanaklar
- Rezervasyon yönetimi + **doluluk takvimi** (aylık oda bazlı doluluk ızgarası)
- Misafir yorumları & galeri yönetimi
- Dashboard — doluluk / gelir / bekleyen rezervasyon istatistikleri

## Yerel Kurulum

```bash
composer install
npm install
cp .env.example .env        # veya mevcut .env
php artisan key:generate
php artisan migrate --seed   # örnek veriyi (görsellerle) yükler
npm run build                # veya: npm run dev
php artisan serve
```

### Yönetim girişi (demo)
- URL: `/admin`
- E-posta: `admin@terma.com`
- Parola: `password`

## Deploy

Coolify üzerinde **Dockerfile** build pack ile dağıtılır. Ayrıntılar: [`README-DEPLOY.md`](README-DEPLOY.md).
