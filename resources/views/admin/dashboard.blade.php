@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-8 relative overflow-visible">
    <!-- Subtle Background Blobs -->
    <div class="absolute -top-10 -left-10 w-40 h-40 bg-sky-400/10 dark:bg-sky-900/20 rounded-full mix-blend-multiply filter blur-[40px] opacity-70 animate-blob pointer-events-none"></div>
    
    <div class="relative z-10">
        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-800 dark:text-slate-100 mb-2 flex items-center flex-wrap gap-x-2">
            Selamat Datang, 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600">
                {{ auth()->user()->name ?? 'Admin' }}
            </span> 
            <span class="inline-block origin-[70%_70%] hover:animate-wave cursor-default text-3xl">👋</span>
        </h2>
        <p class="text-slate-500 dark:text-slate-400 text-base font-medium flex items-center">
            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2.5 animate-pulse"></span>
            Berikut ringkasan operasional IwakMart hari ini.
        </p>
    </div>
</div>

<!-- Action Required Alerts -->
@if(($stats['pending_withdrawals'] ?? 0) > 0 || ($stats['pending_role_requests'] ?? 0) > 0)
<div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-4">
    @if(($stats['pending_role_requests'] ?? 0) > 0)
    <div class="bg-gradient-to-r from-rose-500 to-pink-600 rounded-2xl p-4 shadow-lg shadow-rose-500/30 flex items-center justify-between text-white overflow-hidden relative group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute -right-4 -top-8 opacity-20 transform group-hover:scale-110 transition duration-500">
            <i class="fas fa-user-shield text-8xl"></i>
        </div>
        <div class="relative z-10 flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-inner">
                <i class="fas fa-user-plus text-xl text-white"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-lg">{{ $stats['pending_role_requests'] }} Pengajuan Role</h3>
                <p class="text-rose-100 text-xs font-medium">Menunggu persetujuan admin</p>
            </div>
        </div>
        <a href="{{ route('admin.role-requests.index') }}" class="relative z-10 bg-white text-rose-600 px-4 py-2 rounded-xl text-xs font-bold hover:bg-rose-50 transition shadow-sm flex items-center gap-2">
            Tinjau <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    @endif

    @if(($stats['pending_withdrawals'] ?? 0) > 0)
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-4 shadow-lg shadow-green-500/30 flex items-center justify-between text-white overflow-hidden relative group hover:-translate-y-1 transition-all duration-300">
        <div class="absolute -right-4 -top-8 opacity-20 transform group-hover:scale-110 transition duration-500">
            <i class="fas fa-money-bill-wave text-8xl"></i>
        </div>
        <div class="relative z-10 flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-inner">
                <i class="fas fa-hand-holding-usd text-xl text-white"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-lg">{{ $stats['pending_withdrawals'] }} Penarikan Dana</h3>
                <p class="text-green-100 text-xs font-medium">Menunggu pencairan dana</p>
            </div>
        </div>
        <a href="{{ route('admin.withdrawals.index') }}" class="relative z-10 bg-white text-green-600 px-4 py-2 rounded-xl text-xs font-bold hover:bg-green-50 transition shadow-sm flex items-center gap-2">
            Proses <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    @endif
</div>
@endif

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <!-- Total Users -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 card-hover border border-slate-100/60 dark:border-slate-700/50 shadow-card relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-violet-50 dark:bg-violet-900/20 rounded-full opacity-60 group-hover:opacity-100 transition duration-500"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pengguna</p>
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['total_users']) }}</p>
                <div class="flex items-center mt-2.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50">
                        <i class="fas fa-arrow-up mr-1 text-[8px]"></i>
                        {{ $stats['new_users_today'] }} hari ini
                    </span>
                </div>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-500/25">
                <i class="fas fa-users text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 card-hover border border-slate-100/60 dark:border-slate-700/50 shadow-card relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-emerald-50 dark:bg-emerald-900/20 rounded-full opacity-60 group-hover:opacity-100 transition duration-500"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Produk</p>
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['total_products']) }}</p>
                <div class="flex items-center mt-2.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50">
                        <i class="fas fa-fish mr-1 text-[8px]"></i>
                        Produk Ikan
                    </span>
                </div>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/25">
                <i class="fas fa-fish text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 card-hover border border-slate-100/60 dark:border-slate-700/50 shadow-card relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-50 dark:bg-amber-900/20 rounded-full opacity-60 group-hover:opacity-100 transition duration-500"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pesanan</p>
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 mt-1">{{ number_format($stats['total_orders']) }}</p>
                <div class="flex items-center mt-2.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800/50">
                        <i class="fas fa-clock mr-1 text-[8px]"></i>
                        {{ $stats['pending_orders'] }} menunggu
                    </span>
                </div>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-500/25">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 card-hover border border-slate-100/60 dark:border-slate-700/50 shadow-card relative overflow-hidden group">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-blue-50 dark:bg-blue-900/20 rounded-full opacity-60 group-hover:opacity-100 transition duration-500"></div>
        <div class="relative flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Pendapatan</p>
                <p class="text-xl font-extrabold text-slate-800 dark:text-slate-100 mt-1 whitespace-nowrap">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</p>
                <div class="flex items-center mt-2.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-bold bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-800/50">
                        <i class="fas fa-chart-line mr-1 text-[8px]"></i>
                        + Rp {{ number_format($stats['revenue_today'] ?? 0, 0, ',', '.') }} hari ini
                    </span>
                </div>
            </div>
            <div class="w-12 h-12 flex-shrink-0 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 ml-2">
                <i class="fas fa-wallet text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">
    <!-- Orders by Status -->
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden group">
        <div class="p-5 border-b border-slate-100/60 dark:border-slate-700/50 bg-gradient-to-r from-transparent to-blue-50/50 dark:to-blue-900/20">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mr-3.5 shadow-lg shadow-blue-500/30 group-hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-chart-pie text-white text-[15px]"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-[15px]">Pesanan berdasarkan Status</h3>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Distribusi status pesanan</p>
                </div>
            </div>
        </div>
        <div class="p-5">
            <canvas id="orderStatusChart" height="220"></canvas>
        </div>
    </div>

    <!-- Orders Chart -->
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden group">
        <div class="p-5 border-b border-slate-100/60 dark:border-slate-700/50 bg-gradient-to-r from-transparent to-emerald-50/50 dark:to-emerald-900/20">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl flex items-center justify-center mr-3.5 shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition-transform duration-300">
                    <i class="fas fa-chart-line text-white text-[15px]"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-[15px]">Pesanan 7 Hari Terakhir</h3>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Tren pesanan mingguan</p>
                </div>
            </div>
        </div>
        <div class="p-5">
            <canvas id="ordersChart" height="220"></canvas>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <!-- Recent Orders -->
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden group">
        <div class="p-5 border-b border-slate-100/60 dark:border-slate-700/50 bg-gradient-to-r from-transparent to-orange-50/50 dark:to-orange-900/20">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl flex items-center justify-center mr-3.5 shadow-lg shadow-orange-500/30 group-hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-shopping-bag text-white text-[15px]"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-[15px]">Pesanan Terbaru</h3>
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">5 pesanan terakhir</p>
                    </div>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-sky-500 hover:text-white hover:bg-sky-500 font-bold flex items-center px-3 py-1.5 rounded-lg border border-sky-100 hover:border-transparent dark:border-sky-900/50 transition-all duration-300">
                    Lihat Semua <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                </a>
            </div>
        </div>
        <div class="p-3">
            @if($recentOrders->count() > 0)
                <div class="space-y-2">
                    @foreach($recentOrders as $order)
                        <div class="flex items-center justify-between p-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-xl transition cursor-default">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 bg-slate-100 dark:bg-slate-700 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-receipt text-slate-400 text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 dark:text-slate-200 text-xs">{{ $order->nomor_pesanan }}</p>
                                    <p class="text-[11px] text-slate-400 font-medium">{{ $order->user->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-extrabold text-slate-800 dark:text-slate-100 text-xs">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                                <span class="inline-flex px-2 py-0.5 text-[10px] font-bold rounded-lg mt-0.5
                                    @if($order->status == 'selesai') bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400
                                    @elseif($order->status == 'dibatalkan') bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400
                                    @elseif($order->status == 'dibayar') bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400
                                    @else bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="w-14 h-14 bg-slate-100 dark:bg-slate-700 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shopping-bag text-slate-300 dark:text-slate-500 text-xl"></i>
                    </div>
                    <p class="text-slate-400 text-xs font-semibold">Belum ada pesanan</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Users -->
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden group">
        <div class="p-5 border-b border-slate-100/60 dark:border-slate-700/50 bg-gradient-to-r from-transparent to-violet-50/50 dark:to-violet-900/20">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl flex items-center justify-center mr-3.5 shadow-lg shadow-violet-500/30 group-hover:scale-105 transition-transform duration-300">
                        <i class="fas fa-user-plus text-white text-[15px]"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-[15px]">Pengguna Terbaru</h3>
                        <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">5 pengguna terakhir</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs text-sky-500 hover:text-white hover:bg-sky-500 font-bold flex items-center px-3 py-1.5 rounded-lg border border-sky-100 hover:border-transparent dark:border-sky-900/50 transition-all duration-300">
                    Lihat Semua <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                </a>
            </div>
        </div>
        <div class="p-3">
            @if($recentUsers->count() > 0)
                <div class="space-y-2">
                    @foreach($recentUsers as $user)
                        <div class="flex items-center justify-between p-3.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-xl transition cursor-default">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-600 flex items-center justify-center text-white font-bold text-xs shadow-md">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 dark:text-slate-200 text-xs">{{ $user->name }}</p>
                                    <p class="text-[11px] text-slate-400 font-medium">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div>
                                @foreach($user->roles as $role)
                                    <span class="inline-flex px-2 py-0.5 text-[10px] font-bold rounded-lg
                                        @if($role->name == 'admin') bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400
                                        @elseif($role->name == 'penjual_biasa') bg-emerald-50 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400
                                        @elseif($role->name == 'pengepul') bg-purple-50 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400
                                        @elseif($role->name == 'pemilik_tambak') bg-cyan-50 text-cyan-600 dark:bg-cyan-900/30 dark:text-cyan-400
                                        @else bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300
                                        @endif">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <div class="w-14 h-14 bg-slate-100 dark:bg-slate-700 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-slate-300 dark:text-slate-500 text-xl"></i>
                    </div>
                    <p class="text-slate-400 text-xs font-semibold">Belum ada pengguna</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Orders by Status Chart
    const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
    new Chart(orderStatusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($ordersByStatus)) !!},
            datasets: [{
                data: {!! json_encode(array_values($ordersByStatus)) !!},
                backgroundColor: ['#f59e0b','#3b82f6','#8b5cf6','#10b981','#ef4444'],
                borderWidth: 0,
                spacing: 3,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 16, usePointStyle: true, pointStyle: 'circle', font: { size: 11, weight: '600', family: "'Plus Jakarta Sans'" } }
                }
            }
        }
    });

    // Orders Chart
    const ordersCtx = document.getElementById('ordersChart').getContext('2d');
    new Chart(ordersCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($ordersByDay->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
            datasets: [{
                label: 'Pesanan',
                data: {!! json_encode($ordersByDay->pluck('count')) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9', drawBorder: false }, ticks: { stepSize: 1, font: { size: 11, family: "'Plus Jakarta Sans'" } } },
                x: { grid: { display: false }, ticks: { font: { size: 11, family: "'Plus Jakarta Sans'" } } }
            }
        }
    });
</script>
@endpush
