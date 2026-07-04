@extends('admin.layouts.app')

@section('title', 'Kelola Janji Penjemputan')
@section('page-title', 'Janji Penjemputan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Daftar Janji Penjemputan</h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1.5 text-sm font-semibold">Pantau jadwal dan kelola pertemuan antara pemilik tambak dan pengepul.</p>
        </div>
        <!-- No create button here typically since it's mostly user-generated, but if there is one, it would go here -->
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/5 rounded-full blur-2xl group-hover:bg-amber-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/40 dark:to-orange-900/40 border border-amber-200 dark:border-amber-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-hourglass-half text-amber-600 dark:text-amber-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $appointments->where('status', 'menunggu')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Menunggu</p>
            </div>
        </div>

        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/5 rounded-full blur-2xl group-hover:bg-blue-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-indigo-100 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200 dark:border-blue-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-check text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $appointments->where('status', 'dikonfirmasi')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Dikonfirmasi</p>
            </div>
        </div>

        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl group-hover:bg-emerald-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-emerald-100 to-green-100 dark:from-emerald-900/40 dark:to-green-900/40 border border-emerald-200 dark:border-emerald-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-check-double text-emerald-600 dark:text-emerald-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $appointments->where('status', 'selesai')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Selesai</p>
            </div>
        </div>

        <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-6 flex items-center relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-500/5 rounded-full blur-2xl group-hover:bg-rose-500/10 transition-all"></div>
            <div class="w-14 h-14 bg-gradient-to-br from-rose-100 to-red-100 dark:from-rose-900/40 dark:to-red-900/40 border border-rose-200 dark:border-rose-700/50 rounded-2xl flex items-center justify-center mr-5 shadow-sm">
                <i class="fas fa-times text-rose-600 dark:text-rose-400 text-xl"></i>
            </div>
            <div class="relative z-10">
                <p class="text-2xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">{{ $appointments->where('status', 'dibatalkan')->count() }}</p>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Dibatalkan</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/40 via-transparent to-blue-50/40 dark:from-indigo-900/10 dark:to-blue-900/10 pointer-events-none"></div>
        
        <form method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
            <div class="flex-1 relative group">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors z-10"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama tambak, pengepul, atau jenis ikan..."
                       class="input-modern w-full pl-12 pr-4 py-3 text-sm">
            </div>
            <div class="w-full lg:w-48 relative group">
                <select name="status" class="input-modern w-full px-4 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
            </div>
            <div class="w-full lg:w-48 relative group">
                <input type="date" name="date" value="{{ request('date') }}"
                       class="input-modern w-full px-4 py-3 text-sm shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-3 bg-slate-800 hover:bg-slate-900 dark:bg-indigo-600 dark:hover:bg-indigo-700 text-white rounded-2xl shadow-lg shadow-slate-800/20 dark:shadow-indigo-900/20 font-bold transition-all hover:-translate-y-0.5 flex items-center justify-center whitespace-nowrap">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'date']))
                    <a href="{{ route('admin.appointments.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                        <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-card overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 border-b border-slate-100/60 dark:border-slate-700/50">
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Detail Penjemputan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tambak</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pengepul</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Waktu & Estimasi</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60 dark:divide-slate-700/50">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/40 dark:to-blue-900/40 border border-indigo-200 dark:border-indigo-700/50 flex items-center justify-center shadow-sm flex-shrink-0">
                                        <i class="fas fa-calendar-check text-indigo-600 dark:text-indigo-400 text-lg"></i>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-extrabold text-slate-800 dark:text-slate-200 text-sm mb-0.5">ID: #{{ $appointment->id }}</p>
                                        <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 flex items-center">
                                            <i class="fas fa-fish mr-1.5 opacity-70"></i> {{ $appointment->jenis_ikan ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800 dark:text-slate-200 font-bold text-sm">{{ $appointment->fishFarm->nama ?? 'N/A' }}</p>
                                <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-1 flex items-center">
                                    <i class="fas fa-user-circle mr-1.5 opacity-70"></i> {{ $appointment->fishFarm->user->name ?? '' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800 dark:text-slate-200 font-bold text-sm">{{ $appointment->collector->nama ?? $appointment->collector->nama_toko ?? 'N/A' }}</p>
                                <p class="text-[11px] font-bold text-slate-400 dark:text-slate-500 mt-1 flex items-center">
                                    <i class="fas fa-user-circle mr-1.5 opacity-70"></i> {{ $appointment->collector->user->name ?? '' }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-1">
                                    <p class="text-slate-800 dark:text-slate-200 font-bold text-xs">
                                        <i class="far fa-calendar-alt w-4 text-slate-400"></i> {{ $appointment->tanggal ? \Carbon\Carbon::parse($appointment->tanggal)->format('d M Y') : '-' }}
                                    </p>
                                    <p class="text-slate-500 dark:text-slate-400 font-semibold text-[11px]">
                                        <i class="far fa-clock w-4"></i> {{ $appointment->waktu ?? '-' }} WIB
                                    </p>
                                    <div class="mt-1 flex gap-2">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20">
                                            {{ number_format($appointment->estimasi_berat ?? 0) }} kg
                                        </span>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20">
                                            Rp {{ number_format($appointment->harga_per_kg ?? 0, 0, ',', '.') }}/kg
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold shadow-sm border
                                    @if($appointment->status == 'selesai') bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                                    @elseif($appointment->status == 'dibatalkan') bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-500/10 dark:text-rose-400 dark:border-rose-500/20
                                    @elseif($appointment->status == 'dikonfirmasi') bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20
                                    @elseif($appointment->status == 'menunggu') bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20
                                    @else bg-slate-50 text-slate-700 border-slate-200 dark:bg-slate-500/10 dark:text-slate-400 dark:border-slate-500/20
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                        @if($appointment->status == 'selesai') bg-emerald-500
                                        @elseif($appointment->status == 'dibatalkan') bg-rose-500
                                        @elseif($appointment->status == 'dikonfirmasi') bg-blue-500 animate-pulse
                                        @elseif($appointment->status == 'menunggu') bg-amber-500 animate-pulse
                                        @else bg-slate-500
                                        @endif"></span>
                                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.appointments.show', $appointment) }}"
                                       class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-700 text-indigo-500 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-500/20 hover:text-indigo-600 dark:hover:text-indigo-300 flex items-center justify-center transition-colors border border-slate-200/60 dark:border-slate-600" title="Detail">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('admin.appointments.edit', $appointment) }}"
                                       class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-700 text-blue-500 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/20 hover:text-blue-600 dark:hover:text-blue-300 flex items-center justify-center transition-colors border border-slate-200/60 dark:border-slate-600" title="Edit">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 bg-gradient-to-br from-slate-100 to-slate-200 dark:from-slate-800 dark:to-slate-700 rounded-3xl flex items-center justify-center mb-5 border-2 border-white dark:border-slate-600 shadow-inner rotate-3">
                                        <i class="fas fa-calendar-times text-slate-300 dark:text-slate-500 text-4xl -rotate-3"></i>
                                    </div>
                                    <p class="text-slate-800 dark:text-slate-200 font-extrabold text-lg mb-2">Belum Ada Janji Penjemputan</p>
                                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium max-w-sm mb-6">Janji penjemputan akan muncul saat pemilik tambak dan pengepul membuat jadwal pertemuan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($appointments->hasPages())
            <div class="px-6 py-5 border-t border-slate-100/60 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-800/30">
                {{ $appointments->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
