@extends('layouts.app')

@section('title', 'Data Anggota - KoperasiKu')

@section('content')
<!-- Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-3xl font-bold text-main-text">Data Anggota</h1>
        <p class="text-sm text-secondary-text mt-1">Kelola data anggota koperasi</p>
    </div>
    <a href="{{ route('anggota.create') }}" class="inline-flex items-center gap-2 px-4 h-10 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary/90 transition-all">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        <span>Tambah Anggota</span>
    </a>
</div>

<!-- Search & Filter -->
<div class="bg-surface rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('anggota.index') }}" class="flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-secondary-text text-[20px]">search</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIK, atau ID anggota..." class="w-full h-10 pl-10 pr-3 bg-background rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all">
            </div>
        </div>
        <select name="status" class="h-10 px-3 bg-background rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/40">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
        <button type="submit" class="px-4 h-10 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-primary/90 transition-all">
            Filter
        </button>
        @if(request('search') || request('status'))
        <a href="{{ route('anggota.index') }}" class="px-4 h-10 bg-surface border border-border text-main-text rounded-lg text-sm font-semibold hover:bg-background transition-all flex items-center">
            Reset
        </a>
        @endif
    </form>
</div>

<!-- Data Table -->
@if($anggota->count() > 0)
<div x-data="{ deleteOpen: false, deleteId: null }"
     x-effect="deleteOpen && $nextTick(() => $refs.cancelDelete?.focus())">
<div class="bg-surface rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-background border-b border-border">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">NIK</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">Jenis Kelamin</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-text uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($anggota as $item)
                <tr class="hover:bg-background transition-colors">
                    <td class="px-6 py-4 text-sm text-main-text font-medium">{{ $item->id_anggota }}</td>
                    <td class="px-6 py-4 text-sm text-main-text">{{ $item->nama }}</td>
                    <td class="px-6 py-4 text-sm text-secondary-text">{{ $item->nik }}</td>
                    <td class="px-6 py-4 text-sm text-secondary-text">{{ $item->telepon }}</td>
                    <td class="px-6 py-4 text-sm text-secondary-text">{{ $item->jenis_kelamin }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $item->status == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('anggota.show', $item->id_anggota) }}" class="p-1.5 hover:bg-background rounded-lg transition-colors" title="Detail">
                                <span class="material-symbols-outlined text-[18px] text-info">visibility</span>
                            </a>
                            <a href="{{ route('anggota.edit', $item->id_anggota) }}" class="p-1.5 hover:bg-background rounded-lg transition-colors" title="Edit">
                                <span class="material-symbols-outlined text-[18px] text-warning">edit</span>
                            </a>
                            <button type="button" @click="deleteId = {{ $item->id_anggota }}; deleteOpen = true" class="p-1.5 hover:bg-background rounded-lg transition-colors" title="Hapus" aria-label="Hapus anggota {{ $item->nama }}">
                                <span class="material-symbols-outlined text-[18px] text-danger">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-border">
        {{ $anggota->links() }}
    </div>
</div>

<!-- Modal Hapus Anggota -->
<div x-cloak
     x-show="deleteOpen"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="deleteOpen = false"
     @click.self="deleteOpen = false"
     class="fixed inset-0 z-50 flex items-center justify-center bg-main-text/50 p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="delete-member-title"
     aria-describedby="delete-member-description">
    <div x-show="deleteOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="w-full max-w-md rounded-xl bg-surface p-6 shadow-xl">
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-danger">
                <span class="material-symbols-outlined text-[24px]">delete</span>
            </div>
            <div class="min-w-0 flex-1">
                <h3 id="delete-member-title" class="text-lg font-semibold text-main-text">Hapus Anggota?</h3>
                <p id="delete-member-description" class="mt-2 text-sm text-secondary-text">
                    Anggota dengan ID <strong x-text="deleteId"></strong> akan dihapus permanen. Anggota yang memiliki histori simpanan atau pinjaman tidak dapat dihapus; ubah statusnya menjadi Tidak Aktif.
                </p>
            </div>
            <button type="button" @click="deleteOpen = false" class="-mr-2 -mt-2 rounded-lg p-2 text-secondary-text hover:bg-background" aria-label="Tutup dialog">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <form method="POST" :action="'{{ url('/anggota') }}/' + deleteId" @submit="deleteOpen = false" class="mt-6">
            @csrf
            @method('DELETE')
            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <button type="button" x-ref="cancelDelete" @click="deleteOpen = false" class="h-11 flex-1 rounded-lg border border-border bg-surface text-sm font-semibold text-main-text transition-all hover:bg-background focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/40 focus-visible:ring-offset-2">
                    Batal
                </button>
                <button type="submit" class="h-11 flex-1 rounded-lg bg-danger text-sm font-semibold text-white transition-all hover:bg-danger/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-danger/40 focus-visible:ring-offset-2">
                    Hapus
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@else
<!-- Empty State -->
<div class="bg-surface rounded-xl shadow-sm p-12 text-center">
    <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-primary-light flex items-center justify-center">
        <span class="material-symbols-outlined text-[48px] text-primary">group</span>
    </div>
    <h3 class="text-xl font-semibold text-main-text mb-2">Belum Ada Data Anggota</h3>
    <p class="text-sm text-secondary-text mb-6">Mulai tambahkan anggota koperasi untuk mengelola data simpan pinjam</p>
    <a href="{{ route('anggota.create') }}" class="inline-flex items-center gap-2 px-6 h-11 rounded-lg bg-primary text-white text-sm font-semibold shadow-sm hover:bg-primary/90 transition-all">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        <span>Tambah Anggota Pertama</span>
    </a>
</div>
@endif
@endsection
