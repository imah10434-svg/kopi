# Meow Juice Fresh

Landing page toko jus buah dengan PHP, JavaScript, CSS responsif, container Docker di Vercel, dan Neon PostgreSQL. Identitas visual menggunakan logo serta mockup cup Meow Juice Fresh.

## Menjalankan lokal

Jalankan `php -S localhost:8000 -t public public/router.php`, lalu buka http://localhost:8000. Tanpa `DATABASE_URL`, endpoint menu memakai data contoh jus.

## Neon

Skema ada di `database/schema.sql`. Untuk environment lokal, gunakan connection string Neon sebagai `DATABASE_URL`. Di Vercel, simpan nilai itu pada Environment Variables sebagai sensitive. Jangan commit kredensial atau `.env`.

## Vercel

Project memakai `Dockerfile` untuk PHP 8.3 dan ekstensi PDO PostgreSQL (`pdo_pgsql`). Tambahkan `DATABASE_URL` pada production, preview, dan development, lalu deploy.

## Sebelum dipublikasikan

Ganti nomor WhatsApp, alamat, jam buka, dan tautan media sosial contoh di `public/index.php` dan `public/app.js`.

## Struktur

- `public/index.php`: landing page
- `public/style.css`, `public/app.js`: desain responsif dan filter menu
- `public/assets`: logo dan mockup kemasan Meow Juice Fresh
- `public/router.php`, `Dockerfile`: routing PHP dan runtime container
- `api/menu.php`: API menu dari Neon dengan fallback demo jus
- `database/schema.sql`: skema tabel dan data menu awal
