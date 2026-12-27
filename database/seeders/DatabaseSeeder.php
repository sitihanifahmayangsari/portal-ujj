<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('portal.seeder_passwords.admin');
        $editorPassword = config('portal.seeder_passwords.editor');

        if (blank($adminPassword) || blank($editorPassword)) {
            throw new RuntimeException('Atur SEED_ADMIN_PASSWORD dan SEED_EDITOR_PASSWORD di .env sebelum menjalankan seeder.');
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@unjj.test'],
            [
                'name' => 'Rina Agustina',
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@unjj.test'],
            [
                'name' => 'Dimas Pratama',
                'password' => Hash::make($editorPassword),
                'role' => User::ROLE_EDITOR,
            ]
        );

        $categories = [
            ['name' => 'Pendaftaran', 'slug' => 'pendaftaran', 'description' => 'Alur pendaftaran, persyaratan, dan alih kredit mahasiswa baru.', 'sort_order' => 1],
            ['name' => 'Perkuliahan Daring', 'slug' => 'perkuliahan-daring', 'description' => 'Akses LMS, jadwal belajar, dan akun mahasiswa.', 'sort_order' => 2],
            ['name' => 'Pembayaran', 'slug' => 'pembayaran', 'description' => 'Biaya kuliah, Virtual Account, dan skema cicilan.', 'sort_order' => 3],
            ['name' => 'Ujian', 'slug' => 'ujian', 'description' => 'Kartu ujian, pengawasan daring, dan ujian susulan.', 'sort_order' => 4],
        ];

        $categoryIds = [];
        foreach ($categories as $category) {
            $categoryIds[$category['slug']] = FaqCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            )->id;
        }

        $faqs = [
            ['pendaftaran', 'Bagaimana alur pendaftaran mahasiswa baru jalur reguler?', 'alur-pendaftaran-mahasiswa-baru-jalur-reguler', 'Calon mahasiswa cukup membuat akun di portal Admisi UNJJ, mengunggah salinan ijazah SMA/sederajat dan KTP, memilih program studi yang diminati, lalu menyelesaikan pembayaran registrasi awal melalui Virtual Account.', true],
            ['pendaftaran', 'Apakah mahasiswa pindahan atau alih kredit dapat mendaftar?', 'mahasiswa-pindahan-atau-alih-kredit-dapat-mendaftar', 'Ya, UNJJ menerima mahasiswa alih kredit dari perguruan tinggi terakreditasi. Unggah transkrip nilai resmi saat pendaftaran untuk proses penyetaraan SKS oleh tim akademik.', true],
            ['pendaftaran', 'Apakah ijazah dari SMK atau paket C dapat diterima?', 'ijazah-smk-atau-paket-c-dapat-diterima', 'Dapat diterima. Pelamar dari SMK, MA, maupun program paket C dapat mendaftar dengan mengunggah ijazah resmi serta dokumen pendukung yang diminta pada formulir admisi.', true],
            ['perkuliahan-daring', 'Apakah perkuliahan daring wajib mengikuti jam tatap muka?', 'perkuliahan-daring-wajib-mengikuti-jam-tatap-muka', 'Tidak. Modul bacaan dan video materi dapat diakses 24 jam melalui LMS Nusantara. Sesi diskusi tatap muka virtual diadakan di akhir pekan dan selalu direkam agar mahasiswa yang bekerja tetap dapat menyimak.', true],
            ['perkuliahan-daring', 'Apa yang harus dilakukan jika lupa kata sandi akun LMS?', 'lupa-kata-sandi-akun-lms', 'Klik tautan Lupa Kata Sandi pada halaman masuk LMS, masukkan alamat surel mahasiswa, dan ikuti tautan pemulihan yang dikirim secara otomatis. Jika surel tidak diterima, hubungi Pusat Bantuan.', true],
            ['perkuliahan-daring', 'Bagaimana cara mengakses rekaman kuliah dan modul pembelajaran?', 'cara-mengakses-rekaman-kuliah-dan-modul', 'Masuk ke LMS Nusantara menggunakan NIM dan kata sandi, lalu buka menu Mata Kuliah. Rekaman dan modul pada setiap pertemuan tersedia selama masa perkuliahan berlangsung dan dapat diunduh untuk dipelajari offline.', true],
            ['pembayaran', 'Metode pembayaran apa saja yang didukung untuk UKT semester?', 'metode-pembayaran-ukt-semester', 'Pembayaran dapat dilakukan melalui Virtual Account bank nasional (Mandiri, BRI, BNI, BCA), QRIS resmi kampus, serta gerai ritel mitra. Status pembayaran terverifikasi otomatis dalam 5 menit.', true],
            ['pembayaran', 'Apakah tersedia skema cicilan biaya kuliah per semester?', 'skema-cicilan-biaya-kuliah-per-semester', 'Mahasiswa dapat mengajukan cicilan 2 tahap (awal semester dan menjelang UTS) langsung melalui menu Keuangan di Portal Mahasiswa tanpa bunga tambahan.', true],
            ['pembayaran', 'Bagaimana cara mendapatkan nomor Virtual Account baru?', 'cara-mendapatkan-nomor-virtual-account-baru', 'Buka menu Keuangan di Portal Mahasiswa, pilih tagihan yang belum dibayar, lalu klik tombol Buat Virtual Account. Nomor baru akan tampil langsung dan dapat digunakan pada bank atau aplikasi pembayaran pilihan.', true],
            ['ujian', 'Bagaimana cara mengunduh Kartu Tanda Peserta Ujian (KTPU)?', 'cara-mengunduh-kartu-tanda-peserta-ujian', 'Masuk ke Portal Mahasiswa menggunakan NIM, buka menu Jadwal & Ujian, lalu klik tombol Unduh KTPU dalam format PDF paling lambat 7 hari sebelum ujian dimulai.', true],
            ['ujian', 'Bagaimana ketentuan ujian susulan jika terkendala jaringan?', 'ketentuan-ujian-susulan-jika-terkendala-jaringan', 'Ajukan permohonan ujian susulan maksimal 2x24 jam setelah jadwal ujian berakhir dengan melampirkan tangkapan layar kendala ke bagian Layanan Akademik.', true],
            ['ujian', 'Apa saja yang perlu disiapkan sebelum ujian daring?', 'persiapan-sebelum-ujian-daring', 'Siapkan perangkat dengan kamera dan mikrofon berfungsi, koneksi internet stabil, ruang yang tenang, serta kartu identitas. Ikuti simulasi pengawasan daring yang dibuka setiap akhir pekan sebelum ujian.', true],
            ['ujian', 'Panduan sementara ujian susulan semester depan (draf).', 'draf-panduan-ujian-susulan-semester-depan', 'Konten ini masih dalam penyusunan dan belum dipublikasikan.', false],
        ];

        foreach ($faqs as [$categorySlug, $question, $slug, $answer, $isPublished]) {
            Faq::firstOrCreate(
                ['slug' => $slug],
                [
                    'faq_category_id' => $categoryIds[$categorySlug],
                    'question' => $question,
                    'answer' => $answer,
                    'is_published' => $isPublished,
                ]
            );
        }

        $news = [
            [
                'title' => 'Wisuda Hybrid Angkatan VIII Luluskan 2.140 Sarjana',
                'slug' => 'wisuda-hybrid-angkatan-viii-luluskan-2140-sarjana',
                'category' => 'Akademik',
                'excerpt' => 'Prosesi wisuda berlangsung khidmat secara luring di Jakarta dan terhubung serentak ke 38 provinsi.',
                'image_path' => 'images/news_wisuda.jpg',
                'published_at' => '2026-12-12',
                'author' => 'Humas Universitas Nusantara Jarak Jauh',
                'location' => 'Jakarta',
                'read_minutes' => 4,
                'caption' => 'Perwakilan wisudawan terbaik Angkatan VIII mengikuti prosesi pengukuhan secara luring di Gedung Nusantara Jakarta, Sabtu (12/12).',
                'body' => [
                    ['type' => 'p', 'text' => 'Universitas Nusantara Jarak Jauh (UNJJ) kembali menggelar prosesi Wisuda Hybrid Angkatan VIII yang mengukuhkan 2.140 lulusan program sarjana dan magister dari 38 provinsi di Indonesia. Acara berlangsung khidmat di Jakarta sekaligus terhubung secara interaktif dengan sentra belajar daerah.'],
                    ['type' => 'p', 'text' => 'Dalam pidato pengukuhannya, Rektor UNJJ Prof. Dr. Hendrawan Wijaya, M.Sc. menyampaikan bahwa lebih dari 68 persen lulusan tahun ini merupakan mahasiswa yang menempuh studi sambil bekerja di sektor teknologi, pendidikan, dan UMKM daerah.'],
                    ['type' => 'quote', 'text' => '“Keberhasilan kalian menyelesaikan studi jarak jauh membuktikan bahwa kedisiplinan dan akses teknologi yang tepat mampu melampaui jarak geografis.”'],
                    ['type' => 'h2', 'text' => 'Inovasi Layanan Alumni dan Karier'],
                    ['type' => 'p', 'text' => 'Bersamaan dengan momen wisuda, UNJJ meluncurkan portal Pusat Karier Alumni yang menghubungkan lulusan dengan lebih dari 140 perusahaan mitra di bidang transformasi digital, perbankan, dan layanan publik.'],
                ],
            ],
            [
                'title' => 'Kuota 500 Penerima Beasiswa Talenta Digital Daerah 3T',
                'slug' => 'kuota-500-penerima-beasiswa-talenta-digital-daerah-3t',
                'category' => 'Beasiswa',
                'excerpt' => 'Dukungan pembebasan biaya kuliah penuh selama 8 semester bagi mahasiswa berprestasi di wilayah terdepan.',
                'image_path' => 'images/news_beasiswa.jpg',
                'published_at' => '2026-12-08',
                'author' => 'Humas Universitas Nusantara Jarak Jauh',
                'location' => 'Jakarta',
                'read_minutes' => 3,
                'caption' => 'Penerima Beasiswa Talenta Digital mengikuti sesi orientasi akademik secara daring.',
                'body' => [
                    ['type' => 'p', 'text' => 'UNJJ membuka 500 kuota Beasiswa Talenta Digital bagi calon mahasiswa dari daerah terdepan, terluar, dan tertinggal. Beasiswa mencakup pembebasan biaya kuliah penuh selama delapan semester serta dukungan perangkat belajar.'],
                    ['type' => 'p', 'text' => 'Pendaftaran dibuka melalui portal admisi hingga 10 Januari 2027. Seleksi dilakukan berdasarkan prestasi akademik, motivasi belajar, dan komitmen kontribusi bagi komunitas daerah asal.'],
                    ['type' => 'quote', 'text' => '“Beasiswa ini bukan sekadar bantuan biaya, melainkan jembatan agar talenta terbaik dari seluruh nusantara mendapat kesempatan yang setara.”'],
                    ['type' => 'h2', 'text' => 'Pendampingan Sepanjang Studi'],
                    ['type' => 'p', 'text' => 'Setiap penerima beasiswa mendapat pendampingan dosen wali, akses pelatihan keterampilan digital, serta kesempatan magang bersama mitra industri di bidang teknologi dan layanan publik.'],
                ],
            ],
            [
                'title' => 'Peluncuran Studio Rekaman Mikro-Kredensial Berbasis AI',
                'slug' => 'peluncuran-studio-rekaman-mikro-kredensial-berbasis-ai',
                'category' => 'Inovasi',
                'excerpt' => 'Fasilitas produksi video ajar interaktif lengkap dengan transkrip otomatis dan ringkasan materi.',
                'image_path' => 'images/news_kurikulum.jpg',
                'published_at' => '2026-12-02',
                'author' => 'Direktorat Pembelajaran Digital',
                'location' => 'Jakarta',
                'read_minutes' => 3,
                'caption' => 'Dosen memanfaatkan studio rekaman untuk menghasilkan materi ajar interaktif.',
                'body' => [
                    ['type' => 'p', 'text' => 'Direktorat Pembelajaran Digital UNJJ meluncurkan Studio Rekaman Mikro-Kredensial yang dilengkapi sistem transkrip otomatis, penerjemahan subtitle, dan ringkasan materi berbasis kecerdasan buatan.'],
                    ['type' => 'p', 'text' => 'Fasilitas ini membantu dosen menghadirkan modul pendek yang dapat dipelajari secara fleksibel oleh mahasiswa yang bekerja penuh waktu.'],
                    ['type' => 'h2', 'text' => 'Aksesibel untuk Berbagai Perangkat'],
                    ['type' => 'p', 'text' => 'Seluruh hasil rekaman dioptimalkan agar tetap ringan diakses melalui ponsel dengan koneksi terbatas, sejalan dengan komitmen kampus terhadap pembelajaran inklusif.'],
                ],
            ],
            [
                'title' => 'UNJJ Perluas Sentra Belajar Daerah ke 38 Kota',
                'slug' => 'unjj-perluas-sentra-belajar-daerah-ke-38-kota',
                'category' => 'Kampus',
                'excerpt' => 'Ruang diskusi dan fasilitas ujian bersama kini tersedia di lebih banyak kabupaten.',
                'image_path' => 'images/facility_lms.jpg',
                'published_at' => '2026-11-25',
                'author' => 'Humas Universitas Nusantara Jarak Jauh',
                'location' => 'Jakarta',
                'read_minutes' => 3,
                'caption' => 'Mahasiswa memanfaatkan ruang belajar bersama di Sentra Belajar Daerah.',
                'body' => [
                    ['type' => 'p', 'text' => 'Jaringan Sentra Belajar Daerah UNJJ kini menjangkau 38 kota di seluruh Indonesia. Setiap sentra menyediakan komputer ujian, koneksi internet cadangan, serta ruang diskusi kelompok.'],
                    ['type' => 'p', 'text' => 'Kehadiran sentra ini mempermudah mahasiswa yang membutuhkan lingkungan belajar tenang dan dukungan teknis langsung saat mengikuti ujian daring.'],
                ],
            ],
            [
                'title' => 'Perpustakaan Digital Tambah 12.000 Jurnal Ilmiah Terindeks',
                'slug' => 'perpustakaan-digital-tambah-12000-jurnal-ilmiah-terindeks',
                'category' => 'Akademik',
                'excerpt' => 'Koleksi referensi terus diperbarui untuk mendukung riset mahasiswa dan dosen.',
                'image_path' => 'images/facility_lms.jpg',
                'published_at' => '2026-11-18',
                'author' => 'Perpustakaan Digital UNJJ',
                'location' => 'Jakarta',
                'read_minutes' => 2,
                'caption' => 'Akses koleksi digital dapat digunakan kapan saja melalui portal mahasiswa.',
                'body' => [
                    ['type' => 'p', 'text' => 'Perpustakaan Digital UNJJ menambah 12.000 jurnal ilmiah nasional dan internasional yang terindeks. Koleksi baru dapat diakses melalui satu pintu pencarian tanpa biaya tambahan.'],
                    ['type' => 'p', 'text' => 'Layanan bantuan referensi juga tersedia setiap hari kerja bagi mahasiswa yang memerlukan panduan pencarian literatur dan sitasi.'],
                ],
            ],
            [
                'title' => 'Kolaborasi Industri Dorong Kurikulum Berbasis Kompetensi',
                'slug' => 'kolaborasi-industri-dorong-kurikulum-berbasis-kompetensi',
                'category' => 'Kemitraan',
                'excerpt' => 'Mitra teknologi dan perbankan terlibat dalam penyusunan mata kuliah aplikatif.',
                'image_path' => 'images/hero_campus_learning.jpg',
                'published_at' => '2026-11-10',
                'author' => 'Humas Universitas Nusantara Jarak Jauh',
                'location' => 'Jakarta',
                'read_minutes' => 3,
                'caption' => 'Diskusi penyelarasan kurikulum bersama mitra industri.',
                'body' => [
                    ['type' => 'p', 'text' => 'UNJJ menggandeng lebih dari 140 perusahaan mitra untuk menyelaraskan kurikulum program studi dengan kebutuhan industri terkini, khususnya pada bidang transformasi digital dan analitik data.'],
                    ['type' => 'p', 'text' => 'Kolaborasi meliputi studi kasus nyata dalam mata kuliah, bimbingan karier, serta kesempatan magang jarak jauh bagi mahasiswa tingkat akhir.'],
                ],
            ],
        ];

        foreach ($news as $item) {
            News::firstOrCreate(
                ['slug' => $item['slug']],
                [...$item, 'user_id' => $editor->id]
            );
        }

        $announcements = [
            [
                'title' => 'Batas Akhir Registrasi Mata Kuliah Semester Genap',
                'slug' => 'batas-akhir-registrasi-mata-kuliah-semester-genap',
                'badge' => 'Penting',
                'excerpt' => 'Mahasiswa aktif wajib melakukan pengisian KRS daring paling lambat 15 Januari 2027.',
                'published_at' => '2026-12-20',
                'body' => [
                    ['type' => 'p', 'text' => 'Mahasiswa aktif wajib melakukan pengisian Kartu Rencana Studi (KRS) melalui Portal Mahasiswa paling lambat 15 Januari 2027 pukul 23.59 WIB.'],
                    ['type' => 'p', 'text' => 'Pastikan seluruh mata kuliah yang dipilih telah disetujui oleh dosen wali sebelum batas waktu berakhir. Bantu teknis dapat menghubungi Pusat Bantuan pada kategori Perkuliahan Daring.'],
                ],
            ],
            [
                'title' => 'Simulasi Ujian Akhir Semester Berbasis Pengawasan Daring',
                'slug' => 'simulasi-ujian-akhir-semester-berbasis-pengawasan-daring',
                'badge' => 'Ujian',
                'excerpt' => 'Uji coba perangkat dan kamera dibuka setiap akhir pekan melalui portal Ujian UNJJ.',
                'published_at' => '2026-12-14',
                'body' => [
                    ['type' => 'p', 'text' => 'Uji coba perangkat, kamera, dan koneksi untuk Ujian Akhir Semester Genap dibuka setiap akhir pekan sejak 19 Desember 2026.'],
                    ['type' => 'p', 'text' => 'Mahasiswa disarankan mengikuti simulasi minimal satu kali sebelum jadwal ujian resmi untuk memastikan kelancaran proses pengawasan daring.'],
                ],
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Portal Pembayaran Virtual Account',
                'slug' => 'pemeliharaan-terjadwal-portal-pembayaran-virtual-account',
                'badge' => 'Sistem',
                'excerpt' => 'Layanan tidak dapat diakses pada Minggu, 28 Desember 2026 pukul 01.00–04.00 WIB.',
                'published_at' => '2026-12-10',
                'body' => [
                    ['type' => 'p', 'text' => 'Portal Pembayaran Virtual Account akan mengalami pemeliharaan terjadwal pada Minggu, 28 Desember 2026 pukul 01.00–04.00 WIB.'],
                    ['type' => 'p', 'text' => 'Selama masa pemeliharaan, generate nomor Virtual Account sementara tidak tersedia. Pembayaran yang sudah dilakukan tetap diproses secara normal.'],
                ],
            ],
            [
                'title' => 'Pembukaan Periode Pengajuan Alih Kredit Semester Genap',
                'slug' => 'pembukaan-periode-pengajuan-alih-kredit-semester-genap',
                'badge' => 'Akademik',
                'excerpt' => 'Pengajuan penyetaraan SKS dibuka hingga 30 Januari 2027 bagi mahasiswa pindahan.',
                'published_at' => '2026-12-05',
                'body' => [
                    ['type' => 'p', 'text' => 'Calon mahasiswa alih kredit dari perguruan tinggi terakreditasi dapat mengajukan penyetaraan SKS melalui portal admisi hingga 30 Januari 2027.'],
                    ['type' => 'p', 'text' => 'Lampirkan transkrip nilai resmi dan silabus mata kuliah untuk proses penilaian oleh tim akademik program studi.'],
                ],
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::firstOrCreate(
                ['slug' => $item['slug']],
                [...$item, 'user_id' => $admin->id]
            );
        }

        $programs = [
            [
                'name' => 'S1 Sistem Informasi',
                'slug' => 's1-sistem-informasi',
                'degree' => 'S1',
                'accreditation' => 'Akreditasi Unggul',
                'credits' => '144 SKS',
                'duration' => '8 Semester',
                'icon' => 'computer',
                'description' => 'Mempelajari arsitektur data, komputasi awan, dan manajemen proyek perangkat lunak modern.',
                'overview' => 'Program Studi S1 Sistem Informasi membekali mahasiswa dengan kemampuan menganalisis kebutuhan organisasi, merancang sistem informasi berbasis data, serta mengelola proyek digital secara profesional. Pembelajaran menggabungkan teori, studi kasus nyata, dan praktik laboratorium virtual.',
                'curriculum' => ['Analisis Sistem & Bisnis', 'Basis Data Lanjutan', 'Arsitektur Komputasi Awan', 'Manajemen Proyek Perangkat Lunak', 'Keamanan Informasi'],
                'career' => ['Analis Sistem', 'Business Analyst', 'Manajer Proyek Digital', 'Konsultan Transformasi Digital'],
            ],
            [
                'name' => 'S1 Manajemen Bisnis Digital',
                'slug' => 's1-manajemen-bisnis-digital',
                'degree' => 'S1',
                'accreditation' => 'Akreditasi Unggul',
                'credits' => '144 SKS',
                'duration' => '8 Semester',
                'icon' => 'trending_up',
                'description' => 'Strategi pemasaran daring, analitik bisnis, dan tata kelola usaha rintisan berkelanjutan.',
                'overview' => 'Program Studi S1 Manajemen Bisnis Digital menyiapkan lulusan yang mampu mengelola usaha di ekosistem digital, membaca data pasar, dan merancang strategi pertumbuhan yang berkelanjutan bagi organisasi maupun usaha rintisan.',
                'curriculum' => ['Strategi Pemasaran Digital', 'Analitik Bisnis', 'Inovasi Model Bisnis', 'Keuangan Usaha Rintisan', 'Tata Kelola E-Commerce'],
                'career' => ['Digital Marketing Specialist', 'Business Development', 'Analis Data Bisnis', 'Founder Usaha Digital'],
            ],
            [
                'name' => 'S1 Ilmu Komunikasi',
                'slug' => 's1-ilmu-komunikasi',
                'degree' => 'S1',
                'accreditation' => 'Akreditasi Baik Sekali',
                'credits' => '144 SKS',
                'duration' => '8 Semester',
                'icon' => 'campaign',
                'description' => 'Produksi media digital, jurnalisme data, dan komunikasi korporat lintas platform.',
                'overview' => 'Program Studi S1 Ilmu Komunikasi berfokus pada kemampuan menyusun pesan strategis, memproduksi konten digital yang bertanggung jawab, serta mengelola komunikasi publik di berbagai platform.',
                'curriculum' => ['Teori Komunikasi', 'Produksi Media Digital', 'Jurnalisme Data', 'Komunikasi Korporat', 'Literasi Media & Etika'],
                'career' => ['Content Strategist', 'Humass & Komunikasi Korporat', 'Jurnalis Data', 'Social Media Manager'],
            ],
            [
                'name' => 'S2 Teknologi Pendidikan',
                'slug' => 's2-teknologi-pendidikan',
                'degree' => 'S2',
                'accreditation' => 'Akreditasi Unggul',
                'credits' => '42 SKS',
                'duration' => '4 Semester',
                'icon' => 'menu_book',
                'description' => 'Perancangan kurikulum pembelajaran jarak jauh dan inovasi media pembelajaran adaptif.',
                'overview' => 'Program Magister Teknologi Pendidikan mempersiapkan pendidik, perancang instruksional, dan peneliti untuk mengembangkan ekosistem pembelajaran jarak jauh yang efektif, inklusif, dan berbasis bukti.',
                'curriculum' => ['Perancangan Pembelajaran Daring', 'Media Adaptif & Aksesibilitas', 'Evaluasi Program Pendidikan', 'Riset Pendidikan Digital', 'Kepemimpinan Pembelajaran'],
                'career' => ['Instructional Designer', 'Pengembang Kurikulum', 'Peneliti Pendidikan', 'Manajer LMS'],
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::firstOrCreate(['slug' => $program['slug']], $program);
        }

        $facilities = [
            [
                'name' => 'LMS Nusantara 24/7',
                'slug' => 'lms-nusantara-24-7',
                'icon' => 'laptop_mac',
                'description' => 'Akses modul interaktif, forum diskusi, dan rekaman kelas kapan saja.',
                'long_description' => 'LMS Nusantara menjadi pusat pembelajaran harian mahasiswa. Melalui satu akun, mahasiswa dapat mengikuti jadwal kuliah, mengunduh modul, berdiskusi dengan tutor, serta menonton ulang rekaman kelas dari perangkat apa pun.',
                'features' => ['Modul dan video ajar 24 jam', 'Forum diskusi dan kuis interaktif', 'Rekaman sesi tatap muka virtual', 'Pengingat jadwal dan pengumpulan tugas'],
                'image_path' => 'images/facility_lms.jpg',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'slug' => 'perpustakaan-digital',
                'icon' => 'local_library',
                'description' => 'Lebih dari 120.000 e-book dan jurnal ilmiah terindeks nasional.',
                'long_description' => 'Perpustakaan Digital menyediakan koleksi e-book, jurnal ilmiah, dan sumber referensi terindeks yang dapat diakses tanpa biaya tambahan. Layanan bantuan referensi tersedia setiap hari kerja untuk mendukung kegiatan riset mahasiswa.',
                'features' => ['Lebih dari 120.000 e-book', 'Jurnal ilmiah terindeks nasional & internasional', 'Pencarian terpadu satu pintu', 'Layanan bantuan sitasi dan referensi'],
                'image_path' => 'images/facility_lms.jpg',
            ],
            [
                'name' => 'Konsultasi Akademik',
                'slug' => 'konsultasi-akademik',
                'icon' => 'support_agent',
                'description' => 'Bimbingan dosen wali dan pusat bantuan responsif setiap hari kerja.',
                'long_description' => 'Setiap mahasiswa didampingi dosen wali untuk perencanaan studi, pemilihan mata kuliah, dan konsultasi karier. Tim Pusat Bantuan juga siap membantu kendala teknis maupun administrasi akademik.',
                'features' => ['Jadwal konsultasi dosen wali', 'Panduan perencanaan KRS', 'Bantuan administrasi akademik', 'Pusat Bantuan FAQ setiap hari kerja'],
                'image_path' => 'images/hero_campus_learning.jpg',
            ],
            [
                'name' => 'Sentra Belajar Daerah',
                'slug' => 'sentra-belajar-daerah',
                'icon' => 'hub',
                'description' => 'Ruang diskusi bersama dan komputer ujian di 38 kota besar.',
                'long_description' => 'Sentra Belajar Daerah menghadirkan ruang belajar bersama, komputer ujian, dan dukungan teknis langsung di 38 kota. Fasilitas ini membantu mahasiswa yang membutuhkan lingkungan belajar tenang atau perangkat ujian cadangan.',
                'features' => ['Ruang diskusi kelompok', 'Komputer dan jaringan ujian cadangan', 'Dukungan teknis langsung', 'Tersedia di 38 kota di seluruh Indonesia'],
                'image_path' => 'images/news_wisuda.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['slug' => $facility['slug']], $facility);
        }

        $missions = [
            ['icon' => 'public', 'title' => '1. Pemerataan Akses Pendidikan', 'text' => 'Menyelenggarakan pendidikan tinggi terbuka dan jarak jauh yang terjangkau bagi pekerja, mahasiswa daerah 3T, dan pembelajar sepanjang hayat.'],
            ['icon' => 'devices', 'title' => '2. Inovasi Ekosistem Digital', 'text' => 'Mengembangkan platform pembelajaran daring adaptif, bahan ajar interaktif, serta laboratorium virtual yang mudah diakses di berbagai perangkat.'],
            ['icon' => 'biotech', 'title' => '3. Riset & Pengabdian Terapan', 'text' => 'Mendorong penelitian multidisiplin dan pengabdian masyarakat berbasis teknologi untuk memperkuat daya saing UMKM dan komunitas lokal.'],
            ['icon' => 'handshake', 'title' => '4. Kemitraan Industri & Global', 'text' => 'Membangun kolaborasi strategis dengan dunia usaha, pemerintah daerah, dan perguruan tinggi mitra untuk menjamin relevansi lulusan.'],
        ];

        SiteSetting::firstOrCreate([], [
            'hero_badge' => 'Penerimaan Semester Genap 2026/2027 Dibuka',
            'hero_title' => 'Kuliah Berkualitas dari Mana Saja di Seluruh Nusantara',
            'hero_subtitle' => 'Universitas Nusantara Jarak Jauh menghadirkan pembelajaran jarak jauh yang terstruktur, ramah bagi pekerja maupun lulusan baru, dengan akreditasi unggul dan dukungan tutor aktif.',
            'hero_image_path' => 'images/hero_campus_learning.jpg',
            'welcome_title' => 'Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis',
            'welcome_text' => '“Pendidikan tinggi adalah hak setiap warga negara, di mana pun mereka tinggal dan bekerja. Di Universitas Nusantara Jarak Jauh, kami merancang ekosistem belajar daring yang memadukan fleksibilitas waktu dengan pendampingan akademik yang hangat dan terukur.”',
            'welcome_subtext' => 'Melalui platform pembelajaran terpadu, perpustakaan digital 24 jam, serta komunitas mahasiswa di seluruh daerah, kami berkomitmen mencetak lulusan yang adaptif dan siap berkarya.',
            'rector_name' => 'Prof. Dr. Hendrawan Wijaya, M.Sc.',
            'rector_title' => 'Rektor Universitas Nusantara Jarak Jauh',
            'rector_period' => 'Periode 2024–2028',
            'rector_image_path' => 'images/rector_portrait.jpg',
            'vision' => '“Menjadi universitas jarak jauh terdepan di Asia Tenggara pada tahun 2035 yang unggul dalam inovasi pembelajaran digital, inklusif bagi seluruh lapisan masyarakat, dan berdampak nyata bagi pembangunan bangsa.”',
            'mission' => collect($missions)->pluck('text')->implode("\n"),
            'missions' => $missions,
            'values' => [
                ['badge' => 'Inklusif', 'text' => 'Membuka kesempatan belajar yang setara tanpa sekat jarak, usia, maupun latar belakang.'],
                ['badge' => 'Adaptif', 'text' => 'Tanggap terhadap perkembangan teknologi pembelajaran dan kebutuhan kompetensi masa depan.'],
                ['badge' => 'Integritas', 'text' => 'Menjaga mutu akademik, transparansi evaluasi, dan etika ilmiah dalam setiap proses belajar.'],
            ],
            'stats' => [
                ['value' => '18.420+', 'label' => 'Mahasiswa Aktif', 'mobile_label' => 'Mahasiswa'],
                ['value' => '18 Prodi', 'label' => 'Sarjana & Magister', 'mobile_label' => 'S1 & S2'],
                ['value' => '38 Provinsi', 'label' => 'Jangkauan Belajar', 'mobile_label' => 'Jangkauan'],
            ],
            'address' => 'Jl. Pendidikan Digital No. 88, Jakarta Selatan',
            'email' => 'halo@unjj.ac.id',
            'phone' => '(021) 5000-2026',
        ]);
    }
}
