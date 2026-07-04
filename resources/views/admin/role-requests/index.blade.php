@extends('admin.layouts.app')

@section('title', 'Pengajuan Upgrade Role')
@section('page-title', 'Pengajuan Upgrade Role')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 pb-12">
    <!-- Header Panel -->
    <div class="glass-panel backdrop-blur-xl bg-gradient-to-br from-purple-600 to-fuchsia-700 dark:from-purple-900 dark:to-fuchsia-900 rounded-[2rem] p-8 shadow-lg shadow-purple-500/20 border border-white/20 relative overflow-hidden text-white">
        <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
            <i class="fas fa-id-card-alt text-9xl"></i>
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center shadow-inner flex-shrink-0">
                    <i class="fas fa-user-tag text-4xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black tracking-tight mb-1">Pengajuan Peran Pengguna</h1>
                    <p class="text-purple-100 font-medium">Tinjau dan verifikasi permintaan upgrade peran ke Penjual, Pengepul, atau Petani</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4">
                <div class="text-right">
                    <p class="text-purple-100 text-xs font-bold uppercase tracking-wider mb-0.5">Total Pengajuan</p>
                    <p class="text-2xl font-black">{{ $stats['total'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-chart-pie text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Menunggu -->
        <div class="glass-panel backdrop-blur-xl bg-amber-500/10 dark:bg-amber-500/5 border border-amber-500/20 rounded-[2rem] p-6 flex items-center gap-5 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-amber-500/20 rounded-full blur-2xl group-hover:bg-amber-500/30 transition-all duration-500"></div>
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-xs uppercase tracking-wider mb-1">Menunggu Tinjauan</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $stats['pending'] }}</h3>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="glass-panel backdrop-blur-xl bg-emerald-500/10 dark:bg-emerald-500/5 border border-emerald-500/20 rounded-[2rem] p-6 flex items-center gap-5 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-emerald-500/20 rounded-full blur-2xl group-hover:bg-emerald-500/30 transition-all duration-500"></div>
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-400 to-green-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30">
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-xs uppercase tracking-wider mb-1">Disetujui</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $stats['approved'] }}</h3>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="glass-panel backdrop-blur-xl bg-rose-500/10 dark:bg-rose-500/5 border border-rose-500/20 rounded-[2rem] p-6 flex items-center gap-5 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-rose-500/20 rounded-full blur-2xl group-hover:bg-rose-500/30 transition-all duration-500"></div>
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-400 to-red-500 flex items-center justify-center text-white shadow-lg shadow-rose-500/30">
                <i class="fas fa-times-circle text-2xl"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-xs uppercase tracking-wider mb-1">Ditolak</p>
                <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100">{{ $stats['rejected'] }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter & Content Area -->
    <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] shadow-sm overflow-hidden">
        
        <!-- Toolbar -->
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col xl:flex-row gap-4 justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3 w-full xl:w-auto">
                <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shadow-sm border border-purple-200 dark:border-purple-800/50">
                    <i class="fas fa-list-ul"></i>
                </div>
                <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-lg">Daftar Pemohon</h3>
            </div>

            <form action="{{ route('admin.role-requests.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 w-full xl:w-auto">
                <div class="relative min-w-[200px] flex-1">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama, NIK, email..."
                           class="input-modern w-full pl-11 pr-4 py-2.5 text-sm bg-white dark:bg-slate-900" onchange="this.form.submit()">
                </div>
                
                <div class="relative min-w-[160px]">
                    <i class="fas fa-layer-group absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <select name="role" class="input-modern w-full pl-11 pr-10 py-2.5 text-sm font-semibold appearance-none cursor-pointer bg-white dark:bg-slate-900" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="penjual_biasa" {{ request('role') == 'penjual_biasa' ? 'selected' : '' }}>Penjual Biasa</option>
                        <option value="pengepul" {{ request('role') == 'pengepul' ? 'selected' : '' }}>Pengepul</option>
                        <option value="pemilik_tambak" {{ request('role') == 'pemilik_tambak' ? 'selected' : '' }}>Pemilik Tambak</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none"></i>
                </div>

                <div class="relative min-w-[160px]">
                    <i class="fas fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <select name="status" class="input-modern w-full pl-11 pr-10 py-2.5 text-sm font-semibold appearance-none cursor-pointer bg-white dark:bg-slate-900" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none"></i>
                </div>
                
                <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl shadow-sm font-medium transition flex items-center justify-center">
                    <i class="fas fa-search"></i>
                </button>

                @if(request()->hasAny(['search', 'status', 'role']))
                    <a href="{{ route('admin.role-requests.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl transition-colors flex items-center justify-center tooltip" title="Reset Filter">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800">
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Pemohon</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Toko / Tambak</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Peran Diajukan</th>
                        <th class="px-6 py-4 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                    @forelse($requests as $req)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/20 transition-colors group">
                            <!-- Pemohon -->
                            <td class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-100 to-fuchsia-100 dark:from-purple-900 dark:to-fuchsia-900 flex items-center justify-center flex-shrink-0 border border-white dark:border-slate-700 shadow-sm mt-1">
                                        <span class="text-purple-600 dark:text-purple-400 font-black">{{ strtoupper(substr($req->user->name ?? '?', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200 text-sm mb-0.5">{{ $req->nama_lengkap }}</p>
                                        
                                        <div class="flex flex-col gap-1 mb-1">
                                            <div class="flex items-center text-[10px] font-medium text-slate-500">
                                                <i class="fas fa-envelope w-3.5 text-slate-400"></i>
                                                {{ $req->user->email ?? '-' }}
                                            </div>
                                            <div class="flex items-center text-[10px] font-medium text-slate-500">
                                                <i class="far fa-id-card w-3.5 text-slate-400"></i>
                                                NIK: {{ $req->nik ?? '-' }}
                                            </div>
                                        </div>
                                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1">Diajukan: {{ $req->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Toko -->
                            <td class="px-6 py-4">
                                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-3 border border-slate-100 dark:border-slate-700/50 inline-block min-w-[150px]">
                                    <div class="flex items-center gap-2 mb-1 border-b border-slate-200 dark:border-slate-700 pb-1.5">
                                        <i class="fas fa-store text-slate-400"></i>
                                        <p class="text-xs font-black text-slate-700 dark:text-slate-300">{{ $req->nama_toko ?? '-' }}</p>
                                    </div>
                                    <p class="text-[10px] font-medium text-slate-500 line-clamp-2" title="{{ $req->alamat_toko ?? '-' }}">{{ $req->alamat_toko ?? '-' }}</p>
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $roleName = $req->requested_role;
                                    $bgClass = 'bg-slate-100 text-slate-700 border-slate-200';
                                    $icon = 'fa-user';
                                    
                                    if ($roleName == 'pengepul') {
                                        $bgClass = 'bg-amber-100 text-amber-700 border-amber-200 dark:bg-amber-500/20 dark:text-amber-400 dark:border-amber-500/30';
                                        $icon = 'fa-store';
                                    } elseif ($roleName == 'pemilik_tambak') {
                                        $bgClass = 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/20 dark:text-emerald-400 dark:border-emerald-500/30';
                                        $icon = 'fa-water';
                                    } elseif ($roleName == 'penjual_biasa') {
                                        $bgClass = 'bg-blue-100 text-blue-700 border-blue-200 dark:bg-blue-500/20 dark:text-blue-400 dark:border-blue-500/30';
                                        $icon = 'fa-shopping-bag';
                                    }
                                @endphp
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[11px] font-black uppercase tracking-wider border {{ $bgClass }}">
                                    <i class="fas {{ $icon }} mr-1.5 opacity-70"></i>
                                    {{ str_replace('_', ' ', $roleName) }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider
                                    @if($req->status == 'approved') bg-emerald-100/50 text-emerald-700 border border-emerald-200
                                    @elseif($req->status == 'rejected') bg-rose-100/50 text-rose-700 border border-rose-200
                                    @else bg-amber-100/50 text-amber-700 border border-amber-200
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                        @if($req->status == 'approved') bg-emerald-500
                                        @elseif($req->status == 'rejected') bg-rose-500
                                        @else bg-amber-500 animate-pulse
                                        @endif"></span>
                                    {{ $req->status == 'pending' ? 'Menunggu' : ($req->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a href="{{ route('admin.role-requests.show', $req) }}"
                                   class="inline-flex items-center justify-center px-4 py-2 bg-slate-100 hover:bg-purple-100 dark:bg-slate-800 dark:hover:bg-purple-900/30 text-slate-600 hover:text-purple-600 dark:text-slate-300 dark:hover:text-purple-400 rounded-xl font-bold text-xs transition-colors border border-slate-200 dark:border-slate-700">
                                    <i class="fas fa-eye mr-1.5"></i> Tinjau Data
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-user-tag text-slate-400 text-3xl"></i>
                                    </div>
                                    <p class="text-slate-500 dark:text-slate-400 font-bold text-lg mb-1">Belum ada pengajuan peran</p>
                                    <p class="text-sm text-slate-400">Pengajuan upgrade dari pengguna akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $requests->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
