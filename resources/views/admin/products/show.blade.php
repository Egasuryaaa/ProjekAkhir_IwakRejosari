@extends('admin.layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 overflow-hidden">
        <div class="p-6 border-b border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Produk
            </a>

            <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center justify-center px-4 py-2 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white rounded-xl font-bold shadow-md shadow-sky-500/20 hover:shadow-sky-500/40 hover:-translate-y-0.5 transition-all duration-300">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-1" x-data="{ activeImage: 0 }">
                @php $imageUrls = $product->image_urls ?? []; @endphp
                @if(count($imageUrls) > 0)
                    <!-- Main Image -->
                    <div class="mb-3">
                        @foreach($imageUrls as $i => $url)
                            <img x-show="activeImage === {{ $i }}" src="{{ $url }}"
                                 alt="{{ $product->nama }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}';"
                                 class="w-full aspect-square object-cover rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100">
                        @endforeach
                    </div>
                    <!-- Thumbnails -->
                    @if(count($imageUrls) > 1)
                        <div class="grid grid-cols-5 gap-2">
                            @foreach($imageUrls as $i => $url)
                                <button @click="activeImage = {{ $i }}" type="button"
                                        class="rounded-xl overflow-hidden border-2 transition aspect-square focus:outline-none"
                                        :class="activeImage === {{ $i }} ? 'border-emerald-500 ring-2 ring-emerald-200 dark:ring-emerald-900/50' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600'">
                                    <img src="{{ $url }}" alt="Thumb {{ $i+1 }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}';"
                                         class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full aspect-square rounded-2xl bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-900/30 dark:to-teal-900/30 border border-emerald-200 dark:border-emerald-800/50 flex items-center justify-center text-emerald-500 dark:text-emerald-400 shadow-sm">
                        <i class="fas fa-image text-5xl opacity-50"></i>
                    </div>
                @endif
            </div>

            <div class="md:col-span-2 space-y-6">
                <div>
                    <h3 class="text-3xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $product->nama }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 font-medium mt-1">{{ $product->category->nama ?? '-' }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 bg-slate-50/50 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-700/50 rounded-2xl">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Penjual</p>
                        <p class="font-bold text-slate-800 dark:text-slate-200 flex items-center">
                            <i class="fas fa-store text-slate-400 dark:text-slate-500 mr-2"></i>{{ $product->penjual->name ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Habitat Ikan</p>
                        <p class="font-bold text-slate-800 dark:text-slate-200 flex items-center">
                            <i class="fas fa-water text-slate-400 dark:text-slate-500 mr-2"></i>{{ $product->jenis_ikan ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Harga</p>
                        <p class="font-extrabold text-emerald-600 dark:text-emerald-400 text-lg">Rp {{ number_format((float) $product->harga, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Stok & Berat</p>
                        <p class="font-bold text-slate-800 dark:text-slate-200">
                            <span class="{{ $product->stok < 10 ? 'text-red-500 dark:text-red-400' : '' }}">{{ $product->stok }} Tersedia</span> 
                            <span class="text-slate-400 dark:text-slate-500 mx-2">•</span> 
                            {{ $product->berat ?? 0 }} kg
                        </p>
                    </div>
                    <div class="col-span-full pt-3 mt-1 border-t border-slate-200/60 dark:border-slate-700/60">
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Status</p>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold tracking-wide {{ $product->status === 'aktif' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $product->status === 'aktif' ? 'bg-emerald-500 dark:bg-emerald-400' : 'bg-slate-400 dark:bg-slate-500' }} mr-2"></span>
                            {{ ucfirst($product->status) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Deskripsi</p>
                    <div class="text-slate-700 dark:text-slate-300 leading-relaxed text-sm bg-white dark:bg-slate-800/80 p-5 rounded-2xl border border-slate-100 dark:border-slate-700/50 shadow-sm whitespace-pre-wrap">{{ $product->deskripsi ?: '-' }}</div>
                </div>

                <div>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-3">Varian Produk</p>
                    @if($product->variants->isEmpty())
                        <div class="bg-slate-50 dark:bg-slate-800/30 border border-slate-100 dark:border-slate-700/50 rounded-2xl p-4 text-center">
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Produk ini tidak memiliki varian.</p>
                        </div>
                    @else
                        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs uppercase font-bold tracking-wider">
                                    <tr>
                                        <th class="px-4 py-3">Nama Varian</th>
                                        <th class="px-4 py-3 text-right">Harga</th>
                                        <th class="px-4 py-3 text-right">Stok</th>
                                        <th class="px-4 py-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 bg-white dark:bg-slate-800/80">
                                    @foreach($product->variants as $variant)
                                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                            <td class="px-4 py-3 font-bold text-slate-800 dark:text-slate-200">{{ ucfirst($variant->nama) }}</td>
                                            <td class="px-4 py-3 text-right font-medium text-emerald-600 dark:text-emerald-400">Rp {{ number_format((float) $variant->harga, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-right font-medium text-slate-700 dark:text-slate-300 {{ $variant->stok < 10 ? 'text-red-500 dark:text-red-400' : '' }}">{{ $variant->stok }}</td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wide {{ $variant->aktif ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">
                                                    {{ $variant->aktif ? 'Aktif' : 'Nonaktif' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
