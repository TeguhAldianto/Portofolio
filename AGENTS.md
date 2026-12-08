# Portofolio — Panduan Agent

## Gambaran

Portofolio statis (Laravel 12 + Tailwind v4 + Vite, deploy Vercel serverless). Tidak ada auth, database produksi, API, atau konten dinamis.

## Perintah

| Perintah | Fungsi |
|---|---|
| `npm run dev` | Vite hot-reload |
| `composer dev` | Laravel serve + pail + Vite (via concurrently) |
| `npm run build` | Build assets produksi (Vite + esbuild) |
| `composer test` | `artisan config:clear` lalu `artisan test` (PHPUnit) |
| `vendor/bin/phpunit` | PHPUnit langsung (tanpa clear config — config cache bisa basi) |
| `vendor/bin/pint` | Format PHP |

`npm install` menjalankan `composer install --no-dev --optimize-autoloader --ignore-platform-reqs` via postinstall hook. Composer harus tersedia.

## Arsitektur

- **Routes**: `routes/web.php` — 8 halaman via `Route::view()`, plus `POST /contact` via `ContactController`. Tanpa auth.
- **View**: Blade component per halaman di `resources/views/components/`, layout di `layouts/app.blade.php`. Route langsung ke komponen (`Route::view('/about', 'about')`).
- **Tema**: Tailwind v4 — tidak ada `tailwind.config.js`. Theme di `resources/css/app.css` blok `@theme` (`--color-primary`, `--color-accent`, dll). Dark mode via class `dark` di `<html>`, toggle di `app.js` (localStorage).
- **JS**: `resources/js/app.js` — AOS, theme toggle, mobile nav, navbar scroll, counter (IntersectionObserver), skill bar, parallax hero, magnetic button, text reveal, bg-grid mouse move.
- **Build**: Vite via `@tailwindcss/vite` — tanpa PostCSS config. Minify esbuild.
- **Asset publik**: `public/assets/` (manual, commit) dan `public/build/` (generated dari Vite, **harus di-commit** untuk deploy static Vercel karena `vercel.json` tidak menjalankan `vite build`). `public/hot` dan `public/storage` gitignored.

## Deploy Vercel

Entrypoint: `api/index.php` — redirect storage ke `/tmp` (read-only workaround).
Env wajib di Vercel:
```
SESSION_DRIVER=cookie
CACHE_STORE=array
QUEUE_CONNECTION=sync
APP_ENV=production
APP_DEBUG=false
```
+ Konfigurasi email kontak: `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` harus disetel untuk mengirim email dari form kontak.

## Gaya Kode

- Blade: snake_case untuk komponen (`x-navbar`, `x-footer`).
- Warna: CSS variables `--color-primary`, `--color-accent`, dll — jangan hardcode hex di Blade.
- Dark mode: class `dark` di `<html>`, toggle via localStorage + inline `<script>` di layout.

## Catatan

- `_ide_helper.php` dan `_ide_helper_models.php` generated (barryvdh/laravel-ide-helper) — jangan edit manual.
- Contact form: honeypot (`website` field) + rate limiter 1 req/min per IP.
- Tidak ada migrations, seeders, atau model — konten statis di Blade.
