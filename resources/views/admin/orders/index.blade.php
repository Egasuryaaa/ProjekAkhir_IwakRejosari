@extends('admin.layouts.app')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Pesanan')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent tracking-tight">Daftar Pesanan</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1.5 font-medium flex items-center">
            <span class="w-2 h-2 rounded-full bg-orange-500 mr-2"></span>
            Kelola transaksi dan pesanan pembeli
        </p>
    </div>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-5 shadow-card border border-white/60 dark:border-slate-700/50 group hover:-translate-y-1 transition duration-300 flex items-center relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/10 rounded-full blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
        <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-amber-500/30">
            <i class="fas fa-clock text-white"></i>
        </div>
        <div class="relative z-10">
            <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $orders->where('status', 'menunggu')->count() }}</p>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Menunggu</p>
        </div>
    </div>
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-5 shadow-card border border-white/60 dark:border-slate-700/50 group hover:-translate-y-1 transition duration-300 flex items-center relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-blue-500/30">
            <i class="fas fa-money-check text-white"></i>
        </div>
        <div class="relative z-10">
            <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $orders->where('status', 'dibayar')->count() }}</p>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Dibayar</p>
        </div>
    </div>
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-5 shadow-card border border-white/60 dark:border-slate-700/50 group hover:-translate-y-1 transition duration-300 flex items-center relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-all"></div>
        <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-emerald-500/30">
            <i class="fas fa-check-circle text-white"></i>
        </div>
        <div class="relative z-10">
            <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $orders->where('status', 'selesai')->count() }}</p>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Selesai</p>
        </div>
    </div>
    <div class="glass-panel bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl rounded-3xl p-5 shadow-card border border-white/60 dark:border-slate-700/50 group hover:-translate-y-1 transition duration-300 flex items-center relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-all"></div>
        <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center mr-4 shadow-lg shadow-red-500/30">
            <i class="fas fa-times-circle text-white"></i>
        </div>
        <div class="relative z-10">
            <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $orders->where('status', 'dibatalkan')->count() }}</p>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Dibatalkan</p>
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
    <!-- Subtle gradient background for the filter block -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/40 via-transparent to-purple-50/40 dark:from-blue-900/10 dark:to-purple-900/10 pointer-events-none"></div>
    
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
        <div class="flex-1 relative group">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nomor pesanan atau pembeli..."
                   class="input-modern w-full pl-12 pr-4 py-3 text-sm">
        </div>
        <div class="w-full lg:w-48 relative group">
            <select name="status" class="input-modern w-full px-4 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>
        <div class="w-full lg:w-48 relative group">
            <select name="payment_status" class="input-modern w-full px-4 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Pembayaran</option>
                @foreach($paymentStatuses as $ps)
                    <option value="{{ $ps }}" {{ request('payment_status') == $ps ? 'selected' : '' }}>
                        {{ ucfirst($ps) }}
                    </option>
                @endforeach
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>
        <div class="w-full lg:w-48 relative group">
            <select name="seller_id" class="input-modern w-full px-4 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Toko</option>
                @foreach($sellers as $seller)
                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                        {{ $seller->nama_toko ?? $seller->name }}
                    </option>
                @endforeach
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>
        <div class="w-full lg:w-48 relative group">
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="input-modern w-full px-4 py-3 text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-5 py-3 bg-slate-800 hover:bg-slate-900 dark:bg-blue-600 dark:hover:bg-blue-700 text-white rounded-2xl shadow-lg shadow-slate-800/20 dark:shadow-blue-900/20 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'payment_status', 'seller_id', 'date_from']))
                <a href="{{ route('admin.orders.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                    <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100/60 dark:border-slate-700/50">
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No. Pesanan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pembeli</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Toko / Penjual</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pembayaran</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                @forelse($orders as $order)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-orange-100 to-amber-100 dark:from-orange-900/40 dark:to-amber-900/40 border border-orange-200 dark:border-orange-700/50 rounded-xl flex items-center justify-center mr-3 shadow-sm">
                                    <i class="fas fa-receipt text-orange-600 dark:text-orange-400"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $order->nomor_pesanan }}</p>
                                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $order->orderItems->count() }} item</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-slate-800 dark:text-slate-200 font-bold">{{ $order->user->name ?? 'N/A' }}</p>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $order->user->email ?? '' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $orderSellers = $order->orderItems->map(function($item) {
                                    return $item->seller ? ($item->seller->nama_toko ?? $item->seller->name) : 'Tidak diketahui';
                                })->unique()->implode(', ');
                            @endphp
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $orderSellers ?: '-' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-extrabold text-slate-800 dark:text-slate-200">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border
                                @if($order->status == 'selesai') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                                @elseif($order->status == 'dibatalkan') bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                                @elseif($order->status == 'dibayar') bg-blue-100 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20
                                @else bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-500/10 dark:text-slate-400 dark:border-slate-500/20
                                @endif">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                    @if($order->status == 'selesai') bg-emerald-500
                                    @elseif($order->status == 'dibatalkan') bg-red-500
                                    @elseif($order->status == 'dibayar') bg-blue-500
                                    @else bg-slate-500
                                    @endif"></span>
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border
                                @if($order->status_pembayaran == 'dibayar') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                                @elseif($order->status_pembayaran == 'gagal') bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                                @else bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20
                                @endif">
                                {{ ucfirst($order->status_pembayaran) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 dark:text-slate-300 font-bold text-sm">{{ $order->created_at->format('d M Y') }}</span>
                            <p class="text-xs font-medium text-slate-400 dark:text-slate-500">{{ $order->created_at->format('H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="w-8 h-8 flex items-center justify-center text-sky-600 dark:text-sky-400 hover:bg-sky-50 dark:hover:bg-sky-500/10 rounded-lg transition" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4 border border-slate-100 dark:border-slate-700">
                                    <i class="fas fa-shopping-cart text-slate-400 dark:text-slate-500 text-3xl"></i>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300 font-bold">Tidak ada pesanan ditemukan</p>
                                <p class="text-slate-400 dark:text-slate-500 text-sm mt-1">Coba ubah filter pencarian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-slate-100/60 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/50">
            {{ $orders->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
