<x-layouts.admin title="Pengguna" subtitle="Kelola akun admin dan editor portal.">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-title-lg text-light-primary">Daftar Pengguna</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">Menampilkan {{ $items->count() }} dari {{ $items->total() }} akun.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-light-primary text-light-on-primary font-body text-label-md lg:text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-gutter-sm">
        <label class="relative flex items-center w-full sm:w-80">
            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-md pointer-events-none">search</span>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." aria-label="Cari pengguna" class="w-full min-h-10 pl-9 pr-gutter-md py-gutter-xs rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-sm focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
        </label>
        <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-10 rounded bg-light-surface-container-low border border-light-outline-variant text-light-primary font-body text-label-md hover:bg-light-tertiary-container cursor-pointer">Cari</button>
    </form>

    <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Nama</th>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Email</th>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Peran</th>
                        <th scope="col" class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md text-right font-body text-label-sm lg:text-label-md text-light-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($items as $user)
                        <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-body-sm lg:text-body-md text-light-on-surface">{{ $user->name }}</td>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md font-body text-body-sm lg:text-body-md text-light-on-surface-variant break-all">{{ $user->email }}</td>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md">
                                <span class="inline-flex px-gutter-sm py-gutter-xs rounded-full font-body text-label-sm {{ $user->role === 'admin' ? 'bg-success-container text-on-success-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }}">{{ ucfirst($user->role) }}</span>
                            </td>
                            <td class="px-gutter-sm lg:px-gutter-lg py-gutter-sm lg:py-gutter-md text-right">
                                <div class="inline-flex items-center gap-gutter-xs">
                                    <a href="{{ route('admin.users.edit', $user->id) }}" aria-label="Ubah pengguna" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant font-body text-label-md hover:bg-light-tertiary-container">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        <span class="hidden lg:inline">Ubah</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" x-on:submit="if (!confirm('Hapus akun {{ addslashes($user->name) }}?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus pengguna" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded bg-light-error-container text-light-on-error-container font-body text-label-md hover:bg-light-error hover:text-light-on-error cursor-pointer">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                            <span class="hidden lg:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-pagination :paginator="$items" />
</x-layouts.admin>
