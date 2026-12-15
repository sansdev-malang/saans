# SAANS (Laravel)

Landing page festival cahaya SAANS, dibangun ulang dari satu file HTML menjadi project Laravel.

## Instalasi

Pastikan sudah terpasang **PHP (^8.3)**, **Composer**, **Node.js & npm**, serta database yang dikonfigurasi di `.env`.

```bash
# 1. Install dependensi PHP
composer install

# 2. Salin file environment & generate app key
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan konfigurasi database di .env, lalu jalankan migrasi & seeder
php artisan migrate --seed

# 4. Install dependensi frontend & build aset Vite
npm install
npm run build
```

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

> Jika sedang mengembangkan frontend (Tailwind/Vite), jalankan `npm run dev` (atau `composer run dev`) agar perubahan aset otomatis ter-compile.

## Login Panel Admin

Akses `http://127.0.0.1:8000/login` menggunakan akun default yang dibuat oleh `AdminUserSeeder`:

- **Email:** `admin@saans.sch.id`
- **Password:** `password`

## Struktur

| Lokasi | Isi |
|---|---|
| `routes/web.php` | Route `/` ke `HomeController@index` |
| `resources/views/layouts/app.blade.php` | Kerangka HTML, font, dan script |
| `resources/views/partials/` | Header dan footer |
| `resources/views/sections/` | Satu file per section (hero, intro, programme, dst.) |
| `config/glowtide.php` | Semua konten yang berulang: karya, seniman, jadwal, galeri, testimoni, tiket, FAQ, kontak |
| `public/css/glowtide.css` | Seluruh style asli |
| `public/js/glowtide.js` | Seluruh animasi asli (GSAP, ScrollTrigger, SplitText, Lenis) |

Untuk mengubah teks, harga, atau foto, edit `config/glowtide.php`.
