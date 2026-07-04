@extends('admin.layouts.app')

@section('title', 'Kelola Pengepul')
@section('page-title', 'Pengepul')

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Daftar Pengepul & Mitra</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1.5 text-sm font-semibold">Kelola data mitra pengepul, kapasitas, dan rate harga.</p>
        </div>
        <a href="{{ route('admin.collectors.create') }}"
           class="px-5 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-2xl shadow-lg shadow-blue-500/30 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i>Tambah Pengepul
        </a>
    </div>

    <!-- Stats Overview (Optional, nice to have) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200 dark:border-blue-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-building text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $collectors->total() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Mitra</p>
            </div>
        </div>

        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:bg-emerald-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-100 to-green-100 dark:from-emerald-900/40 dark:to-green-900/40 border border-emerald-200 dark:border-emerald-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-check-circle text-emerald-600 dark:text-emerald-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ \App\Models\Collector::where('status', 'aktif')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Mitra Aktif</p>
            </div>
        </div>

        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/5 rounded-full blur-2xl group-hover:bg-amber-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/40 dark:to-orange-900/40 border border-amber-200 dark:border-amber-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-weight-hanging text-amber-600 dark:text-amber-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">
                    @php
                        $totalKapasitas = \App\Models\Collector::sum('kapasitas_maksimal');
                        if($totalKapasitas > 1000) {
                            echo number_format($totalKapasitas / 1000, 1, ',', '.') . ' Ton';
                        } else {
                            echo number_format($totalKapasitas, 0, ',', '.') . ' Kg';
                        }
                    @endphp
                </p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Kapasitas</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50/40 via-transparent to-indigo-50/40 dark:from-blue-900/10 dark:to-indigo-900/10 pointer-events-none"></div>
        
        <form method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
            <div class="flex-1 relative group">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama usaha pengepul, alamat, atau nomor telepon..."
                       class="input-modern w-full pl-12 pr-4 py-3 text-sm">
            </div>
            <div class="w-full lg:w-48 relative group">
                <select name="status" class="input-modern w-full px-4 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif Beroperasi</option>
                    <option value="tidak_aktif" {{ request('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-3 bg-slate-800 hover:bg-slate-900 dark:bg-blue-600 dark:hover:bg-blue-700 text-white rounded-2xl shadow-lg shadow-slate-800/20 dark:shadow-blue-900/20 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.collectors.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                        <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100/60 dark:border-slate-700/50">
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Profil Usaha</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pemilik / Kontak</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kapasitas & Info</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                    @forelse($collectors as $collector)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors group">
                            
                            <!-- Profil Usaha -->
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($collector->foto)
                                        <div class="relative">
                                            <img src="{{ Storage::url($collector->foto) }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-white dark:border-slate-700 shadow-sm" alt="Foto">
                                            <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center border-2 border-white dark:border-slate-800 text-[10px]">
                                                <i class="fas fa-store"></i>
                                            </div>
                                        </div>
                                    @else
                                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200 dark:border-blue-700/50 flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-store text-blue-600 dark:text-blue-400 text-lg"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="ml-4">
                                        <div class="font-extrabold text-slate-800 dark:text-slate-200 text-sm mb-0.5">{{ $collector->nama }}</div>
                                        <div class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 flex items-center mt-1" title="{{ $collector->alamat }}">
                                            <i class="fas fa-map-marker-alt mr-1.5 opacity-70"></i>
                                            {{ \Illuminate\Support\Str::limit($collector->alamat ?? 'Alamat belum diatur', 25) }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Pemilik / Kontak -->
                            <td class="px-6 py-4">
                                <p class="text-slate-800 dark:text-slate-200 font-bold text-sm">{{ $collector->user->name ?? 'N/A' }}</p>
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $collector->user->email ?? '-' }}</p>
                                <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-1 flex items-center">
                                    <i class="fas fa-phone-alt mr-1.5 opacity-70"></i> {{ $collector->no_telepon ?? '-' }}
                                </p>
                            </td>

                            <!-- Kapasitas & Info -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-2">
                                    <!-- Jenis Ikan -->
                                    <div class="flex flex-wrap items-center gap-1">
                                        @if($collector->jenis_ikan_diterima && is_array($collector->jenis_ikan_diterima) && count($collector->jenis_ikan_diterima) > 0)
                                            @foreach(array_slice($collector->jenis_ikan_diterima, 0, 2) as $jenis)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-800">
                                                    {{ $jenis }}
                                                </span>
                                            @endforeach
                                            @if(count($collector->jenis_ikan_diterima) > 2)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                                    +{{ count($collector->jenis_ikan_diterima) - 2 }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400 italic">Semua Jenis</span>
                                        @endif
                                    </div>
                                    
                                    <div class="flex items-center gap-3 mt-1">
                                        <!-- Harga -->
                                        <div class="text-[11px] font-bold text-slate-700 dark:text-slate-300 flex items-center bg-emerald-50 dark:bg-emerald-900/20 px-2 py-1 rounded-lg border border-emerald-100 dark:border-emerald-800/30">
                                            <i class="fas fa-tag text-emerald-500 mr-1.5"></i>
                                            Rp {{ number_format($collector->rate_harga_per_kg, 0, ',', '.') }}/kg
                                        </div>
                                        
                                        <!-- Kapasitas -->
                                        @if($collector->kapasitas_maksimal)
                                            <div class="text-[11px] font-bold text-slate-700 dark:text-slate-300 flex items-center bg-amber-50 dark:bg-amber-900/20 px-2 py-1 rounded-lg border border-amber-100 dark:border-amber-800/30">
                                                <i class="fas fa-box text-amber-500 mr-1.5"></i>
                                                {{ number_format($collector->kapasitas_maksimal, 0, ',', '.') }} kg
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold shadow-sm border
                                    @if($collector->status == 'aktif') bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                                    @else bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20
                                    @endif">
                                    <span class="w-1 h-1 rounded-full mr-1.5
                                        @if($collector->status == 'aktif') bg-emerald-500 animate-pulse
                                        @else bg-rose-500
                                        @endif"></span>
                                    {{ $collector->status == 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.collectors.edit', $collector) }}"
                                       class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-700 text-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/20 hover:text-blue-600 dark:hover:text-blue-300 flex items-center justify-center transition-colors border border-slate-200/60 dark:border-slate-600" title="Edit/Detail">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.collectors.destroy', $collector) }}" method="POST" class="inline"
                                          @submit.prevent="showConfirm('Hapus Pengepul', 'Yakin ingin menghapus usaha pengepul {{ $collector->nama }}? Data yang sudah dihapus tidak bisa dikembalikan.', $el)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-700 text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/20 hover:text-red-600 dark:hover:text-red-300 flex items-center justify-center transition-colors border border-slate-200/60 dark:border-slate-600" title="Hapus">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-900 rounded-full flex items-center justify-center mb-4 shadow-inner">
                                        <i class="fas fa-building text-slate-400 dark:text-slate-500 text-4xl"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-700 dark:text-slate-300 mb-1">Belum Ada Mitra Pengepul</h3>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm max-w-sm mx-auto">Sistem belum memiliki data usaha pengepul. Tambahkan pengepul baru untuk mulai mendata.</p>
                                    <a href="{{ route('admin.collectors.create') }}" class="mt-6 px-6 py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50 rounded-xl font-bold transition-colors">
                                        Tambah Pengepul Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($collectors->hasPages())
            <div class="px-6 py-4 border-t border-slate-100/60 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/30">
                {{ $collectors->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
