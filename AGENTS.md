# Aturan Proyek: Portal Universitas Jarak Jauh

Baca `docs/PRD.md` sebelum mengerjakan apa pun. Jangan menambah fitur di luar PRD.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL (lokal), PostgreSQL Supabase (online), deploy ke Vercel.

## Aturan
- Gunakan bahasa Indonesia untuk teks tampilan.
- Ikuti desain di folder `design/`.
- Validasi memakai Form Request.
- Hak akses memakai middleware atau Policy; editor mendapat 403 di manajemen pengguna.
- Daftar data memakai paginasi; slug harus unik.
- Query harus berjalan di MySQL dan PostgreSQL.
- Tampilan responsif (360 px dan 1366 px).
- Jangan menulis password, API key, atau isi `.env` di dalam kode.
- Kerjakan bertahap, jalankan `php artisan test` setelah perubahan backend, lalu jelaskan perubahannya dengan bahasa sederhana.
