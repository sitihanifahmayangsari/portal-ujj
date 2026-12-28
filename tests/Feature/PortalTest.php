<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    private string $adminPassword;

    private string $editorPassword;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminPassword = Str::random(16);
        $this->editorPassword = Str::random(16);

        config()->set('portal.seeder_passwords.admin', $this->adminPassword);
        config()->set('portal.seeder_passwords.editor', $this->editorPassword);
        config()->set('portal.media_disk', 'public');

        $this->seed();
        RateLimiter::clear('admin-login:127.0.0.1|admin@unjj.test');
    }

    public function test_beranda_dapat_diakses_pengunjung(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kuliah Berkualitas dari Mana Saja di Seluruh Nusantara')
            ->assertSee('Berita Terbaru');
    }

    public function test_proxy_dipercaya_sehingga_url_aset_memakai_https(): void
    {
        $this->get('/', [
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'portal-ujj.vercel.app',
        ])
            ->assertOk()
            ->assertSee('https://portal-ujj.vercel.app/build/', false)
            ->assertDontSee('http://portal-ujj.vercel.app/build/', false);
    }

    public function test_tamu_yang_membuka_admin_diarahkan_ke_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_editor_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::where('email', 'editor@unjj.test')->firstOrFail();

        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($editor)->post('/admin/pengguna', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@unjj.test',
            'role' => 'editor',
            'password' => Str::random(10),
            'password_confirmation' => Str::random(10),
        ])->assertForbidden();
    }

    public function test_admin_dapat_membuat_faq(): void
    {
        $admin = User::where('email', 'admin@unjj.test')->firstOrFail();
        $category = FaqCategory::where('slug', 'pendaftaran')->firstOrFail();

        $this->actingAs($admin)->post('/admin/konten/faq', [
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara mengajukan beasiswa bagi mahasiswa baru?',
            'answer' => 'Pengajuan beasiswa dilakukan melalui portal admisi dengan melampirkan dokumen pendukung.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.konten.index', ['resource' => 'faq']));

        $this->assertDatabaseHas('faqs', [
            'question' => 'Bagaimana cara mengajukan beasiswa bagi mahasiswa baru?',
            'faq_category_id' => $category->id,
            'is_published' => 1,
        ]);
    }

    public function test_faq_tanpa_pertanyaan_ditolak_validasi(): void
    {
        $admin = User::where('email', 'admin@unjj.test')->firstOrFail();
        $category = FaqCategory::where('slug', 'pendaftaran')->firstOrFail();

        $this->actingAs($admin)->post('/admin/konten/faq', [
            'faq_category_id' => $category->id,
            'question' => '',
            'answer' => 'Jawaban yang cukup panjang untuk pengujian validasi.',
            'is_published' => 1,
        ])->assertSessionHasErrors('question');

        $this->assertDatabaseMissing('faqs', ['answer' => 'Jawaban yang cukup panjang untuk pengujian validasi.']);
    }

    public function test_filter_kategori_hanya_menampilkan_faq_kategori_tersebut(): void
    {
        $this->get('/bantuan?kategori=pembayaran')
            ->assertOk()
            ->assertSee('Metode pembayaran apa saja yang didukung untuk UKT semester?')
            ->assertDontSee('Bagaimana cara mengunduh Kartu Tanda Peserta Ujian (KTPU)?');
    }

    public function test_faq_yang_belum_terbit_tidak_tampil_di_publik(): void
    {
        $draft = Faq::where('slug', 'draf-panduan-ujian-susulan-semester-depan')->firstOrFail();

        $this->get('/bantuan')
            ->assertOk()
            ->assertDontSee($draft->question)
            ->assertSee('Bagaimana alur pendaftaran mahasiswa baru jalur reguler?');

        $this->get('/bantuan/'.$draft->slug)->assertNotFound();
    }

    public function test_login_logout_dan_pembatasan_percobaan_login(): void
    {
        $this->post('/admin/login', ['email' => 'admin@unjj.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        for ($i = 0; $i < 4; $i++) {
            $this->post('/admin/login', ['email' => 'admin@unjj.test', 'password' => 'salah'])
                ->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', ['email' => 'admin@unjj.test', 'password' => 'salah'])
            ->assertStatus(429);

        RateLimiter::clear('admin-login:127.0.0.1|admin@unjj.test');

        $this->post('/admin/login', ['email' => 'admin@unjj.test', 'password' => $this->adminPassword])
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs(User::where('email', 'admin@unjj.test')->firstOrFail())
            ->get('/admin')
            ->assertOk();

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_kategori_yang_masih_berisi_faq_tidak_boleh_dihapus(): void
    {
        $admin = User::where('email', 'admin@unjj.test')->firstOrFail();
        $category = FaqCategory::where('slug', 'pendaftaran')->firstOrFail();

        $this->actingAs($admin)
            ->delete('/admin/konten/kategori-faq/'.$category->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('faq_categories', ['id' => $category->id]);
    }

    public function test_slug_unik_otomatis(): void
    {
        $category = FaqCategory::where('slug', 'pendaftaran')->firstOrFail();

        $first = Faq::create([
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara memperpanjang masa akses LMS?',
            'answer' => 'Akses LMS diperpanjang otomatis pada setiap awal semester.',
            'is_published' => true,
        ]);

        $second = Faq::create([
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara memperpanjang masa akses LMS?',
            'answer' => 'Hubungi Pusat Bantuan untuk bantuan perpanjangan akun.',
            'is_published' => true,
        ]);

        $this->assertSame('bagaimana-cara-memperpanjang-masa-akses-lms', $first->slug);
        $this->assertSame('bagaimana-cara-memperpanjang-masa-akses-lms-2', $second->slug);
    }

    public function test_pencarian_faq_tidak_bergantung_huruf_besar_kecil(): void
    {
        $this->get('/bantuan?q=VIRTUAL+ACCOUNT')
            ->assertOk()
            ->assertSee('Bagaimana cara mendapatkan nomor Virtual Account baru?');
    }

    public function test_disk_media_dipilih_lewat_menvariabel_dan_konfigurasi_s3_lengkap(): void
    {
        $this->assertSame('public', \App\Support\Media::disk());

        config()->set('portal.media_disk', 's3');
        $this->assertSame('s3', \App\Support\Media::disk());

        $s3 = config('filesystems.disks.s3');
        foreach (['driver', 'key', 'secret', 'region', 'bucket', 'url', 'endpoint', 'use_path_style_endpoint'] as $key) {
            $this->assertArrayHasKey($key, $s3);
        }
        $this->assertSame('s3', $s3['driver']);
    }

    public function test_admin_dapat_mengunggah_gambar_berita_ke_disk_yang_diatur(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@unjj.test')->firstOrFail();

        $this->actingAs($admin)->post('/admin/konten/berita', [
            'title' => 'Pengumuman Pembaruan Fasilitas Pembelajaran Digital',
            'category' => 'Kampus',
            'excerpt' => 'Ringkasan pembaruan fasilitas pembelajaran.',
            'body' => 'Isi berita yang menjelaskan pembaruan fasilitas pembelajaran digital secara lengkap.',
            'image' => UploadedFile::fake()->createWithContent(
                'berita-baru.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', true),
            ),
            'published_at' => '2026-12-27',
        ])->assertRedirect(route('admin.konten.index', ['resource' => 'berita']));

        $news = \App\Models\News::where('title', 'Pengumuman Pembaruan Fasilitas Pembelajaran Digital')->firstOrFail();

        $this->assertStringStartsWith('uploads/berita/', $news->image_path);
        Storage::disk('public')->assertExists($news->image_path);
    }

    public function test_semua_halaman_admin_dan_publik_dapat_dibuka(): void
    {
        $admin = User::where('email', 'admin@unjj.test')->firstOrFail();
        $faq = Faq::where('is_published', true)->firstOrFail();
        $category = FaqCategory::where('slug', 'pendaftaran')->firstOrFail();

        $this->get('/visi-misi')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/berita/'.\App\Models\News::query()->whereNotNull('published_at')->firstOrFail()->slug)->assertOk();
        $this->get('/pengumuman')->assertOk();
        $this->get('/pengumuman/'.\App\Models\Announcement::query()->whereNotNull('published_at')->firstOrFail()->slug)->assertOk();
        $this->get('/program-studi')->assertOk();
        $this->get('/program-studi/'.\App\Models\StudyProgram::query()->firstOrFail()->slug)->assertOk();
        $this->get('/fasilitas')->assertOk();
        $this->get('/bantuan/'.$faq->slug)->assertOk();

        $this->actingAs($admin);
        $this->get('/admin')->assertOk();

        foreach (['berita', 'pengumuman', 'kategori-faq', 'faq'] as $resource) {
            $this->get('/admin/konten/'.$resource)->assertOk();
            $this->get('/admin/konten/'.$resource.'/create')->assertOk();
        }

        foreach (['program-studi', 'fasilitas'] as $resource) {
            $this->get('/admin/master/'.$resource)->assertOk();
            $this->get('/admin/master/'.$resource.'/create')->assertOk();
        }

        $this->get('/admin/konten/faq/'.$faq->id.'/edit')->assertOk();
        $this->get('/admin/konten/kategori-faq/'.$category->id.'/edit')->assertOk();
        $this->get('/admin/profil')->assertOk();
        $this->get('/admin/pengguna')->assertOk();
        $this->get('/admin/pengguna/create')->assertOk();
        $this->get('/admin/pengguna/'.$admin->id.'/edit')->assertOk();
    }

    public function test_font_ikon_dan_tombol_keluar_ada_di_semua_halaman_admin(): void
    {
        $fontLink = 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block';

        $this->get('/admin/login')
            ->assertOk()
            ->assertSee($fontLink, false)
            ->assertSee('material-symbols-outlined');

        $dashboard = $this->actingAs(User::where('email', 'admin@unjj.test')->firstOrFail())
            ->get('/admin')
            ->assertOk()
            ->assertSee($fontLink, false)
            ->assertSee('material-symbols-outlined');

        $html = $dashboard->getContent();
        $this->assertGreaterThanOrEqual(3, substr_count($html, route('admin.logout')));
        $this->assertGreaterThanOrEqual(3, substr_count($html, '<span>Keluar</span>'));
    }
}
