<x-layouts.admin title="Dashboard Admin" subtitle="Pantau ringkasan portal dan kelola konten Pusat Bantuan.">
    <div class="flex items-center justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-title-lg text-light-primary">Ringkasan &amp; FAQ</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Data terkini dari database portal.</p>
        </div>
        <a href="{{ route('admin.konten.create', ['resource' => 'faq']) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-10 rounded bg-light-primary text-light-on-primary font-body text-label-md lg:text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah FAQ</span>
        </a>
    </div>

    <section aria-label="Ringkasan jumlah data" class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Total FAQ</h3>
                <span class="material-symbols-outlined text-light-primary text-headline-sm" aria-hidden="true">quiz</span>
            </header>
            <p class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary tabular-nums">{{ $counts['faqs'] }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $counts['categories'] }} kategori</p>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Berita</h3>
                <span class="material-symbols-outlined text-light-primary text-headline-sm" aria-hidden="true">article</span>
            </header>
            <p class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary tabular-nums">{{ $counts['news'] }}</p>
            <a href="{{ route('admin.konten.index', ['resource' => 'berita']) }}" class="font-body text-body-sm text-light-primary hover:underline w-fit">Kelola berita</a>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Pengumuman</h3>
                <span class="material-symbols-outlined text-light-secondary text-headline-sm" aria-hidden="true">campaign</span>
            </header>
            <p class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary tabular-nums">{{ $counts['announcements'] }}</p>
            <a href="{{ route('admin.konten.index', ['resource' => 'pengumuman']) }}" class="font-body text-body-sm text-light-primary hover:underline w-fit">Kelola pengumuman</a>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
            <header class="flex items-center justify-between gap-gutter-sm">
                <h3 class="font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Program Studi</h3>
                <span class="material-symbols-outlined text-light-primary text-headline-sm" aria-hidden="true">menu_book</span>
            </header>
            <p class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary tabular-nums">{{ $counts['study_programs'] }}</p>
            <a href="{{ route('admin.master.index', ['resource' => 'program-studi']) }}" class="font-body text-body-sm text-light-primary hover:underline w-fit">Kelola program studi</a>
        </article>
    </section>

    <section class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Pertanyaan FAQ</h2>
            <a href="{{ route('admin.konten.index', ['resource' => 'faq']) }}" class="font-body text-label-md text-light-primary hover:underline">Lihat semua</a>
        </div>

        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse table-fixed">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Pertanyaan &amp; Kategori</th>
                        <th scope="col" class="hidden lg:table-cell px-gutter-lg py-gutter-md font-body text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm w-24 lg:w-auto text-right font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($recentFaqs as $faq)
                        <tr>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-body text-body-sm lg:text-body-md text-light-on-surface">{{ $faq->question }}</span>
                                    <span class="w-fit px-gutter-sm py-gutter-xs rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-body text-label-sm">{{ $faq->category?->name }}</span>
                                </div>
                            </td>
                            <td class="hidden lg:table-cell px-gutter-lg py-gutter-md">
                                <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full font-body text-label-sm {{ $faq->is_published ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">{{ $faq->is_published ? 'Terbit' : 'Draf' }}</span>
                            </td>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md text-right align-top">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.konten.edit', ['resource' => 'faq', 'item' => $faq->id]) }}" aria-label="Ubah FAQ" class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.konten.destroy', ['resource' => 'faq', 'item' => $faq->id]) }}" x-on:submit="if (!confirm('Hapus FAQ ini?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus FAQ" class="inline-flex items-center justify-center w-8 h-8 rounded bg-light-error-container text-light-on-error-container cursor-pointer">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-gutter-lg py-gutter-lg text-center font-body text-body-sm text-light-on-surface-variant">Belum ada FAQ.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
