@extends('admin.layouts.app')

@section('title', 'Kelola Tambak Ikan')
@section('page-title', 'Tambak Ikan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Daftar Tambak Ikan</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1.5 text-sm font-semibold">Kelola data lahan dan tambak ikan milik mitra/petani.</p>
        </div>
        <a href="{{ route('admin.fish-farms.create') }}"
           class="px-5 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-2xl shadow-lg shadow-blue-500/30 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
            <i class="fas fa-plus mr-2"></i>Tambah Tambak
        </a>
    </div>

    <!-- Stats Overview (Optional, nice to have) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-cyan-500/5 rounded-full blur-2xl group-hover:bg-cyan-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/40 dark:to-teal-900/40 border border-cyan-200 dark:border-cyan-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-water text-cyan-600 dark:text-cyan-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $fishFarms->total() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Lahan Tambak</p>
            </div>
        </div>
        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:bg-emerald-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-100 to-green-100 dark:from-emerald-900/40 dark:to-green-900/40 border border-emerald-200 dark:border-emerald-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-fish text-emerald-600 dark:text-emerald-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ number_format(\App\Models\FishFarm::sum('banyak_bibit'), 0, ',', '.') }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Bibit Ditebar</p>
            </div>
        </div>
        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200 dark:border-blue-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-check-circle text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ \App\Models\FishFarm::where('status', 'aktif')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tambak Aktif</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-cyan-50/40 via-transparent to-teal-50/40 dark:from-cyan-900/10 dark:to-teal-900/10 pointer-events-none"></div>
        
        <form method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
            <div class="flex-1 relative group">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-cyan-500 transition-colors z-10"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama tambak, jenis ikan, atau pemilik..."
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
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-3 bg-slate-800 hover:bg-slate-900 dark:bg-cyan-600 dark:hover:bg-cyan-700 text-white rounded-2xl shadow-lg shadow-slate-800/20 dark:shadow-cyan-900/20 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.fish-farms.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                        <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100/60 dark:border-slate-700/50">
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Info Tambak</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pemilik Lahan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kapasitas Produksi</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                    @forelse($fishFarms as $farm)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($farm->foto)
                                        <img src="{{ Storage::url($farm->foto) }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-white dark:border-slate-700 shadow-sm mr-4" alt="Foto">
                                    @else
                                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/40 dark:to-teal-900/40 border border-cyan-200 dark:border-cyan-700/50 flex items-center justify-center mr-4 shadow-sm flex-shrink-0">
                                            <i class="fas fa-water text-cyan-600 dark:text-cyan-400 text-lg"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-extrabold text-slate-800 dark:text-slate-200 text-sm mb-0.5">{{ $farm->nama }}</p>
                                        <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 flex items-center mt-1">
                                            <i class="fas fa-map-marker-alt mr-1.5 opacity-70"></i> {{ \Illuminate\Support\Str::limit($farm->alamat ?? '-', 25) }}
                                        </p>
                                        @if($farm->luas_tambak)
                                        <p class="text-[11px] font-bold text-cyan-600 dark:text-cyan-400 mt-0.5 flex items-center">
                                            <i class="fas fa-ruler-combined mr-1.5 opacity-70"></i> Luas: {{ $farm->luas_tambak }} m²
                                        </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800 dark:text-slate-200 font-bold text-sm">{{ $farm->user->name ?? 'N/A' }}</p>
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $farm->user->email ?? '' }}</p>
                                <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-1 flex items-center">
                                    <i class="fas fa-phone-alt mr-1.5 opacity-70"></i> {{ $farm->no_telepon ?? $farm->user->phone ?? '-' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/20">
                                        <i class="fas fa-fish mr-1.5"></i> {{ $farm->jenis_ikan ?? '-' }}
                                    </span>
                                </div>
                                <div class="text-xs space-y-1">
                                    <div class="flex justify-between items-center text-slate-600 dark:text-slate-300">
                                        <span class="font-semibold text-[10px] uppercase tracking-wider text-slate-400">Bibit Ditebar</span>
                                        <span class="font-extrabold">{{ number_format($farm->banyak_bibit ?? 0, 0, ',', '.') }} <span class="font-medium text-slate-400 text-[10px]">ekor</span></span>
                                    </div>
                                    <div class="flex justify-between items-center text-emerald-600 dark:text-emerald-400">
                                        <span class="font-semibold text-[10px] uppercase tracking-wider opacity-80">Estimasi Panen</span>
                                        <span class="font-extrabold">{{ number_format($farm->estimated_production ?? 0, 0, ',', '.') }} <span class="font-medium text-[10px]">kg</span></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border shadow-sm
                                    @if($farm->status == 'aktif') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                                    @else bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-2
                                        @if($farm->status == 'aktif') bg-emerald-500
                                        @else bg-red-500
                                        @endif animate-pulse"></span>
                                    {{ $farm->status === 'tidak_aktif' ? 'Tidak Aktif' : ucfirst($farm->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.fish-farms.edit', $farm) }}"
                                       class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-700 text-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/20 hover:text-blue-600 dark:hover:text-blue-300 flex items-center justify-center transition-colors border border-slate-200/60 dark:border-slate-600" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form action="{{ route('admin.fish-farms.destroy', $farm) }}" method="POST" class="inline"
                                          @submit.prevent="showConfirm('Hapus Tambak', 'Yakin ingin menghapus tambak {{ $farm->nama }}? Data yang sudah dihapus tidak bisa dikembalikan.', $el)">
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
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700 rounded-3xl flex items-center justify-center mb-5 border-2 border-white dark:border-slate-600 shadow-inner rotate-3">
                                        <i class="fas fa-water text-slate-300 dark:text-slate-500 text-4xl -rotate-3"></i>
                                    </div>
                                    <p class="text-slate-800 dark:text-slate-200 font-extrabold text-lg mb-2">Belum Ada Data Tambak</p>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium max-w-sm mb-6">Kelola lahan tambak milik petani dari sini untuk dipantau proses budidayanya.</p>
                                    <a href="{{ route('admin.fish-farms.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-0.5">
                                        <i class="fas fa-plus mr-2"></i>Tambah Tambak Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fishFarms->hasPages())
            <div class="px-6 py-5 border-t border-slate-100/60 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/30">
                {{ $fishFarms->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
