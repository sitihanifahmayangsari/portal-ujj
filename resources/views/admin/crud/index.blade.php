<x-layouts.admin :title="$def['title']" :subtitle="'Kelola data '.$def['title'].' portal Universitas Nusantara Jarak Jauh.'">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar {{ $def['title'] }}</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Menampilkan {{ $items->count() }} dari {{ $items->total() }} data.</p>
        </div>
        <a href="{{ route($def['route'].'.create', ['resource' => $resource]) }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-light-primary text-light-on-primary font-body text-label-md lg:text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah {{ $def['singular'] }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route($def['route'].'.index', ['resource' => $resource]) }}" class="flex items-center gap-gutter-sm">
        <label class="relative flex items-center w-full sm:w-80">
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari {{ strtolower($def['title']) }}..." aria-label="Cari {{ $def['title'] }}" class="w-full min-h-10 pl-9 pr-gutter-md py-gutter-xs rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
        </label>
        <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary font-body text-label-md hover:bg-light-tertiary-container cursor-pointer">Cari</button>
    </form>

    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-label-sm lg:text-label-md text-light-on-surface-variant">{{ $def['singular'] }}</th>
                        <th scope="col" class="hidden md:table-cell px-gutter-lg py-gutter-md font-body text-label-md text-light-on-surface-variant">Keterangan</th>
                        <th scope="col" class="hidden lg:table-cell px-gutter-lg py-gutter-md font-body text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md text-right font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $index => $item)
                        @php($row = $rows[$index])
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md max-w-xs">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-body text-body-sm lg:text-body-md text-light-on-surface line-clamp-2">{{ $row['primary'] }}</span>
                                    <span class="md:hidden inline-flex w-fit px-gutter-sm py-gutter-xs rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-body text-label-sm">{{ $row['badge'] }}</span>
                                </div>
                            </td>
                            <td class="hidden md:table-cell px-gutter-lg py-gutter-md max-w-sm">
                                <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">{{ $row['secondary'] }}</p>
                            </td>
                            <td class="hidden lg:table-cell px-gutter-lg py-gutter-md">
                                <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full font-body text-label-sm {{ in_array($row['badge'], ['Terbit', 'Penting', 'Akreditasi Unggul', 'S1', 'S2'], true) ? 'bg-success-container text-on-success-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }}">{{ $row['badge'] }}</span>
                            </td>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route($def['route'].'.edit', ['resource' => $resource, 'item' => $item->id]) }}" aria-label="Ubah {{ $def['singular'] }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant font-body text-label-md hover:bg-light-tertiary-container">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        <span class="hidden lg:inline">Ubah</span>
                                    </a>
                                    <form method="POST" action="{{ route($def['route'].'.destroy', ['resource' => $resource, 'item' => $item->id]) }}" x-on:submit="if (!confirm('Hapus {{ addslashes($def['singular']) }} ini? Tindakan ini tidak dapat dibatalkan.')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $def['singular'] }}" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-body text-label-md hover:bg-light-error hover:text-light-on-error cursor-pointer">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            <span class="hidden lg:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada data {{ strtolower($def['title']) }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$items" />
</x-layouts.admin>
