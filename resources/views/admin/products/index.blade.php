@extends('admin.layouts.app')

@section('title', 'Kelola Produk')
@section('page-title', 'Produk')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent tracking-tight">Daftar Produk</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1.5 font-medium flex items-center">
            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span>
            Total {{ $products->total() }} produk tersedia
        </p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-2xl font-bold shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fas fa-plus mr-2.5"></i>
        Tambah Produk
    </a>
</div>

<!-- Search & Filter -->
<div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
    <!-- Subtle gradient background for the filter block -->
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/40 via-transparent to-teal-50/40 dark:from-emerald-900/10 dark:to-teal-900/10 pointer-events-none"></div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
        <div class="flex-1 relative group">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors z-10"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama produk atau habitat ikan..."
                   class="input-modern w-full pl-12 pr-4 py-3 text-sm">
        </div>
        
        <div class="w-full lg:w-48 relative group">
            <i class="fas fa-layer-group absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors z-10"></i>
            <select name="category" onchange="this.form.submit()" class="input-modern w-full pl-12 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>



        <div class="w-full lg:w-48 relative group">
            <i class="fas fa-box-open absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-emerald-500 transition-colors z-10"></i>
            <select name="status" onchange="this.form.submit()" class="input-modern w-full pl-12 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>
        
        <!-- Hidden submit button so pressing Enter in the search box still works natively -->
        <button type="submit" class="hidden">Filter</button>

        @if(request()->hasAny(['search', 'category', 'status']))
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
            </a>
        @endif
    </form>
</div>

<!-- Products Table -->
<div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-transparent to-slate-50/50 dark:to-slate-700/30 border-b border-slate-100/60 dark:border-slate-700/50">
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Habitat Ikan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($products->groupBy(fn($p) => $p->penjual ? $p->penjual->id : '0') as $sellerId => $sellerProducts)
                    @php
                        $firstProduct = $sellerProducts->first();
                        $hasSeller = $firstProduct && $firstProduct->penjual;
                    @endphp
                    <tr class="bg-slate-50/80 dark:bg-slate-800/80 border-t border-slate-100 dark:border-slate-700/50">
                        <td colspan="7" class="px-6 py-3">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-store mr-2.5 text-slate-400 dark:text-slate-500"></i>
                                <span class="font-bold text-slate-700 dark:text-slate-200">{{ $hasSeller ? $firstProduct->penjual->name : 'Tanpa Penjual' }}</span>
                                @if($hasSeller && $firstProduct->penjual->email)
                                    <span class="ml-3 px-2.5 py-0.5 rounded-full bg-slate-200/70 dark:bg-slate-700/70 text-slate-600 dark:text-slate-300 text-xs font-medium border border-slate-300/50 dark:border-slate-600/50 shadow-sm">
                                        <i class="fas fa-envelope mr-1.5 text-slate-400"></i>{{ $firstProduct->penjual->email }}
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @foreach($sellerProducts as $product)
                        <tr class="table-row-hover transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($product->main_image_url)
                                         <img src="{{ $product->main_image_url }}" alt="{{ $product->nama }}"
                                             onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}';"
                                             class="w-12 h-12 rounded-xl object-cover shadow-sm border border-slate-200 dark:border-slate-700">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-900/30 dark:to-teal-900/30 border border-emerald-200 dark:border-emerald-800/50 flex items-center justify-center">
                                            <i class="fas fa-fish text-emerald-500 dark:text-emerald-400 text-lg"></i>
                                        </div>
                                    @endif
                                    <div class="ml-3">
                                        <p class="font-semibold text-slate-800 dark:text-slate-200">{{ $product->nama }}</p>
                                        @if($product->variants->isNotEmpty())
                                            <p class="text-[11px] font-medium text-sky-600 dark:text-sky-400 mt-0.5">Varian: {{ $product->variants->pluck('nama')->map(fn($n) => ucfirst($n))->join(', ') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-slate-600 dark:text-slate-300 text-sm">{{ $product->category->nama ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-slate-600 dark:text-slate-300 text-sm">{{ $product->jenis_ikan }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wide {{ $product->stok < 10 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-800/50' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50' }}">
                                    {{ $product->stok }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wide {{ $product->status == 'aktif' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $product->status == 'aktif' ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-slate-400 dark:bg-slate-500' }} mr-1.5"></span>
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.products.show', $product) }}"
                                       class="p-2 text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-700 rounded-lg transition" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="p-2 text-sky-600 hover:bg-sky-50 dark:hover:bg-sky-900/30 rounded-lg transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          @submit.prevent="showConfirm('Hapus Produk', 'Yakin ingin menghapus produk ini? Data yang sudah dihapus tidak bisa dikembalikan.', $el)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4 border border-slate-200 dark:border-slate-700">
                                    <i class="fas fa-fish text-slate-400 dark:text-slate-500 text-3xl"></i>
                                </div>
                                <p class="text-slate-500 dark:text-slate-400 font-medium">Tidak ada produk ditemukan</p>
                                <p class="text-slate-400 dark:text-slate-500 text-sm mt-1">Coba ubah filter pencarian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="px-6 py-4 border-t border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 backdrop-blur-md">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
