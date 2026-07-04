@extends('admin.layouts.app')

@section('title', 'Edit Janji Penjemputan')
@section('page-title', 'Edit Janji Penjemputan')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 pb-24">
    <!-- Header Navigation -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.appointments.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Janji Penjemputan
        </a>
    </div>

    <!-- Header Title -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-black text-slate-800 dark:text-slate-100 tracking-tight flex items-center gap-3">
                <i class="fas fa-edit text-indigo-500"></i> Edit Janji Penjemputan #{{ $appointment->id }}
            </h2>
            <p class="text-slate-500 dark:text-slate-400 mt-2 font-medium">Perbarui informasi jadwal, status, dan detail penjemputan lainnya.</p>
        </div>
    </div>

    <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST" id="appointmentForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Kolom Kiri: Form Utama -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Partisipan -->
                <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-8 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>
                    
                    <h3 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 flex items-center justify-center mr-3 shadow-sm border border-blue-200 dark:border-blue-800/50">
                            <i class="fas fa-users text-sm"></i>
                        </span>
                        Informasi Partisipan
                    </h3>

                    <div class="space-y-5">
                        <!-- Pemilik Tambak -->
                        <div>
                            <label for="user_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Pemilik Tambak <span class="text-rose-500">*</span></label>
                            <div class="relative group">
                                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                <select name="user_id" id="user_id" required
                                        class="input-modern w-full pl-12 pr-10 py-3 text-sm appearance-none cursor-pointer">
                                    <option value="">Pilih Pemilik Tambak</option>
                                    @foreach($pemilikTambaks as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $appointment->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
                            </div>
                            @error('user_id') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Tambak Ikan -->
                            <div>
                                <label for="fish_farm_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Tambak Ikan <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="fas fa-water absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                    <select name="fish_farm_id" id="fish_farm_id" required
                                            class="input-modern w-full pl-12 pr-10 py-3 text-sm appearance-none cursor-pointer">
                                        <option value="">Pilih Tambak</option>
                                        @foreach($fishFarms as $farm)
                                            <option value="{{ $farm->id }}" {{ old('fish_farm_id', $appointment->fish_farm_id) == $farm->id ? 'selected' : '' }}>
                                                {{ $farm->nama }} - {{ $farm->jenis_ikan ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
                                </div>
                                @error('fish_farm_id') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Pengepul -->
                            <div>
                                <label for="collector_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Pengepul <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <i class="fas fa-store absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                    <select name="collector_id" id="collector_id" required
                                            class="input-modern w-full pl-12 pr-10 py-3 text-sm appearance-none cursor-pointer">
                                        <option value="">Pilih Pengepul</option>
                                        @foreach($collectors as $collector)
                                            <option value="{{ $collector->id }}" {{ old('collector_id', $appointment->collector_id) == $collector->id ? 'selected' : '' }}>
                                                {{ $collector->nama }} - {{ $collector->nama_usaha ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
                                </div>
                                @error('collector_id') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Penjadwalan & Harga -->
                <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-8 shadow-sm relative overflow-hidden">
                    <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-purple-500/5 rounded-full blur-3xl pointer-events-none"></div>
                    
                    <h3 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <span class="w-8 h-8 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 flex items-center justify-center mr-3 shadow-sm border border-purple-200 dark:border-purple-800/50">
                            <i class="fas fa-calendar-alt text-sm"></i>
                        </span>
                        Penjadwalan & Estimasi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                        <!-- Tanggal Janji -->
                        <div>
                            <label for="tanggal_janji" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Tanggal & Waktu (Utama) <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="tanggal_janji" id="tanggal_janji"
                                   value="{{ old('tanggal_janji', $appointment->tanggal_janji ? \Carbon\Carbon::parse($appointment->tanggal_janji)->format('Y-m-d\TH:i') : '') }}" required
                                   class="input-modern w-full px-4 py-3 text-sm">
                            @error('tanggal_janji') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Waktu Janji Tambahan -->
                        <div>
                            <label for="waktu_janji" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Waktu Tambahan / Rentang</label>
                            <div class="relative group">
                                <i class="fas fa-clock absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-purple-500 transition-colors z-10"></i>
                                <input type="text" name="waktu_janji" id="waktu_janji" value="{{ old('waktu_janji', $appointment->waktu_janji) }}"
                                       class="input-modern w-full pl-12 pr-4 py-3 text-sm"
                                       placeholder="Contoh: 14:00 - 15:00 WIB">
                            </div>
                            @error('waktu_janji') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Estimasi Berat -->
                        <div>
                            <label for="estimasi_berat" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Estimasi Berat (Kg)</label>
                            <div class="relative group">
                                <input type="number" step="0.01" name="estimasi_berat" id="estimasi_berat" value="{{ old('estimasi_berat', $appointment->estimasi_berat) }}"
                                       class="input-modern w-full pl-4 pr-12 py-3 text-sm" placeholder="0.00">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                                    <span class="text-sm font-bold text-slate-400">Kg</span>
                                </div>
                            </div>
                            @error('estimasi_berat') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Harga per Kg -->
                        <div>
                            <label for="harga_per_kg" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Harga per Kg (Rp)</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none z-10">
                                    <span class="text-sm font-bold text-slate-400 group-focus-within:text-purple-500 transition-colors">Rp</span>
                                </div>
                                <input type="number" step="0.01" name="harga_per_kg" id="harga_per_kg" value="{{ old('harga_per_kg', $appointment->harga_per_kg) }}"
                                       class="input-modern w-full pl-12 pr-4 py-3 text-sm" placeholder="0.00">
                            </div>
                            @error('harga_per_kg') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Tujuan & Catatan -->
                <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-slate-700/50 rounded-[2rem] p-8 shadow-sm">
                    <h3 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 flex items-center justify-center mr-3 shadow-sm border border-emerald-200 dark:border-emerald-800/50">
                            <i class="fas fa-sticky-note text-sm"></i>
                        </span>
                        Tujuan & Catatan
                    </h3>

                    <div class="space-y-5">
                        <!-- Tujuan -->
                        <div>
                            <label for="tujuan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Tujuan / Agenda</label>
                            <input type="text" name="tujuan" id="tujuan" value="{{ old('tujuan', $appointment->tujuan) }}"
                                   class="input-modern w-full px-4 py-3 text-sm" placeholder="Tuliskan tujuan penjemputan">
                            @error('tujuan') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label for="catatan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Catatan Khusus</label>
                            <textarea name="catatan" id="catatan" rows="4"
                                      class="input-modern w-full px-4 py-3 text-sm resize-none" placeholder="Masukkan catatan tambahan jika ada">{{ old('catatan', $appointment->catatan) }}</textarea>
                            @error('catatan') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Pengaturan Status (Sticky) -->
            <div class="space-y-6">
                <div class="sticky top-6">
                    <div class="glass-panel backdrop-blur-xl bg-indigo-50/50 dark:bg-indigo-900/20 border border-indigo-100/80 dark:border-indigo-800/50 rounded-[2rem] p-6 shadow-sm">
                        <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 mb-5 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 flex items-center justify-center mr-3 shadow-sm border border-indigo-200 dark:border-indigo-800/50">
                                <i class="fas fa-cog text-sm text-indigo-600 dark:text-indigo-400"></i>
                            </span>
                            Pengaturan Status
                        </h3>

                        <div class="space-y-5">
                            <!-- Jenis Appointment -->
                            <div>
                                <label for="appointment_type" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Jenis <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <select name="appointment_type" id="appointment_type" required
                                            class="input-modern w-full pl-4 pr-10 py-3 text-sm appearance-none cursor-pointer font-semibold">
                                        @foreach($types as $key => $type)
                                            <option value="{{ $key }}" {{ old('appointment_type', $appointment->appointment_type) == $key ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
                                </div>
                                @error('appointment_type') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Status Penjemputan <span class="text-rose-500">*</span></label>
                                <div class="relative group">
                                    <select name="status" id="status" required
                                            class="input-modern w-full pl-4 pr-10 py-3 text-sm appearance-none cursor-pointer font-semibold
                                                @if($appointment->status == 'selesai') text-emerald-600
                                                @elseif($appointment->status == 'dibatalkan') text-rose-600
                                                @elseif($appointment->status == 'dikonfirmasi') text-blue-600
                                                @else text-amber-600
                                                @endif">
                                        @foreach($statuses as $key => $status)
                                            <option value="{{ is_string($key) ? $key : $status }}" {{ old('status', $appointment->status) == (is_string($key) ? $key : $status) ? 'selected' : '' }}>
                                                {{ is_string($status) ? ucfirst($status) : $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
                                </div>
                                @error('status') <p class="mt-1.5 text-xs font-bold text-rose-500">{{ $message }}</p> @enderror
                                <p class="text-[11px] font-medium text-slate-500 mt-2">Mengubah status mungkin akan mengirimkan notifikasi kepada partisipan yang bersangkutan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Sticky Footer Action Bar -->
        <div class="mt-8 glass-panel border border-white/80 dark:border-slate-700/50 rounded-3xl shadow-[0_-4px_20px_rgb(0,0,0,0.05)] bg-white/90 dark:bg-slate-800/90 backdrop-blur-xl p-4 flex items-center justify-between sticky bottom-6 z-20 mx-1">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 ml-4 hidden md:flex items-center">
                <i class="fas fa-shield-alt mr-2 text-slate-400"></i> Periksa kembali kelengkapan data.
            </p>
            <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
                <a href="{{ route('admin.appointments.index') }}" class="px-6 py-2.5 bg-white hover:bg-slate-50 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 rounded-xl font-bold transition-all border border-slate-200 dark:border-slate-600 shadow-sm text-sm">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5 flex items-center text-sm">
                    <i class="fas fa-save mr-2"></i> Simpan Data Baru
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Modal Konfirmasi Edit (Optional, using Alpine logic if needed) -->
<script>
    // Validasi form atau interaksi JS jika dibutuhkan
</script>
@endsection
