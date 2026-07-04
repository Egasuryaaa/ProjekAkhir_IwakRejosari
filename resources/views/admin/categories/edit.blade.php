@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors group">
            <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mr-3 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/50 transition-colors">
                <i class="fas fa-arrow-left text-slate-400 group-hover:text-blue-600 dark:text-slate-500 dark:group-hover:text-blue-400 transition-transform group-hover:-translate-x-1"></i>
            </div>
            Kembali ke Daftar Kategori
        </a>
    </div>

    <!-- Form Card -->
    <div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
        <div class="p-6 border-b border-slate-100/60 dark:border-slate-700/50 bg-gradient-to-r from-sky-50/50 to-blue-50/50 dark:from-sky-900/10 dark:to-blue-900/10">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-sky-500 to-blue-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-sky-500/30">
                    <i class="fas fa-edit text-white text-lg"></i>
                </div>
                <div>
                    <h3 class="text-xl font-extrabold text-slate-800 dark:text-slate-100">Edit Kategori</h3>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1">{{ $category->nama }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label for="nama" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $category->nama) }}" required
                       class="w-full px-4 py-3 bg-slate-50/50 dark:bg-slate-900/50 border-2 border-slate-200/60 dark:border-slate-700 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 text-sm font-semibold text-slate-700 dark:text-slate-200 transition-all outline-none @error('nama') border-red-500 dark:border-red-500 @enderror"
                       placeholder="Contoh: Ikan Air Tawar">
                @error('nama')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center font-medium">
                        <i class="fas fa-exclamation-circle mr-1.5"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Category Stats -->
            <div class="p-5 bg-slate-50/50 dark:bg-slate-900/50 rounded-2xl border border-slate-200/60 dark:border-slate-700/50">
                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-300 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                    Informasi Kategori
                </h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/70 dark:bg-slate-800/70 p-4 rounded-xl border border-white/60 dark:border-slate-700/50 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Jumlah Produk</p>
                        <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $category->products_count ?? $category->products->count() }}</p>
                    </div>
                    <div class="bg-white/70 dark:bg-slate-800/70 p-4 rounded-xl border border-white/60 dark:border-slate-700/50 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Dibuat pada</p>
                        <p class="text-xl font-extrabold text-slate-800 dark:text-slate-100">{{ $category->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-center justify-end space-x-3 pt-6 border-t border-slate-100/60 dark:border-slate-700/50">
                <a href="{{ route('admin.categories.index') }}"
                   class="px-6 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700/50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl font-bold transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 transition-all inline-flex items-center">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
