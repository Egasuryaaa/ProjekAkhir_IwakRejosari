@extends('admin.layouts.app')

@section('title', 'Detail Janji Penjemputan')
@section('page-title', 'Detail Janji Penjemputan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-12">
    <!-- Header Navigation -->
    <div class="flex items-center justify-between mb-2">
        <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Janji Penjemputan
        </a>
    </div>

    <!-- Header Card -->
    <div class="glass-panel backdrop-blur-xl bg-gradient-to-br from-indigo-600 to-blue-700 dark:from-indigo-900 dark:to-blue-900 rounded-[2rem] p-8 shadow-lg shadow-indigo-500/20 border border-white/20 relative overflow-hidden text-white">
        <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
            <i class="fas fa-handshake text-9xl"></i>
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center shadow-inner flex-shrink-0">
                    <i class="fas fa-calendar-check text-4xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black tracking-tight mb-1">ID: #{{ $appointment->id }}</h1>
                    <p class="text-indigo-100 font-medium">Dibuat pada: {{ $appointment->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
            </div>
            <div class="flex flex-col items-start md:items-end gap-3">
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold bg-white/20 backdrop-blur-sm border border-white/30">
                    <i class="fas fa-tag mr-2 opacity-80"></i>
                    {{ $appointment->appointment_type == 'pengepulan_ikan' ? 'Pengepulan Ikan' : 'Penjualan Produk' }}
                </span>
                
                <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-bold shadow-sm border
                    @if(in_array($appointment->status, ['completed', 'selesai'])) bg-emerald-500/20 text-emerald-100 border-emerald-400/30
                    @elseif(in_array($appointment->status, ['cancelled', 'dibatalkan'])) bg-rose-500/20 text-rose-100 border-rose-400/30
                    @elseif(in_array($appointment->status, ['confirmed', 'dikonfirmasi'])) bg-blue-500/20 text-blue-100 border-blue-400/30
                    @else bg-amber-500/20 text-amber-100 border-amber-400/30
                    @endif">
                    <span class="w-2 h-2 rounded-full mr-2
                        @if(in_array($appointment->status, ['completed', 'selesai'])) bg-emerald-400
                        @elseif(in_array($appointment->status, ['cancelled', 'dibatalkan'])) bg-rose-400
                        @elseif(in_array($appointment->status, ['confirmed', 'dikonfirmasi'])) bg-blue-400 animate-pulse
                        @else bg-amber-400 animate-pulse
                        @endif"></span>
                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Details -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Petani & Tambak Info -->
            <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-emerald-50 dark:bg-emerald-900/20 rounded-full blur-3xl pointer-events-none"></div>
                
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mr-3 shadow-sm border border-emerald-200 dark:border-emerald-800/50">
                        <i class="fas fa-warehouse text-lg"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100">Informasi Tambak & Petani</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($appointment->fishFarm)
                        <div class="space-y-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Nama Tambak</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->fishFarm->nama }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Jenis Ikan</p>
                                <div class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 dark:bg-indigo-500/10 dark:text-indigo-400 dark:border-indigo-500/20">
                                    <i class="fas fa-fish mr-1.5 opacity-70"></i> {{ $appointment->fishFarm->jenis_ikan ?? '-' }}
                                </div>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Alamat Tambak</p>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300 leading-relaxed">{{ $appointment->fishFarm->alamat ?? '-' }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-slate-400 bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-4 border border-dashed border-slate-200 dark:border-slate-700">
                            <i class="fas fa-info-circle mb-2 text-2xl"></i>
                            <p class="text-sm font-medium">Data tambak tidak tersedia</p>
                        </div>
                    @endif

                    <div class="space-y-4 bg-slate-50/50 dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                        <div class="flex items-center gap-3 mb-4 border-b border-slate-200 dark:border-slate-700 pb-4">
                            <div class="w-12 h-12 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 text-xl font-bold">
                                {{ strtoupper(substr($appointment->pemilikTambak->name ?? 'P', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->pemilikTambak->name ?? 'N/A' }}</p>
                                <p class="text-[11px] font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">Pemilik Tambak</p>
                            </div>
                        </div>
                        <div class="flex items-center text-sm font-medium text-slate-600 dark:text-slate-300">
                            <i class="fas fa-envelope w-5 text-slate-400"></i> {{ $appointment->pemilikTambak->email ?? 'N/A' }}
                        </div>
                        <div class="flex items-center text-sm font-medium text-slate-600 dark:text-slate-300">
                            <i class="fas fa-phone-alt w-5 text-slate-400"></i> {{ $appointment->pemilikTambak->phone ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengepul Info -->
            <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-amber-50 dark:bg-amber-900/20 rounded-full blur-3xl pointer-events-none"></div>
                
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center mr-3 shadow-sm border border-amber-200 dark:border-amber-800/50">
                        <i class="fas fa-store text-lg"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100">Informasi Pengepul</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($appointment->collector)
                        <div class="space-y-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Nama Usaha Pengepul</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->collector->nama ?? $appointment->collector->nama_toko ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Rate Harga Penjemputan</p>
                                <div class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20">
                                    <i class="fas fa-tag mr-1.5 opacity-70"></i> 
                                    @if($appointment->collector->rate_harga_per_kg ?? $appointment->collector->rate_per_kg)
                                        Rp {{ number_format($appointment->collector->rate_harga_per_kg ?? $appointment->collector->rate_per_kg, 0, ',', '.') }} / Kg
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 bg-slate-50/50 dark:bg-slate-900/50 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                            <div class="flex items-center gap-3 mb-4 border-b border-slate-200 dark:border-slate-700 pb-4">
                                <div class="w-12 h-12 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 text-xl font-bold">
                                    {{ strtoupper(substr($appointment->collector->user->name ?? 'P', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->collector->user->name ?? 'N/A' }}</p>
                                    <p class="text-[11px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider">Kontak Pengepul</p>
                                </div>
                            </div>
                            <div class="flex items-center text-sm font-medium text-slate-600 dark:text-slate-300">
                                <i class="fas fa-envelope w-5 text-slate-400"></i> {{ $appointment->collector->user->email ?? 'N/A' }}
                            </div>
                            <div class="flex items-center text-sm font-medium text-slate-600 dark:text-slate-300">
                                <i class="fas fa-phone-alt w-5 text-slate-400"></i> {{ $appointment->collector->no_telepon ?? $appointment->collector->user->phone ?? 'N/A' }}
                            </div>
                        </div>
                    @else
                        <div class="col-span-2 flex flex-col items-center justify-center py-6 text-slate-400 bg-slate-50 dark:bg-slate-800/50 rounded-2xl p-4 border border-dashed border-slate-200 dark:border-slate-700">
                            <i class="fas fa-store-slash mb-2 text-2xl"></i>
                            <p class="text-sm font-medium">Data pengepul tidak tersedia</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pesan & Catatan -->
            @if($appointment->tujuan || $appointment->catatan || $appointment->pesan_pemilik)
                <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-900/40 text-slate-600 dark:text-slate-400 flex items-center justify-center mr-3 shadow-sm border border-slate-200 dark:border-slate-800/50">
                            <i class="fas fa-comment-alt text-lg"></i>
                        </div>
                        <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100">Catatan Janji Temu</h3>
                    </div>

                    <div class="space-y-4">
                        @if($appointment->tujuan)
                            <div class="bg-blue-50/50 dark:bg-blue-900/10 p-4 rounded-2xl border border-blue-100 dark:border-blue-800/30">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-1">Tujuan Penjemputan</p>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $appointment->tujuan }}</p>
                            </div>
                        @endif
                        @if($appointment->pesan_pemilik)
                            <div class="bg-slate-50/50 dark:bg-slate-900/30 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Pesan dari Petani</p>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300 italic">"{{ $appointment->pesan_pemilik }}"</p>
                            </div>
                        @endif
                        @if($appointment->catatan)
                            <div class="bg-amber-50/50 dark:bg-amber-900/10 p-4 rounded-2xl border border-amber-100 dark:border-amber-800/30">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-1">Catatan Tambahan</p>
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $appointment->catatan }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Status & Schedule -->
        <div class="space-y-6">
            
            <!-- Jadwal Info -->
            <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center mr-3 shadow-sm border border-purple-200 dark:border-purple-800/50">
                        <i class="fas fa-calendar-alt text-lg"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100">Jadwal & Estimasi</h3>
                </div>

                <div class="space-y-5">
                    <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Tanggal</p>
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->tanggal_janji ? \Carbon\Carbon::parse($appointment->tanggal_janji)->format('d F Y') : '-' }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center text-slate-400">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Waktu</p>
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $appointment->waktu_janji ?? '-' }} WIB</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center text-slate-400">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>

                    @if($appointment->estimasi_berat || $appointment->harga_per_kg)
                        <div class="p-4 bg-indigo-50/50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800/30 space-y-4 mt-2">
                            @if($appointment->estimasi_berat)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Estimasi Berat</span>
                                    <span class="font-extrabold text-indigo-700 dark:text-indigo-400">{{ number_format($appointment->estimasi_berat, 2) }} Kg</span>
                                </div>
                            @endif
                            @if($appointment->harga_per_kg)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-semibold text-slate-600 dark:text-slate-300">Harga per Kg</span>
                                    <span class="font-extrabold text-indigo-700 dark:text-indigo-400">Rp {{ number_format($appointment->harga_per_kg, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($appointment->estimasi_berat && $appointment->harga_per_kg)
                                <div class="pt-3 border-t border-indigo-200 dark:border-indigo-700/50 flex justify-between items-center">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Estimasi Total</span>
                                    <span class="font-black text-lg text-indigo-600 dark:text-indigo-400">Rp {{ number_format($appointment->estimasi_berat * $appointment->harga_per_kg, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Update Status Form -->
            <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center mr-3 shadow-sm border border-blue-200 dark:border-blue-800/50">
                        <i class="fas fa-sync-alt text-lg"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100">Update Status</h3>
                </div>

                <form action="{{ route('admin.appointments.update-status', $appointment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-4">
                        <div class="relative">
                            <select name="status" class="input-modern w-full appearance-none pr-10">
                                <option value="menunggu" {{ in_array($appointment->status, ['pending', 'menunggu']) ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="dikonfirmasi" {{ in_array($appointment->status, ['confirmed', 'dikonfirmasi']) ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="selesai" {{ in_array($appointment->status, ['completed', 'selesai']) ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ in_array($appointment->status, ['cancelled', 'dibatalkan']) ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                        </div>
                        
                        <button type="submit" class="w-full px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5 flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i> Simpan Status Baru
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>
@endsection
