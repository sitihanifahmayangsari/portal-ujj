<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Http\Requests\Admin\FacilityRequest;
use App\Http\Requests\Admin\FaqCategoryRequest;
use App\Http\Requests\Admin\FaqRequest;
use App\Http\Requests\Admin\NewsRequest;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResourceController extends Controller
{
    private function definition(string $resource): array
    {
        return match ($resource) {
            'berita' => [
                'model' => News::class,
                'request' => NewsRequest::class,
                'title' => 'Berita',
                'singular' => 'Berita',
                'route' => 'admin.konten',
                'search' => ['title', 'category'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Berita', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'category', 'label' => 'Kategori', 'type' => 'text', 'placeholder' => 'Akademik'],
                    ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
                    ['name' => 'body', 'label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 10, 'required' => true, 'help' => 'Gunakan baris kosong untuk memisahkan paragraf. Awali dengan ## untuk judul bagian atau > untuk kutipan.'],
                    ['name' => 'image', 'label' => 'Gambar Utama', 'type' => 'image', 'help' => 'jpg, png, atau webp; maksimal 2 MB.'],
                    ['name' => 'caption', 'label' => 'Keterangan Gambar', 'type' => 'text'],
                    ['name' => 'author', 'label' => 'Penulis', 'type' => 'text'],
                    ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text'],
                    ['name' => 'read_minutes', 'label' => 'Durasi Baca (menit)', 'type' => 'number'],
                    ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date'],
                ],
            ],
            'pengumuman' => [
                'model' => Announcement::class,
                'request' => AnnouncementRequest::class,
                'title' => 'Pengumuman',
                'singular' => 'Pengumuman',
                'route' => 'admin.konten',
                'search' => ['title', 'badge'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Pengumuman', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'badge', 'label' => 'Label', 'type' => 'select', 'options' => ['Penting' => 'Penting', 'Ujian' => 'Ujian', 'Sistem' => 'Sistem', 'Akademik' => 'Akademik'], 'required' => true],
                    ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3],
                    ['name' => 'body', 'label' => 'Isi Pengumuman', 'type' => 'textarea', 'rows' => 10, 'required' => true, 'help' => 'Gunakan baris kosong untuk memisahkan paragraf.'],
                    ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date'],
                ],
            ],
            'kategori-faq' => [
                'model' => FaqCategory::class,
                'request' => FaqCategoryRequest::class,
                'title' => 'Kategori FAQ',
                'singular' => 'Kategori FAQ',
                'route' => 'admin.konten',
                'search' => ['name', 'description'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3],
                    ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
                ],
            ],
            'faq' => [
                'model' => Faq::class,
                'request' => FaqRequest::class,
                'title' => 'FAQ',
                'singular' => 'FAQ',
                'route' => 'admin.konten',
                'with' => ['category'],
                'search' => ['question', 'answer'],
                'fields' => [
                    ['name' => 'faq_category_id', 'label' => 'Kategori FAQ', 'type' => 'select', 'required' => true, 'options' => fn () => FaqCategory::query()->orderBy('sort_order')->pluck('name', 'id')->all()],
                    ['name' => 'question', 'label' => 'Pertanyaan', 'type' => 'text', 'required' => true, 'help' => 'Minimal 15 karakter agar jelas bagi mahasiswa.'],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'answer', 'label' => 'Jawaban', 'type' => 'textarea', 'rows' => 6, 'required' => true],
                    ['name' => 'is_published', 'label' => 'Status Terbit', 'type' => 'radio', 'required' => true, 'options' => ['1' => 'Terbit', '0' => 'Draf'], 'default' => '1', 'help' => 'Terbit: langsung tampil di Pusat Bantuan publik. Draf: simpan internal terlebih dahulu.'],
                ],
            ],
            'program-studi' => [
                'model' => StudyProgram::class,
                'request' => StudyProgramRequest::class,
                'title' => 'Program Studi',
                'singular' => 'Program Studi',
                'route' => 'admin.master',
                'search' => ['name', 'degree', 'description'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Program Studi', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'degree', 'label' => 'Jenjang', 'type' => 'select', 'options' => ['S1' => 'S1', 'S2' => 'S2'], 'required' => true],
                    ['name' => 'description', 'label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'required' => true],
                    ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text'],
                    ['name' => 'credits', 'label' => 'Beban SKS', 'type' => 'text'],
                    ['name' => 'duration', 'label' => 'Durasi', 'type' => 'text'],
                    ['name' => 'icon', 'label' => 'Ikon Material Symbols', 'type' => 'text', 'default' => 'menu_book'],
                    ['name' => 'overview', 'label' => 'Gambaran Program', 'type' => 'textarea', 'rows' => 6],
                    ['name' => 'curriculum', 'label' => 'Kurikulum Utama (satu per baris)', 'type' => 'textarea', 'rows' => 6],
                    ['name' => 'career', 'label' => 'Prospek Karier (satu per baris)', 'type' => 'textarea', 'rows' => 6],
                ],
            ],
            'fasilitas' => [
                'model' => Facility::class,
                'request' => FacilityRequest::class,
                'title' => 'Fasilitas',
                'singular' => 'Fasilitas',
                'route' => 'admin.master',
                'search' => ['name', 'description'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug (opsional, dibuat otomatis)', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi Singkat', 'type' => 'textarea', 'rows' => 3, 'required' => true],
                    ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'help' => 'jpg, png, atau webp; maksimal 2 MB.'],
                    ['name' => 'icon', 'label' => 'Ikon Material Symbols', 'type' => 'text', 'default' => 'hub'],
                    ['name' => 'long_description', 'label' => 'Deskripsi Lengkap', 'type' => 'textarea', 'rows' => 6],
                    ['name' => 'features', 'label' => 'Daftar Fitur (satu per baris)', 'type' => 'textarea', 'rows' => 6],
                ],
            ],
        };
    }

    public function index(Request $request, string $resource): View
    {
        $def = $this->definition($resource);
        $query = $def['model']::query()
            ->with($def['with'] ?? [])
            ->orderByDesc('id');

        $q = trim($request->string('q')->toString());

        if ($q !== '') {
            $query->where(function ($builder) use ($def, $q): void {
                foreach ($def['search'] as $column) {
                    $builder->orWhereRaw('LOWER('.$column.') LIKE ?', ['%'.mb_strtolower($q).'%']);
                }
            });
        }

        $items = $query->paginate(10)->withQueryString();

        return view('admin.crud.index', [
            'def' => $def,
            'resource' => $resource,
            'items' => $items,
            'rows' => $this->rows($resource, $items),
            'q' => $q,
        ]);
    }

    public function create(string $resource): View
    {
        $def = $this->definition($resource);

        return view('admin.crud.form', [
            'def' => $def,
            'resource' => $resource,
            'item' => null,
            'values' => $this->formValues($resource, null),
            'imageUrl' => null,
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $def = $this->definition($resource);
        $validated = app($def['request'])->validated();
        $data = $this->transform($resource, $validated, $request, null);

        $def['model']::create($data);

        return redirect()->route($def['route'].'.index', ['resource' => $resource])
            ->with('status', $def['singular'].' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $item): View
    {
        $def = $this->definition($resource);
        $model = $def['model']::findOrFail($item);

        return view('admin.crud.form', [
            'def' => $def,
            'resource' => $resource,
            'item' => $model,
            'values' => $this->formValues($resource, $model),
            'imageUrl' => $this->imageUrl($model),
        ]);
    }

    public function update(Request $request, string $resource, int $item): RedirectResponse
    {
        $def = $this->definition($resource);
        $model = $def['model']::findOrFail($item);
        $validated = app($def['request'])->validated();
        $data = $this->transform($resource, $validated, $request, $model);

        $model->update($data);

        return redirect()->route($def['route'].'.index', ['resource' => $resource])
            ->with('status', $def['singular'].' berhasil diperbarui.');
    }

    public function destroy(string $resource, int $item): RedirectResponse
    {
        $def = $this->definition($resource);
        $model = $def['model']::findOrFail($item);

        if ($resource === 'kategori-faq' && $model->faqs()->exists()) {
            return redirect()->route($def['route'].'.index', ['resource' => $resource])
                ->with('error', 'Kategori yang masih berisi FAQ tidak boleh dihapus.');
        }

        $imagePath = $this->imageUrl($model);
        $model->delete();

        if ($imagePath && ! str_starts_with($imagePath, 'images/')) {
            $this->deleteImage($model->image_path);
        }

        return redirect()->route($def['route'].'.index', ['resource' => $resource])
            ->with('status', $def['singular'].' berhasil dihapus.');
    }

    private function rows(string $resource, $items)
    {
        return $items->map(function ($item) use ($resource): array {
            return match ($resource) {
                'berita' => [
                    'primary' => $item->title,
                    'secondary' => $item->category ?: 'Umum',
                    'badge' => $item->published_at ? 'Terbit' : 'Draf',
                    'date' => $item->published_at,
                ],
                'pengumuman' => [
                    'primary' => $item->title,
                    'secondary' => $item->excerpt,
                    'badge' => $item->badge,
                    'date' => $item->published_at,
                ],
                'kategori-faq' => [
                    'primary' => $item->name,
                    'secondary' => $item->description,
                    'badge' => $item->faqs()->count().' FAQ',
                    'date' => $item->updated_at,
                ],
                'faq' => [
                    'primary' => $item->question,
                    'secondary' => $item->category?->name ?? 'Tanpa kategori',
                    'badge' => $item->is_published ? 'Terbit' : 'Draf',
                    'date' => $item->updated_at,
                ],
                'program-studi' => [
                    'primary' => $item->name,
                    'secondary' => $item->description,
                    'badge' => $item->degree,
                    'date' => $item->updated_at,
                ],
                'fasilitas' => [
                    'primary' => $item->name,
                    'secondary' => $item->description,
                    'badge' => 'Fasilitas',
                    'date' => $item->updated_at,
                ],
            };
        });
    }

    private function formValues(string $resource, $item): array
    {
        $def = $this->definition($resource);
        $values = [];

        foreach ($def['fields'] as $field) {
            $name = $field['name'];

            if ($field['type'] === 'image') {
                continue;
            }

            if ($item) {
                $value = $item->{$name};

                if (in_array($name, ['curriculum', 'career', 'features'], true)) {
                    $value = is_array($value) ? implode("\n", $value) : '';
                } elseif ($name === 'body' && is_array($value)) {
                    $value = $this->blocksToText($value);
                } elseif ($name === 'published_at' && $value) {
                    $value = $value->format('Y-m-d');
                } elseif ($name === 'is_published') {
                    $value = $value ? '1' : '0';
                }
            } else {
                $value = $field['default'] ?? ($name === 'published_at' ? now()->format('Y-m-d') : '');
            }

            $values[$name] = old($name, $value);
        }

        return $values;
    }

    private function transform(string $resource, array $validated, Request $request, $item): array
    {
        $data = $validated;

        unset($data['image']);

        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        if (array_key_exists('body', $data)) {
            $data['body'] = $this->textToBlocks((string) $data['body']);
        }

        foreach (['curriculum', 'career', 'features'] as $listField) {
            if (array_key_exists($listField, $data)) {
                $data[$listField] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $data[$listField]) ?: [])));
            }
        }

        if ($resource === 'berita' || $resource === 'pengumuman') {
            if (blank($data['published_at'] ?? null)) {
                $data['published_at'] = $item?->published_at ?? now();
            }
        }

        if ($resource === 'berita') {
            $data['user_id'] = $item?->user_id ?? $request->user()->id;
            $data['category'] = $data['category'] ?: 'Akademik';
            $data['read_minutes'] = $data['read_minutes'] ?? 3;
        }

        if ($resource === 'pengumuman') {
            $data['user_id'] = $item?->user_id ?? $request->user()->id;
        }

        if ($resource === 'kategori-faq') {
            $data['sort_order'] = $data['sort_order'] ?? 0;
        }

        if ($request->hasFile('image')) {
            if ($item?->image_path && ! str_starts_with($item->image_path, 'images/')) {
                $this->deleteImage($item->image_path);
            }

            $data['image_path'] = Media::store($request->file('image'), 'uploads/'.$resource);
        }

        return $data;
    }

    private function textToBlocks(string $text): array
    {
        $blocks = [];

        foreach (preg_split('/\R{2,}/', trim($text)) ?: [] as $part) {
            $part = trim($part);

            if ($part === '') {
                continue;
            }

            if (str_starts_with($part, '## ')) {
                $blocks[] = ['type' => 'h2', 'text' => trim(substr($part, 3))];
            } elseif (str_starts_with($part, '> ')) {
                $blocks[] = ['type' => 'quote', 'text' => trim(substr($part, 2))];
            } else {
                $blocks[] = ['type' => 'p', 'text' => str_replace("\n", ' ', $part)];
            }
        }

        return $blocks ?: [['type' => 'p', 'text' => $text]];
    }

    private function blocksToText(array $blocks): string
    {
        return collect($blocks)->map(function (array $block): string {
            $text = $block['text'] ?? '';

            return match ($block['type'] ?? 'p') {
                'h2' => '## '.$text,
                'quote' => '> '.$text,
                default => $text,
            };
        })->implode("\n\n");
    }

    private function imageUrl($item): ?string
    {
        return $item && ! empty($item->image_path) ? $item->image_path : null;
    }

    private function deleteImage(?string $path): void
    {
        if (blank($path) || str_starts_with($path, 'images/')) {
            return;
        }

        Storage::disk(Media::disk())->delete($path);
    }
}
