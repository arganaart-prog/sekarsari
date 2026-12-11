# Sekarsari Florist

Website toko bunga online: **Laravel 12 API** (`sekarsari-api`) + **Nuxt 4 frontend** (`sekarsari-frontend`).

## Spesifikasi Website

| Komponen | Teknologi & Versi | Keterangan |
|----------|-------------------|------------|
| Backend / Admin CMS | Laravel 12 (`^12.0`), PHP 8.2+ | REST API + Panel Admin Blade |
| Frontend (Publik) | Nuxt 4 (`4.2.1`), Vue 3 (`3.5.24`), Tailwind CSS | SSR via Node.js |
| Database | MySQL / MariaDB | `products`, `categories`, `subcategories`, `cities`, `sizes`, `hero_banners`, `articles`, `testimonials`, `galleries`, `chat_messages` |
| Integrasi AI | Google Gemini API | Generate artikel blog, deskripsi produk dari gambar, & AI Banner Prompt JSON |
| Optimasi Gambar | `ImageService` (PHP GD / WebP) | Resize otomatis max lebar `1200px`, target kompresi `≤ 800 KB` (batas upload `8 MB`) |
| Performa & Keamanan | `CacheService`, Rate Limiter, HTMLPurifier | Caching home/kategori/kota & paginasi API |

## Estimasi Kapasitas untuk ±650 Produk

- **Optimasi Otomatis:** Setiap gambar produk yang diupload (maks. `8 MB`, format `JPG`/`PNG`/`WebP`) otomatis di-resize maksimal lebar `1200 px` dan dikompresi (kualitas `85` → min `60`) dengan target ukuran di bawah `800 KB`.
- **Kebutuhan Storage Gambar:**
  - Rata-rata realistis (`150–400 KB`/foto): sekitar **130 MB – 260 MB** untuk 650 produk.
  - Batas maksimal (`800 KB`/foto): sekitar **520 MB** + database MySQL ± `5–15 MB`.
- **Performa Halaman:** Homepage hanya memuat `10–12` produk per kategori dengan cache aktif, dan halaman katalog/kota menggunakan paginasi `20` produk per halaman.
- **Rekomendasi Server Deploy:**
  - Backend: PHP 8.2+ (ekstensi `gd`/`imagick`, `pdo_mysql`, `fileinfo`), `upload_max_filesize = 16M`, `post_max_size = 32M`, RAM `1–2 GB`, Storage minimal `5 GB SSD`.
  - Frontend: Vercel atau Node.js v20+ (RAM minimal `512 MB – 1 GB`).

## Arsitektur deploy (disarankan)

| Komponen | Hosting | Catatan |
|----------|---------|---------|
| API | Shared hosting PHP (Hostinger, Niaga Hoster, IDWebHost) | Document root → `sekarsari-api/public` |
| Frontend | Vercel / Cloudflare Pages / Node (paket hosting dengan Node) | `npm run build` + `npm start` |
| Database | MySQL di cPanel | Jangan pakai SQLite di production |

Shared hosting biasanya **hanya PHP**. Frontend Nuxt butuh **Node.js** untuk SSR (`nuxt build` → `.output/server/index.mjs`). Tanpa Node, gunakan Vercel (gratis) untuk frontend dan API di subdomain `api.domain.com`.

## Persiapan backend

1. Salin `sekarsari-api/.env.example` → `.env` di server.
2. Isi: `APP_KEY`, `APP_URL`, `FRONTEND_URL`, `CORS_ALLOWED_ORIGINS`, MySQL, `GEMINI_API_KEY`.
3. Pastikan `APP_ENV=production` dan `APP_DEBUG=false`.
4. **Jangan** jalankan `php artisan db:seed` di production. Buat admin manual (`is_admin = 1`).

```bash
cd sekarsari-api
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**Queue** (jika `QUEUE_CONNECTION=database`):

```cron
* * * * * cd /path/to/sekarsari-api && php artisan queue:work --stop-when-empty
```

Jika host tidak mendukung queue worker, set `QUEUE_CONNECTION=sync` di `.env`.

**Proxy SSL** (Cloudflare / load balancer): set `TRUSTED_PROXIES` di `.env` (lihat komentar di `.env.example`).

## Persiapan frontend

1. Salin `sekarsari-frontend/.env.example` → `.env`.
2. Set `NUXT_PUBLIC_API_BASE` dan `NUXT_PUBLIC_SITE_URL` ke domain production.
3. Build (env terbake ke bundle):

```bash
cd sekarsari-frontend
npm ci
npm run build
npm start
```

**Development di jaringan lokal (bisa dibuka di HP & Laptop satu Wi-Fi):**
Jalankan skrip otomatis di root:
```powershell
.\run-local.ps1
```
Atau manual:
- Backend: `cd sekarsari-api && php artisan serve --host=0.0.0.0 --port=8000`
- Frontend: `cd sekarsari-frontend && npm run dev`
- Buka di HP: `http://<IP_KOMPUTER>:3000` (contoh: `http://192.168.1.12:3000`)

**Development dengan tunnel (akses dari luar jaringan via internet):** jalankan `run-tunnels.ps1` di root; script memperbarui `tunnel.json` (`backendUrl`).

## CORS

Di API `.env`:

```env
FRONTEND_URL=https://sekarsariflorist.com
CORS_ALLOWED_ORIGINS=https://sekarsariflorist.com
```

Harus cocok dengan `NUXT_PUBLIC_SITE_URL` di frontend.

## Smoke test sebelum go-live

- [ ] Homepage memuat produk (tanpa error CORS)
- [ ] Gambar produk dari `/storage/...` tampil
- [ ] Chat widget kirim dan terima balasan
- [ ] Login admin `/admin` (user dengan `is_admin=1`)
- [ ] Upload/edit produk di panel admin
- [ ] `https://domain.com/sitemap.xml` dan `/robots.txt` benar
- [ ] Link WhatsApp di footer/produk benar

## Pengujian API

```bash
cd sekarsari-api
php artisan test
```

## Backup

Rutin backup MySQL dan folder `sekarsari-api/storage/app/public` (foto produk).
