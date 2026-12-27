<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortalController
{
    public function beranda(): View
    {
        return view('public.beranda', [
            'site' => $this->siteArray($this->site()),
            'berita' => News::query()
                ->whereNotNull('published_at')
                ->orderByDesc('published_at')
                ->limit(3)
                ->get()
                ->map(fn (News $item) => $this->newsArray($item)),
            'pengumuman' => Announcement::query()
                ->whereNotNull('published_at')
                ->orderByDesc('published_at')
                ->limit(3)
                ->get()
                ->map(fn (Announcement $item) => $this->announcementArray($item)),
            'programStudi' => StudyProgram::query()
                ->orderBy('id')
                ->limit(4)
                ->get()
                ->map(fn (StudyProgram $item) => $this->programArray($item)),
            'fasilitas' => Facility::query()
                ->orderBy('id')
                ->limit(4)
                ->get()
                ->map(fn (Facility $item) => $this->facilityArray($item)),
        ]);
    }

    public function visiMisi(): View
    {
        return view('public.visi-misi', [
            'site' => $this->siteArray($this->site()),
        ]);
    }

    public function berita(): View
    {
        $items = News::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('public.berita.index', [
            'items' => $items->through(fn (News $item) => $this->newsArray($item)),
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        $item = News::query()
            ->whereNotNull('published_at')
            ->where('slug', $slug)
            ->firstOrFail();

        $terkait = News::query()
            ->whereNotNull('published_at')
            ->where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->map(fn (News $related) => $this->newsArray($related));

        return view('public.berita.show', [
            'item' => $this->newsArray($item),
            'terkait' => $terkait,
        ]);
    }

    public function pengumuman(): View
    {
        $items = Announcement::query()
            ->whereNotNull('published_at')
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('public.pengumuman.index', [
            'items' => $items->through(fn (Announcement $item) => $this->announcementArray($item)),
        ]);
    }

    public function pengumumanDetail(string $slug): View
    {
        $item = Announcement::query()
            ->whereNotNull('published_at')
            ->where('slug', $slug)
            ->firstOrFail();

        $terkait = Announcement::query()
            ->whereNotNull('published_at')
            ->where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
            ->map(fn (Announcement $related) => $this->announcementArray($related));

        return view('public.pengumuman.show', [
            'item' => $this->announcementArray($item),
            'terkait' => $terkait,
        ]);
    }

    public function programStudi(): View
    {
        $items = StudyProgram::query()->orderBy('id')->paginate(6);

        return view('public.program-studi.index', [
            'items' => $items->through(fn (StudyProgram $item) => $this->programArray($item)),
        ]);
    }

    public function programStudiDetail(string $slug): View
    {
        $item = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        $terkait = StudyProgram::query()
            ->where('slug', '!=', $slug)
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (StudyProgram $related) => $this->programArray($related));

        return view('public.program-studi.show', [
            'item' => $this->programArray($item),
            'terkait' => $terkait,
        ]);
    }

    public function fasilitas(): View
    {
        $items = Facility::query()->orderBy('id')->paginate(6);

        return view('public.fasilitas.index', [
            'items' => $items->through(fn (Facility $item) => $this->facilityArray($item)),
        ]);
    }

    public function bantuan(Request $request): View
    {
        $categories = FaqCategory::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->withCount(['faqs as published_faqs_count' => fn ($query) => $query->where('is_published', true)])
            ->get();

        $activeSlug = $request->string('kategori')->toString();
        $activeCategory = $categories->firstWhere('slug', $activeSlug);
        $q = trim($request->string('q')->toString());

        $query = Faq::query()->with('category')->where('is_published', true);

        if ($activeCategory) {
            $query->where('faq_category_id', $activeCategory->id);
        }

        if ($q !== '') {
            $needle = '%'.mb_strtolower($q).'%';
            $query->where(function ($builder) use ($needle): void {
                $builder->whereRaw('LOWER(question) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(answer) LIKE ?', [$needle])
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->whereRaw('LOWER(name) LIKE ?', [$needle]));
            });
        }

        $faqs = $query->orderBy('id')->paginate(5)->withQueryString()
            ->through(fn (Faq $faq) => $this->faqArray($faq));

        return view('public.bantuan.index', [
            'categories' => $categories->map(fn (FaqCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'count' => $category->published_faqs_count,
            ]),
            'activeCategory' => $activeCategory ? [
                'id' => $activeCategory->id,
                'name' => $activeCategory->name,
                'slug' => $activeCategory->slug,
            ] : null,
            'q' => $q,
            'faqs' => $faqs,
            'totalPublished' => Faq::query()->where('is_published', true)->count(),
        ]);
    }

    public function bantuanDetail(string $slug): View
    {
        $item = Faq::query()
            ->with('category')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $terkait = Faq::query()
            ->with('category')
            ->where('is_published', true)
            ->where('faq_category_id', $item->faq_category_id)
            ->where('slug', '!=', $slug)
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (Faq $related) => $this->faqArray($related));

        return view('public.bantuan.show', [
            'item' => $this->faqArray($item),
            'terkait' => $terkait,
        ]);
    }

    private function site(): SiteSetting
    {
        return SiteSetting::first() ?? new SiteSetting([
            'hero_badge' => 'Portal Informasi Universitas Nusantara Jarak Jauh',
            'hero_title' => 'Kuliah Berkualitas dari Mana Saja di Seluruh Nusantara',
            'hero_subtitle' => 'Universitas Nusantara Jarak Jauh menghadirkan pembelajaran jarak jauh yang terstruktur dan inklusif.',
            'hero_image_path' => 'images/hero_campus_learning.jpg',
            'welcome_title' => 'Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis',
            'welcome_text' => 'Pendidikan tinggi adalah hak setiap warga negara, di mana pun mereka tinggal dan bekerja.',
            'rector_name' => 'Rektor Universitas Nusantara Jarak Jauh',
            'rector_title' => 'Rektor Universitas Nusantara Jarak Jauh',
            'rector_period' => 'Periode 2024–2028',
            'rector_image_path' => 'images/rector_portrait.jpg',
            'vision' => 'Menjadi universitas jarak jauh terdepan di Asia Tenggara.',
            'mission' => 'Memperluas akses pendidikan tinggi berkualitas di seluruh Indonesia.',
            'address' => 'Jl. Pendidikan Digital No. 88, Jakarta Selatan',
            'email' => 'halo@unjj.ac.id',
            'phone' => '(021) 5000-2026',
        ]);
    }

    private function siteArray(SiteSetting $site): array
    {
        return [
            'hero_badge' => $site->hero_badge,
            'hero_title' => $site->hero_title,
            'hero_subtitle' => $site->hero_subtitle,
            'hero_image_path' => Media::url($site->hero_image_path) ?: 'images/hero_campus_learning.jpg',
            'welcome_title' => $site->welcome_title,
            'welcome_text' => $site->welcome_text,
            'welcome_subtext' => $site->welcome_subtext,
            'rector_name' => $site->rector_name,
            'rector_title' => $site->rector_title,
            'rector_period' => $site->rector_period,
            'rector_image_path' => Media::url($site->rector_image_path) ?: 'images/rector_portrait.jpg',
            'vision' => $site->vision,
            'missions' => $site->missions ?: [
                ['icon' => 'public', 'title' => '1. Pemerataan Akses Pendidikan', 'text' => $site->mission],
            ],
            'values' => $site->values ?: [],
            'stats' => $site->stats ?: [],
            'address' => $site->address,
            'email' => $site->email,
            'phone' => $site->phone,
        ];
    }

    private function newsArray(News $item): array
    {
        return [
            'title' => $item->title,
            'slug' => $item->slug,
            'category' => $item->category,
            'excerpt' => $item->excerpt,
            'image_path' => Media::url($item->image_path) ?: 'images/news_wisuda.jpg',
            'published_at' => $item->published_at,
            'author' => $item->author ?: $item->user?->name ?: 'Humas Universitas Nusantara Jarak Jauh',
            'location' => $item->location ?: 'Jakarta',
            'read_minutes' => $item->read_minutes ?: 3,
            'caption' => $item->caption,
            'body' => $item->body ?: [],
        ];
    }

    private function announcementArray(Announcement $item): array
    {
        return [
            'title' => $item->title,
            'slug' => $item->slug,
            'badge' => $item->badge,
            'excerpt' => $item->excerpt,
            'published_at' => $item->published_at,
            'body' => $item->body ?: [],
        ];
    }

    private function programArray(StudyProgram $item): array
    {
        return [
            'name' => $item->name,
            'slug' => $item->slug,
            'degree' => $item->degree,
            'accreditation' => $item->accreditation,
            'credits' => $item->credits,
            'duration' => $item->duration,
            'icon' => $item->icon ?: 'menu_book',
            'description' => $item->description,
            'overview' => $item->overview ?: $item->description,
            'curriculum' => $item->curriculum ?: [],
            'career' => $item->career ?: [],
        ];
    }

    private function facilityArray(Facility $item): array
    {
        return [
            'name' => $item->name,
            'slug' => $item->slug,
            'icon' => $item->icon ?: 'hub',
            'description' => $item->description,
            'long_description' => $item->long_description ?: $item->description,
            'features' => $item->features ?: [],
            'image_path' => Media::url($item->image_path) ?: 'images/facility_lms.jpg',
        ];
    }

    private function faqArray(Faq $item): array
    {
        return [
            'faq_category_id' => $item->faq_category_id,
            'question' => $item->question,
            'slug' => $item->slug,
            'answer' => $item->answer,
            'is_published' => $item->is_published,
            'category_name' => $item->category?->name ?? '',
            'category_slug' => $item->category?->slug ?? '',
        ];
    }
}
