Baca AGENTS.md dan docs/PRD.md. Kerjakan backend sesuai PRD.
1. Migration, model, relasi, factory, dan seeder sesuai bagian 5 dan 7. Email akun: admin@unjj.test dan editor@unjj.test. Password diambil dari SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD di .env lewat file config. Tambahkan kedua nama variabel itu (tanpa nilai) ke .env.example.
2. Login dan logout manual dengan pembatasan percobaan login, tanpa registrasi.
3. Role admin dan editor sesuai tabel hak akses bagian 2. Editor mendapat 403 di manajemen pengguna.
4. Panel /admin lengkap sesuai bagian 4, tampilan mengikuti design/, responsif, dengan Form Request, paginasi, slug unik, dan konfirmasi sebelum hapus.
5. Ganti data contoh di halaman publik dengan data dari database.
6. Unggah gambar memakai disk yang bisa diatur lewat .env, supaya nanti bisa pindah ke Supabase Storage.
7. Query harus jalan di MySQL dan PostgreSQL.
8. Buat feature test sesuai bagian 8. Test harus memakai SQLite in-memory, bukan database MySQL.
9. Jalankan php artisan migrate --seed, php artisan storage:link, npm run build, dan php artisan test. Perbaiki sampai semua lulus, lalu jelaskan hasilnya dengan bahasa sederhana.