# ALZIEE Portfolio

Portfolio personal **ALZIEE** — creative developer yang berfokus pada **Web Development** dan **Game Development**. Dibangun sebagai single-page website dengan nuansa dark cinematic, tipografi editorial, dan aksen bulan.

## Tech Stack

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13, PHP 8.3 |
| Styling | Tailwind CSS 4 |
| Build tool | Vite 8 + `laravel-vite-plugin` |
| Tipografi | Instrument Sans via Bunny Fonts |
| Database | SQLite (default untuk pengembangan lokal) |

## Fitur

- **Single-page layout** dengan navigasi anchor: Home, About, Skills, Works, Contact.
- **Hero section** dengan oversized typography, moon glow, dan geometric ornaments.
- **About** — perkenalan singkat dan identitas sebagai student developer.
- **Skills** dalam tiga kategori dengan aksen warna berbeda:
  - Web Development (orange)
  - Game Development (indigo)
  - Tools & Workflow (emerald)
- **Selected Works** — showcase proyek Kora AI dengan screenshot asli.
- **Contact** — kartu kontak untuk email, GitHub, dan Instagram.
- **Responsif** di desktop, tablet, dan mobile, termasuk mobile navigation drawer.
- **Aksesibilitas** — focus state yang jelas, atribut ARIA pada navigasi, dan dukungan `prefers-reduced-motion`.
- **SEO dasar** — meta description, canonical URL, Open Graph, `robots.txt`, dan favicon SVG.
- **Optimasi aset** — Vite bundling, lazy loading gambar, serta `width`/`height` untuk mengurangi layout shift.

## Struktur Proyek

```text
alziee-portfolio/
├── app/                        # Model dan service provider
├── bootstrap/                  # Bootstrap framework dan cache
├── config/                     # Konfigurasi Laravel
├── database/                   # Migrasi, factory, seeder, SQLite lokal
├── public/                     # Document root
│   ├── images/                 # Screenshot proyek (Kora AI)
│   ├── favicon.svg             # Favicon utama
│   └── build/                  # Hasil build Vite (tidak di-commit)
├── references/                 # Gambar referensi desain
├── resources/
│   ├── css/app.css             # Tailwind, tema, animasi, aturan aksesibilitas
│   ├── js/app.js               # Entry point JavaScript
│   └── views/welcome.blade.php # Seluruh halaman portfolio
├── routes/web.php              # Route halaman utama
├── storage/                    # Log, cache, session (tidak di-commit)
├── tests/                      # Feature dan unit test
├── composer.json
├── package.json
└── vite.config.js
```

## Persyaratan

- **PHP** 8.3 atau lebih baru
- **Composer** 2.x
- **Node.js** 20.19+ atau 22.12+ (dibutuhkan Vite 8)
- **npm**
- Ekstensi **SQLite** untuk PHP (default database lokal)

## Menjalankan Secara Lokal

```bash
git clone <url-repository> alziee-portfolio
cd alziee-portfolio

# Dependency PHP dan JavaScript
composer install
npm install

# Konfigurasi environment
cp .env.example .env
php artisan key:generate

# Database lokal
touch database/database.sqlite
php artisan migrate
```

Jalankan server pengembangan:

```bash
composer run dev
```

Perintah tersebut menjalankan empat proses sekaligus: `php artisan serve`, queue listener, log viewer (Pail), dan Vite dev server. Alternatifnya, jalankan secara terpisah:

```bash
php artisan serve
npm run dev
```

Buka `http://localhost:8000`.

### Setup Cepat

Tersedia script Composer yang menjalankan seluruh langkah instalasi:

```bash
composer setup
```

Script ini meng-install dependency, menyalin `.env`, membuat `APP_KEY`, menjalankan migrasi, lalu build aset frontend.

## Perintah yang Sering Digunakan

| Perintah | Fungsi |
| --- | --- |
| `composer run dev` | Menjalankan server, queue, log viewer, dan Vite sekaligus |
| `php artisan serve` | Menjalankan server Laravel |
| `npm run dev` | Menjalankan Vite dev server (hot reload) |
| `npm run build` | Build aset produksi ke `public/build` |
| `php artisan test` | Menjalankan test suite |
| `composer test` | Membersihkan config cache lalu menjalankan test |

## Environment

- File `.env` **tidak di-commit** dan tidak boleh berisi kredensial di repository.
- Gunakan `.env.example` sebagai template; file ini sengaja dibiarkan tanpa API key atau `APP_KEY`.
- Jalankan `php artisan key:generate` setelah menyalin `.env.example` ke `.env`.
- Untuk produksi, sesuaikan `APP_ENV`, `APP_DEBUG=false`, `APP_URL`, dan konfigurasi database.

## Deployment

Build aset frontend sebelum deploy:

```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan document root mengarah ke folder `public/` dan `storage/` serta `bootstrap/cache/` dapat ditulis oleh web server.

## Lisensi

Proyek ini dibangun di atas [Laravel](https://laravel.com) yang dirilis dengan lisensi MIT. Konten, desain, dan aset pribadi di dalam repository ini tidak dimaksudkan untuk digunakan ulang tanpa izin.
