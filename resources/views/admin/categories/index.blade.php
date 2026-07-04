@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kategori')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent tracking-tight">Daftar Kategori</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1.5 font-medium flex items-center">
            <span class="w-2 h-2 rounded-full bg-amber-500 mr-2"></span>
            Kelola kategori produk ikan
        </p>
    </div>
    <a href="{{ route('admin.categories.create') }}"
       class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-2xl font-bold shadow-lg shadow-amber-500/30 hover:shadow-amber-500/50 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fas fa-plus mr-2.5"></i>
        Tambah Kategori
    </a>
</div>

<!-- Stats Card -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-5 shadow-card border border-white/60 dark:border-slate-700/50 group hover:-translate-y-1 transition duration-300 flex items-center relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-amber-500/30">
            <i class="fas fa-tags text-white"></i>
        </div>
        <div class="relative z-10">
            <p class="text-3xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $categories->total() }}</p>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Kategori</p>
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card p-4 mb-8 bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
    <form method="GET" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-1 relative group">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 dark:text-slate-500 group-focus-within:text-blue-500 transition-colors"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama kategori (Tekan Enter)..."
                   onkeydown="if(event.key === 'Enter') this.form.submit()"
                   class="w-full pr-4 py-3 bg-slate-50/50 dark:bg-slate-900/50 border-2 border-slate-200/60 dark:border-slate-700 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm font-semibold text-slate-700 dark:text-slate-200 transition-all outline-none"
                   style="padding-left: 3.25rem !important;">
        </div>
        @if(request('search'))
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 bg-red-50 hover:bg-red-100 dark:bg-red-500/10 dark:hover:bg-red-500/20 text-red-600 dark:text-red-400 rounded-2xl font-bold transition-all flex items-center justify-center">
                <i class="fas fa-times mr-2"></i>Reset
            </a>
        @endif
    </form>
</div>

<!-- Categories Table -->
<div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100/60 dark:border-slate-700/50">
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jumlah Produk</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                @forelse($categories as $index => $category)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-slate-500 dark:text-slate-400 text-sm font-semibold">{{ $categories->firstItem() + $index }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/40 dark:to-orange-900/40 border border-amber-200 dark:border-amber-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                                    <i class="fas fa-tag text-amber-600 dark:text-amber-400"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $category->nama }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-sky-100 text-sky-700 dark:bg-sky-500/10 dark:text-sky-400 border border-sky-200 dark:border-sky-500/20">
                                <i class="fas fa-fish mr-1.5"></i>
                                {{ $category->products_count ?? 0 }} Produk
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="w-8 h-8 flex items-center justify-center text-sky-600 dark:text-sky-400 hover:bg-sky-50 dark:hover:bg-sky-500/10 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      @submit.prevent="showConfirm('Hapus Kategori', 'Yakin ingin menghapus kategori {{ $category->nama }}? Data yang sudah dihapus tidak bisa dikembalikan.', $el)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4 border border-slate-100 dark:border-slate-700">
                                    <i class="fas fa-folder-open text-slate-400 dark:text-slate-500 text-3xl"></i>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300 font-bold">Belum ada kategori</p>
                                <p class="text-slate-400 dark:text-slate-500 text-sm mt-1">Klik tombol "Tambah Kategori" untuk menambahkan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-slate-100/60 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/50">
            {{ $categories->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
