@extends('admin.layouts.app')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl">
    <!-- Back Link -->
    <div class="mb-6">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-400 hover:text-slate-600 transition group">
            <div class="w-8 h-8 bg-white rounded-xl flex items-center justify-center mr-2 shadow-sm border border-slate-100 group-hover:border-slate-200 transition">
                <i class="fas fa-arrow-left text-xs"></i>
            </div>
            Kembali ke Daftar Pesanan
        </a>
    </div>

    <!-- Order Header -->
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $order->nomor_pesanan }}</h2>
                <p class="text-slate-500 dark:text-slate-400 mt-1.5 text-sm font-semibold">{{ $order->created_at->format('d F Y, H:i') }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex flex-wrap gap-3">
                <span class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl border
                    @if($order->status == 'selesai') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                    @elseif($order->status == 'dibatalkan') bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                    @elseif($order->status == 'dibayar') bg-blue-100 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20
                    @else bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-500/10 dark:text-slate-400 dark:border-slate-500/20
                    @endif">
                    <i class="fas fa-box mr-2"></i> {{ ucfirst($order->status) }}
                </span>
                <span class="inline-flex items-center px-4 py-2 text-xs font-bold rounded-xl border
                    @if($order->status_pembayaran == 'dibayar') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                    @elseif($order->status_pembayaran == 'gagal' || $order->status_pembayaran == 'dibatalkan') bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                    @else bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20
                    @endif">
                    <i class="fas fa-credit-card mr-2"></i> {{ ucfirst($order->status_pembayaran) }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Customer Info -->
        <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-all"></div>
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 mb-5 flex items-center relative z-10">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200 dark:border-blue-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                    <i class="fas fa-user text-blue-600 dark:text-blue-400 text-sm"></i>
                </div>
                Informasi Pembeli
            </h3>
            <div class="space-y-4 ml-[52px] relative z-10">
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Nama</p>
                    <p class="font-bold text-slate-700 dark:text-slate-200 text-sm">{{ $order->user->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Email</p>
                    <p class="text-slate-600 dark:text-slate-300 font-medium text-sm">{{ $order->user->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Telepon</p>
                    <p class="text-slate-600 dark:text-slate-300 font-medium text-sm">{{ $order->user->phone ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:bg-emerald-500/10 transition-all"></div>
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 mb-5 flex items-center relative z-10">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-green-100 dark:from-emerald-900/40 dark:to-green-900/40 border border-emerald-200 dark:border-emerald-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                    <i class="fas fa-map-marker-alt text-emerald-600 dark:text-emerald-400 text-sm"></i>
                </div>
                Alamat Pengiriman
            </h3>
            @if($order->address)
                <div class="space-y-4 ml-[52px] relative z-10">
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Penerima</p>
                        <p class="font-bold text-slate-700 dark:text-slate-200 text-sm">{{ $order->address->nama_penerima }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Telepon</p>
                        <p class="text-slate-600 dark:text-slate-300 font-medium text-sm">{{ $order->address->telepon }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">Alamat Lengkap</p>
                        <p class="text-slate-600 dark:text-slate-300 font-medium text-sm leading-relaxed">
                            {{ $order->address->alamat_lengkap }}<br>
                            {{ $order->address->kecamatan }}, {{ $order->address->kota }}<br>
                            {{ $order->address->provinsi }} {{ $order->address->kode_pos }}
                        </p>
                    </div>
                </div>
            @else
                <div class="ml-[52px] h-20 flex items-center">
                    <p class="text-slate-400 dark:text-slate-500 text-sm font-semibold italic">Alamat tidak tersedia</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Update Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Update Order Status -->
        <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/5 rounded-full blur-2xl group-hover:bg-orange-500/10 transition-all"></div>
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 mb-5 flex items-center relative z-10">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-100 to-amber-100 dark:from-orange-900/40 dark:to-amber-900/40 border border-orange-200 dark:border-orange-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                    <i class="fas fa-edit text-orange-600 dark:text-orange-400 text-sm"></i>
                </div>
                Update Status Pesanan
            </h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="relative z-10">
                @csrf
                @method('PATCH')
                <div class="flex space-x-3 ml-[52px]">
                    <select name="status" class="flex-1 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/50 border-2 border-slate-200/60 dark:border-slate-700 rounded-xl text-sm font-bold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white dark:focus:bg-slate-800 transition-all outline-none appearance-none cursor-pointer">
                        <option value="menunggu" {{ $order->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dibayar" {{ $order->status == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="px-5 py-3 bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white rounded-xl hover:-translate-y-0.5 shadow-lg shadow-orange-500/30 transition-all font-bold text-sm flex items-center justify-center">
                        <i class="fas fa-save"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Payment Status -->
        <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/5 rounded-full blur-2xl group-hover:bg-purple-500/10 transition-all"></div>
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 mb-5 flex items-center relative z-10">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-fuchsia-100 dark:from-purple-900/40 dark:to-fuchsia-900/40 border border-purple-200 dark:border-purple-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                    <i class="fas fa-credit-card text-purple-600 dark:text-purple-400 text-sm"></i>
                </div>
                Update Status Pembayaran
            </h3>
            <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="relative z-10">
                @csrf
                @method('PATCH')
                <div class="flex space-x-3 ml-[52px]">
                    <select name="status_pembayaran" class="flex-1 px-4 py-3 bg-slate-50/50 dark:bg-slate-900/50 border-2 border-slate-200/60 dark:border-slate-700 rounded-xl text-sm font-bold text-slate-700 dark:text-slate-200 focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 focus:bg-white dark:focus:bg-slate-800 transition-all outline-none appearance-none cursor-pointer">
                        <option value="menunggu" {{ $order->status_pembayaran == 'menunggu' ? 'selected' : '' }}>Menunggu (Pending)</option>
                        <option value="menunggu_verifikasi" {{ $order->status_pembayaran == 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="dibayar" {{ $order->status_pembayaran == 'dibayar' ? 'selected' : '' }}>Dibayar (Paid)</option>
                        <option value="dibatalkan" {{ $order->status_pembayaran == 'dibatalkan' ? 'selected' : '' }}>Kadaluarsa/Dibatalkan</option>
                        <option value="gagal" {{ $order->status_pembayaran == 'gagal' ? 'selected' : '' }}>Gagal</option>
                    </select>
                    <button type="submit" class="px-5 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 text-white rounded-xl hover:-translate-y-0.5 shadow-lg shadow-purple-500/30 transition-all font-bold text-sm flex items-center justify-center">
                        <i class="fas fa-save"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Order Items -->
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 overflow-hidden mb-6">
        <div class="p-6 border-b border-slate-100/80 dark:border-slate-700/50">
            <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-sky-100 to-blue-100 dark:from-sky-900/40 dark:to-blue-900/40 border border-sky-200 dark:border-sky-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                    <i class="fas fa-shopping-bag text-sky-600 dark:text-sky-400 text-sm"></i>
                </div>
                Item Pesanan
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50">
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Produk</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Harga</th>
                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Jumlah</th>
                        <th class="px-6 py-4 text-right text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                    @foreach($order->orderItems as $item)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($item->product && $item->product->main_image_url)
                                        <img src="{{ $item->product->main_image_url }}" alt="{{ $item->nama_produk }}"
                                             class="w-12 h-12 rounded-xl object-cover border border-slate-100 dark:border-slate-700 shadow-sm">
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700 flex items-center justify-center shadow-sm">
                                            <i class="fas fa-fish text-slate-300 dark:text-slate-600 text-sm"></i>
                                        </div>
                                    @endif
                                    <div class="ml-4">
                                        <p class="font-extrabold text-slate-700 dark:text-slate-200 text-sm">{{ $item->nama_produk }}</p>
                                        @if($item->nama_varian)
                                            <p class="text-[11px] text-slate-500 font-bold mt-0.5">Varian: {{ $item->nama_varian }}</p>
                                        @endif
                                        <p class="text-xs text-indigo-600 dark:text-indigo-400 font-semibold mt-1 flex items-center">
                                            <i class="fas fa-store mr-1.5 opacity-70"></i>
                                            {{ $item->seller ? ($item->seller->nama_toko ?? $item->seller->name) : 'Toko Tidak Diketahui' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-600 dark:text-slate-300 text-sm">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-xl text-sm font-extrabold text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700">{{ $item->jumlah }}</span>
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-slate-800 dark:text-slate-100 text-sm">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl shadow-card border border-white/60 dark:border-slate-700/50 p-6">
        <h3 class="text-sm font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
            <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-teal-100 dark:from-emerald-900/40 dark:to-teal-900/40 border border-emerald-200 dark:border-emerald-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                <i class="fas fa-receipt text-emerald-600 dark:text-emerald-400 text-sm"></i>
            </div>
            Ringkasan Pembayaran
        </h3>
        <div class="space-y-4 ml-[52px] max-w-sm">
            <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-700/50 pb-3">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-bold">Subtotal</span>
                <span class="text-slate-700 dark:text-slate-200 text-sm font-extrabold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-700/50 pb-3">
                <span class="text-slate-500 dark:text-slate-400 text-sm font-bold">Biaya Kirim</span>
                <span class="text-slate-700 dark:text-slate-200 text-sm font-extrabold">Rp {{ number_format($order->biaya_kirim, 0, ',', '.') }}</span>
            </div>
            @if($order->pajak > 0)
                <div class="flex justify-between items-center border-b border-slate-100 dark:border-slate-700/50 pb-3">
                    <span class="text-slate-500 dark:text-slate-400 text-sm font-bold">Pajak</span>
                    <span class="text-slate-700 dark:text-slate-200 text-sm font-extrabold">Rp {{ number_format($order->pajak, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="pt-2">
                <div class="flex justify-between items-center">
                    <span class="text-slate-800 dark:text-slate-100 font-black text-lg">Total</span>
                    <span class="text-2xl font-black bg-gradient-to-r from-emerald-500 to-teal-600 dark:from-emerald-400 dark:to-teal-400 bg-clip-text text-transparent">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($order->catatan)
            <div class="mt-8 ml-[52px] p-5 bg-amber-50/50 dark:bg-amber-900/10 rounded-2xl border border-amber-100 dark:border-amber-700/30 shadow-sm relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400"></div>
                <p class="text-[11px] text-amber-600 dark:text-amber-500 font-extrabold uppercase tracking-widest mb-1.5 flex items-center">
                    <i class="fas fa-sticky-note mr-2"></i> Catatan Pembeli
                </p>
                <p class="text-slate-700 dark:text-slate-300 font-medium text-sm">{{ $order->catatan }}</p>
            </div>
        @endif
    </div>
</div>
@endsection

