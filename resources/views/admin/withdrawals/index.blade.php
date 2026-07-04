@extends('admin.layouts.app')

@section('title', 'Penarikan Saldo')
@section('page-title', 'Penarikan Saldo')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 pb-12">
    <!-- Header Panel -->
    <div class="glass-panel backdrop-blur-xl bg-gradient-to-br from-emerald-600 to-teal-700 dark:from-emerald-900 dark:to-teal-900 rounded-[2rem] p-8 shadow-lg shadow-emerald-500/20 border border-white/20 relative overflow-hidden text-white">
        <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
            <i class="fas fa-money-bill-wave text-9xl"></i>
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center shadow-inner flex-shrink-0">
                    <i class="fas fa-wallet text-4xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black tracking-tight mb-1">Manajemen Penarikan Saldo</h1>
                    <p class="text-emerald-100 font-medium">Verifikasi dan kelola permintaan pencairan dana pengguna</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4">
                <div class="text-right">
                    <p class="text-emerald-100 text-xs font-bold uppercase tracking-wider mb-0.5">Total Permintaan</p>
                    <p class="text-2xl font-black">{{ $withdrawals->total() }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Overview -->
    @php
        $stats = [
            'pending' => \App\Models\Withdrawal::where('status', 'pending')->count(),
            'approved' => \App\Models\Withdrawal::where('status', 'approved')->count(),
            'rejected' => \App\Models\Withdrawal::where('status', 'rejected')->count(),
        ];
    @endphp
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Menunggu -->
        <div class="glass-panel backdrop-blur-xl bg-amber-500/10 dark:bg-amber-500/5 border border-amber-500/20 rounded-[2rem] p-6 flex items-center gap-5 relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-amber-500/20 rounded-full blur-2xl group-hover:bg-amber-500/30 transition-all duration-500"></div>
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                <i class="fas fa-hourglass-half text-2xl"></i>
            </div>
            <div>
                <p class="text-slate-500 dark:text-slate-400 font-bold text-xs uppercase tracking-wider mb-1">Menunggu</p>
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
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row gap-4 justify-between items-center bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-sm border border-blue-200 dark:border-blue-800/50">
                    <i class="fas fa-list-ul"></i>
                </div>
                <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-lg">Daftar Penarikan</h3>
            </div>

            <form action="{{ route('admin.withdrawals.index') }}" method="GET" class="flex gap-3 w-full sm:w-auto">
                <div class="relative min-w-[200px]">
                    <i class="fas fa-filter absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <select name="status" class="input-modern w-full pl-11 pr-10 py-2.5 text-sm font-semibold appearance-none cursor-pointer bg-white" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        @foreach(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $val => $label)
                            <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none"></i>
                </div>
                @if(request()->has('status') && request('status') != '')
                    <a href="{{ route('admin.withdrawals.index') }}" class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-xl transition-colors flex items-center justify-center tooltip" title="Reset Filter">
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
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Pengguna</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Informasi Bank</th>
                        <th class="px-6 py-4 text-left text-[11px] font-black text-slate-500 uppercase tracking-wider">Nominal Penarikan</th>
                        <th class="px-6 py-4 text-center text-[11px] font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-[11px] font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/50">
                    @forelse($withdrawals as $withdrawal)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/20 transition-colors group">
                            <!-- Tanggal -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $withdrawal->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 mt-0.5">
                                    <i class="far fa-clock w-3"></i> {{ $withdrawal->created_at->format('H:i') }} WIB
                                </p>
                            </td>

                            <!-- Pengguna -->
                            <td class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900 dark:to-blue-900 flex items-center justify-center flex-shrink-0 border border-white dark:border-slate-700 shadow-sm mt-1">
                                        <span class="text-indigo-600 dark:text-indigo-400 font-black">{{ strtoupper(substr($withdrawal->penjual->name ?? '?', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 dark:text-slate-200 text-sm mb-0.5">{{ $withdrawal->penjual->name ?? 'Tidak ada data' }}</p>
                                        
                                        <div class="flex flex-col gap-1 mb-2">
                                            <div class="flex items-center text-[10px] font-medium text-slate-500">
                                                <i class="fas fa-envelope w-3.5 text-slate-400"></i>
                                                {{ $withdrawal->penjual->email ?? 'Tidak ada email' }}
                                            </div>
                                            <div class="flex items-center text-[10px] font-medium text-slate-500">
                                                <i class="fas fa-phone-alt w-3.5 text-slate-400"></i>
                                                {{ $withdrawal->penjual->phone ?? 'Tidak ada no. telp' }}
                                            </div>
                                        </div>

                                        @if($withdrawal->penjual && $withdrawal->penjual->roles)
                                            <div class="flex gap-1.5 flex-wrap">
                                                @foreach($withdrawal->penjual->roles as $role)
                                                    @php
                                                        $roleName = $role->name;
                                                        $bgClass = 'bg-slate-100 text-slate-600 border-slate-200';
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
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-black uppercase tracking-wider border {{ $bgClass }}">
                                                        <i class="fas {{ $icon }} mr-1 opacity-70"></i>
                                                        {{ str_replace('_', ' ', $roleName) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Informasi Bank -->
                            <td class="px-6 py-4">
                                <div class="bg-slate-50 dark:bg-slate-900/50 rounded-xl p-3 border border-slate-100 dark:border-slate-700/50 inline-block min-w-[200px]">
                                    <div class="flex items-center gap-2 mb-1.5 border-b border-slate-200 dark:border-slate-700 pb-1.5">
                                        <i class="fas fa-university text-slate-400"></i>
                                        <p class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase">{{ $withdrawal->bank_name }}</p>
                                    </div>
                                    <p class="text-sm font-mono font-bold text-slate-800 dark:text-slate-200 tracking-wider">{{ $withdrawal->account_number }}</p>
                                    <p class="text-[11px] font-semibold text-slate-500 mt-1 uppercase">A.N: {{ $withdrawal->account_name }}</p>
                                </div>
                            </td>

                            <!-- Nominal -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-900/10 border border-emerald-100 dark:border-emerald-800/30">
                                    <span class="text-emerald-700 dark:text-emerald-400 font-black text-base">
                                        Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider
                                    @if($withdrawal->status == 'approved') bg-emerald-100/50 text-emerald-700 border border-emerald-200
                                    @elseif($withdrawal->status == 'rejected') bg-rose-100/50 text-rose-700 border border-rose-200
                                    @else bg-amber-100/50 text-amber-700 border border-amber-200
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                        @if($withdrawal->status == 'approved') bg-emerald-500
                                        @elseif($withdrawal->status == 'rejected') bg-rose-500
                                        @else bg-amber-500 animate-pulse
                                        @endif"></span>
                                    {{ $withdrawal->status == 'pending' ? 'Menunggu' : ($withdrawal->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                                </span>
                                @if($withdrawal->status == 'rejected' && $withdrawal->notes)
                                    <div class="mt-2 relative group/tooltip inline-block cursor-help">
                                        <i class="fas fa-info-circle text-rose-400"></i>
                                        <span class="text-[10px] text-rose-600 font-medium truncate max-w-[120px] inline-block align-middle ml-1">
                                            {{ \Illuminate\Support\Str::limit($withdrawal->notes, 15) }}
                                        </span>
                                        <!-- Tooltip -->
                                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-48 p-2 bg-slate-800 text-white text-[10px] rounded-lg opacity-0 invisible group-hover/tooltip:opacity-100 group-hover/tooltip:visible transition-all z-10 text-center pointer-events-none">
                                            {{ $withdrawal->notes }}
                                            <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-slate-800"></div>
                                        </div>
                                    </div>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @if($withdrawal->status == 'pending')
                                    <div class="flex items-center justify-end space-x-2" x-data="{ rejectModalOpen: false }">
                                        <form action="{{ route('admin.withdrawals.approve', $withdrawal) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button" @click="showConfirm('Setujui Penarikan?', 'Apakah Anda yakin ingin menyetujui penarikan saldo sebesar Rp {{ number_format($withdrawal->amount, 0, ',', '.') }} untuk {{ $withdrawal->penjual->name ?? 'pengguna ini' }}?', $el.closest('form'))"
                                               class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-500 hover:text-white border border-emerald-200 dark:border-emerald-800/50 transition-all flex items-center justify-center tooltip" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        <button type="button" @click="rejectModalOpen = true"
                                                class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 hover:bg-rose-500 hover:text-white border border-rose-200 dark:border-rose-800/50 transition-all flex items-center justify-center tooltip" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>

                                        <!-- Reject Modal -->
                                        <template x-teleport="body">
                                            <div x-show="rejectModalOpen" x-cloak
                                                 class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                                                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="rejectModalOpen = false" x-transition.opacity></div>
                                                <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-md p-6 transform transition-all" x-transition.scale.origin.bottom>
                                                    <div class="w-16 h-16 rounded-full bg-rose-100 dark:bg-rose-900/30 text-rose-500 flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-white dark:border-slate-800 shadow-sm -mt-10">
                                                        <i class="fas fa-times-circle"></i>
                                                    </div>
                                                    
                                                    <h3 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 mb-2 text-center">Tolak Penarikan</h3>
                                                    <p class="text-sm text-slate-500 dark:text-slate-400 text-center mb-6">Silakan berikan alasan mengapa penarikan ini ditolak agar pengguna memahaminya.</p>
                                                    
                                                    <form action="{{ route('admin.withdrawals.reject', $withdrawal) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="mb-6">
                                                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Alasan Penolakan <span class="text-rose-500">*</span></label>
                                                            <textarea name="notes" rows="3" required
                                                                      class="input-modern w-full resize-none bg-slate-50 dark:bg-slate-900"
                                                                      placeholder="Contoh: Nama rekening tidak sesuai dengan KTP..."></textarea>
                                                        </div>
                                                        <div class="flex gap-3">
                                                            <button type="button" @click="rejectModalOpen = false" class="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition">
                                                                Batal
                                                            </button>
                                                            <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white font-bold rounded-xl transition shadow-lg shadow-rose-500/30">
                                                                Tolak Sekarang
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                @else
                                    <div class="inline-flex items-center px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50">
                                        <i class="fas fa-check-circle text-slate-400 mr-2"></i>
                                        <span class="text-xs font-bold text-slate-500">Selesai</span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-20 h-20 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-money-bill-wave text-slate-400 text-3xl"></i>
                                    </div>
                                    <p class="text-slate-500 dark:text-slate-400 font-bold text-lg mb-1">Tidak ada data penarikan</p>
                                    <p class="text-sm text-slate-400">Saat ini belum ada permintaan penarikan saldo dari pengguna.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($withdrawals->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $withdrawals->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
