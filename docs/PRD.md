# PRD: Portal Universitas Nusantara Jarak Jauh

**Penyusun:** Siti Hanifah Mayangsari (C050425034), absen 17
**Mata kuliah:** Praktik Web. Dosen: Arifin Noor Asyikin
**Modul khusus:** Pusat Bantuan (FAQ berkategori)

## 1. Ringkasan dan Tujuan
Portal resmi sebuah universitas nusantara jarak jauh (nama contoh: **Universitas Nusantara Jarak Jauh**, fiktif). Pengunjung dapat melihat informasi kampus dan mencari jawaban di Pusat Bantuan. Admin dan editor mengelola konten lewat panel admin.

## 2. Pengguna dan Hak Akses
| Fitur | Pengunjung | Editor | Admin |
|---|---|---|---|
| Melihat halaman publik | Ya | Ya | Ya |
| CRUD berita dan pengumuman | Tidak | Ya | Ya |
| CRUD kategori FAQ dan FAQ | Tidak | Ya | Ya |
| CRUD program studi dan fasilitas | Tidak | Tidak | Ya |
| Kelola profil (hero, sambutan, visi-misi, footer) | Tidak | Tidak | Ya |
| Manajemen pengguna | Tidak | Tidak (403) | Ya |

Tidak ada registrasi publik. Akun dibuat oleh admin atau seeder.

## 3. Fitur Publik
| Halaman | Rute | Isi |
|---|---|---|
| Beranda | `/` | Hero, sambutan rektor, berita terbaru, pengumuman, program studi, fasilitas, footer |
| Visi-Misi | `/visi-misi` | Visi dan misi |
| Berita | `/berita`, `/berita/{slug}` | Daftar berpaginasi dan detail |
| Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar berpaginasi dan detail |
| Program Studi | `/program-studi`, `/program-studi/{slug}` | Daftar berpaginasi dan detail |
| Fasilitas | `/fasilitas` | Daftar berpaginasi dengan gambar |
| Pusat Bantuan | `/bantuan`, `/bantuan/{slug}` | Filter kategori, pencarian, accordion (Alpine.js), paginasi, detail FAQ |

## 4. Fitur Admin (`/admin`)
- Login dan logout.
- Dashboard berisi jumlah berita, pengumuman, FAQ, dan program studi.
- CRUD: berita, pengumuman, kategori FAQ, FAQ, program studi, fasilitas, pengguna.
- Form pengaturan profil kampus.
- Unggah gambar untuk hero, berita, dan fasilitas (jpg, png, webp, maksimal 2 MB).

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (`admin`/`editor`) |
| faq_categories | name, slug (unik), description, sort_order |
| faqs | faq_category_id (FK), question, slug (unik), answer, is_published |
| news | user_id (FK), title, slug (unik), body, image_path, published_at |
| announcements | user_id (FK), title, slug (unik), body, published_at |
| study_programs | name, slug (unik), degree, description |
| facilities | name, slug (unik), description, image_path |
| site_settings | hero_title, hero_subtitle, hero_image_path, welcome_text, vision, mission, address, email, phone |

Aturan relasi: satu kategori memiliki banyak FAQ. Kategori yang masih berisi FAQ tidak boleh dihapus.

## 6. Kebutuhan Teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal; PostgreSQL (Supabase) dan Vercel untuk online.
- Validasi di server (Form Request), proteksi CSRF, password di-hash, pembatasan percobaan login.
- Paginasi pada semua daftar; slug unik otomatis.
- Query harus berjalan di MySQL dan PostgreSQL. Pencarian tidak boleh bergantung pada huruf besar/kecil.
- Gambar versi online disimpan di Supabase Storage; Data API Supabase dinonaktifkan.
- Rahasia hanya di `.env` dan environment variable Vercel, tidak di GitHub.
- Tampilan rapi pada lebar 360 px dan 1366 px.

## 7. Data Awal (Seeder)
1 admin, 1 editor, 4 kategori FAQ (Pendaftaran, Perkuliahan Daring, Pembayaran, Ujian), minimal 12 FAQ, 6 berita, 4 pengumuman, 4 program studi, 4 fasilitas. Password akun seeder diambil dari `.env`.

## 8. Pengujian (Feature Test)
1. Beranda dapat diakses pengunjung.
2. Tamu yang membuka `/admin` diarahkan ke login.
3. **Editor mendapat 403 pada manajemen pengguna.**
4. Admin dapat membuat FAQ.
5. FAQ tanpa pertanyaan ditolak validasi.
6. Filter kategori hanya menampilkan FAQ kategori tersebut.
7. FAQ yang belum terbit tidak tampil di publik.

## 9. Kriteria Selesai
- [ ] Semua halaman publik dan CRUD admin berfungsi.
- [ ] Hak akses sesuai tabel pada bagian 2.
- [ ] `php artisan test` lulus semua.
- [ ] Tampilan rapi di 360 px dan 1366 px.
- [ ] `migrate --seed` berhasil di PostgreSQL.
- [ ] Gambar tersimpan di Supabase Storage.
- [ ] URL Vercel dapat diakses; fitur publik dan admin berfungsi.
- [ ] Tidak ada `.env`, key, atau password di GitHub.

## 10. Di Luar Cakupan
Pendaftaran mahasiswa baru, pembelajaran daring (LMS), pembayaran, dan chat langsung.

## Lampiran: Urutan Pengerjaan
- [ ] 1. PRD (`docs/PRD.md`)
- [ ] 2. `AGENTS.md` dan `docs/prompt-desain.md`
- [ ] 3. Akun Google Stitch
- [ ] 4. Desain di Stitch, revisi minimal 2 kali
- [ ] 5. API key Stitch
- [ ] 6. MCP Stitch ke Antigravity, ekspor ke `design/`
- [ ] 7. Instal OpenCode, buat proyek Laravel 13 dan repositori Git
- [ ] 8. Prompt frontend dan halaman publik
- [ ] 9. Prompt backend, migration, login, role, CRUD, test
- [ ] 10. Akun dan proyek Supabase
- [ ] 11. Migrasi ke PostgreSQL dan Supabase Storage
- [ ] 12. Deploy ke Vercel dan uji
- [ ] Laporan PDF, video 5–8 menit, kumpulkan di Edlink
