# Kopi Senja

Landing page toko kopi dengan PHP, JavaScript, CSS, container Docker di Vercel, dan Neon PostgreSQL.

## Menjalankan lokal

Jalankan `php -S localhost:8000 -t public public/router.php`, lalu buka http://localhost:8000. Tanpa `DATABASE_URL`, endpoint menu memakai data contoh.

## Neon

Skema dan enam menu awal sudah dibuat pada project Neon `kopi-senja` di region AWS Singapore. Untuk environment lokal, gunakan connection string Neon sebagai `DATABASE_URL`. Di Vercel, simpan nilai itu pada Environment Variables sebagai **sensitive**. Jangan commit kredensial atau `.env`.

## Vercel

Project memakai `Dockerfile` untuk PHP 8.3 dan ekstensi PDO PostgreSQL (`pdo_pgsql`). Tambahkan `DATABASE_URL` pada production, preview, dan development, lalu deploy.

## Sebelum dipublikasikan

Ganti nomor WhatsApp, alamat, jam buka, dan tautan media sosial contoh di `public/index.php` dan `public/app.js`.

## Struktur

- `public/index.php`: landing page
- `public/style.css`, `public/app.js`: desain responsif dan filter menu
- `public/router.php`, `Dockerfile`: routing PHP dan runtime container
- `api/menu.php`: API menu dari Neon dengan fallback demo
- `database/schema.sql`: skema tabel dan data menu awal
