@extends('admin.layouts.app')

@section('title', 'Detail & Edit Tambak Ikan')
@section('page-title', 'Detail Tambak')

@section('content')
@php
    $lokasiKoordinat = is_array($fishFarm->lokasi_koordinat ?? null)
        ? $fishFarm->lokasi_koordinat
        : [];

    $latitudeValue = old('latitude', $lokasiKoordinat['lat'] ?? null);
    $longitudeValue = old('longitude', $lokasiKoordinat['lng'] ?? null);
@endphp
<div class="max-w-6xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.fish-farms.index') }}" class="inline-flex items-center text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors font-semibold text-sm">
            <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-800 shadow-sm flex items-center justify-center mr-3 border border-slate-200 dark:border-slate-700">
                <i class="fas fa-arrow-left"></i>
            </div>
            Kembali ke Daftar Tambak
        </a>
    </div>

    <!-- Header Card -->
    <div class="glass-panel border border-white/80 dark:border-slate-700/50 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] mb-8 overflow-hidden bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl relative">
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/10 to-blue-500/10 dark:from-cyan-900/20 dark:to-blue-900/20 pointer-events-none"></div>
        <div class="px-8 py-8 relative z-10 flex flex-col md:flex-row items-center gap-6">
            @if($fishFarm->foto)
                <img src="{{ Storage::url($fishFarm->foto) }}" class="w-32 h-32 rounded-[2rem] object-cover border-4 border-white dark:border-slate-700 shadow-xl" alt="Foto">
            @else
                <div class="w-32 h-32 rounded-[2rem] bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/40 dark:to-teal-900/40 border-4 border-white dark:border-slate-700 shadow-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-water text-cyan-500 dark:text-cyan-400 text-5xl"></i>
                </div>
            @endif
            
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                    <h2 class="text-3xl font-extrabold text-slate-800 dark:text-slate-100">{{ $fishFarm->nama }}</h2>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-sm border mx-auto md:mx-0
                        @if($fishFarm->status == 'aktif') bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20
                        @else bg-red-100 text-red-700 border-red-200 dark:bg-red-500/10 dark:text-red-400 dark:border-red-500/20
                        @endif">
                        <span class="w-1.5 h-1.5 rounded-full mr-2
                            @if($fishFarm->status == 'aktif') bg-emerald-500
                            @else bg-red-500
                            @endif animate-pulse"></span>
                        {{ $fishFarm->status === 'tidak_aktif' ? 'Tidak Aktif' : ucfirst($fishFarm->status) }}
                    </span>
                </div>
                <p class="text-slate-500 dark:text-slate-400 font-semibold mb-3">
                    <i class="fas fa-user-circle mr-1.5 opacity-70"></i> Pemilik: {{ $fishFarm->user->name ?? 'N/A' }}
                </p>
                
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-4">
                    <div class="flex items-center text-sm font-bold text-slate-700 dark:text-slate-300 bg-white/50 dark:bg-slate-900/50 px-3 py-1.5 rounded-xl border border-white/60 dark:border-slate-700/50 shadow-sm">
                        <div class="w-6 h-6 rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-500 dark:text-indigo-400 flex items-center justify-center mr-2">
                            <i class="fas fa-fish text-[10px]"></i>
                        </div>
                        {{ $fishFarm->jenis_ikan ?? '-' }}
                    </div>
                    <div class="flex items-center text-sm font-bold text-slate-700 dark:text-slate-300 bg-white/50 dark:bg-slate-900/50 px-3 py-1.5 rounded-xl border border-white/60 dark:border-slate-700/50 shadow-sm">
                        <div class="w-6 h-6 rounded-lg bg-cyan-100 dark:bg-cyan-900/40 text-cyan-500 dark:text-cyan-400 flex items-center justify-center mr-2">
                            <i class="fas fa-ruler-combined text-[10px]"></i>
                        </div>
                        {{ $fishFarm->luas_tambak ?? 0 }} m²
                    </div>
                    <div class="flex items-center text-sm font-bold text-slate-700 dark:text-slate-300 bg-white/50 dark:bg-slate-900/50 px-3 py-1.5 rounded-xl border border-white/60 dark:border-slate-700/50 shadow-sm">
                        <div class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-500 dark:text-emerald-400 flex items-center justify-center mr-2">
                            <i class="fas fa-balance-scale text-[10px]"></i>
                        </div>
                        ~{{ number_format($fishFarm->estimated_production ?? 0, 0, ',', '.') }} kg Panen
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('admin.fish-farms.update', $fishFarm) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Main Info -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Informasi Dasar -->
                <div class="glass-panel border border-white/80 dark:border-slate-700/50 rounded-[2rem] shadow-sm bg-white/70 dark:bg-slate-800/70 p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                        <i class="fas fa-info-circle text-8xl"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-500 dark:text-blue-400 flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas fa-file-alt text-sm"></i>
                        </div>
                        Informasi Dasar
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2 md:col-span-1">
                            <label for="nama" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Nama Tambak <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $fishFarm->nama) }}" required class="input-modern w-full">
                        </div>
                        
                        <div class="col-span-2 md:col-span-1">
                            <label for="user_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Pemilik Tambak <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="user_id" id="user_id" required class="input-modern w-full appearance-none pr-10">
                                    <option value="">Pilih Pemilik</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id', $fishFarm->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="no_telepon" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">No. Telepon / Kontak <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-phone-alt text-slate-400 text-sm"></i>
                                </div>
                                <input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon', $fishFarm->no_telepon) }}" required class="input-modern w-full pl-10 @error('no_telepon') border-red-500 @enderror">
                            </div>
                            @error('no_telepon') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Status Operasional <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="status" id="status" required class="input-modern w-full appearance-none pr-10">
                                    <option value="aktif" {{ old('status', $fishFarm->status) == 'aktif' ? 'selected' : '' }}>Aktif Beroperasi</option>
                                    <option value="tidak_aktif" {{ old('status', $fishFarm->status) == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif / Maintenance</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kapasitas & Produksi -->
                <div class="glass-panel border border-white/80 dark:border-slate-700/50 rounded-[2rem] shadow-sm bg-white/70 dark:bg-slate-800/70 p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 pointer-events-none">
                        <i class="fas fa-chart-line text-8xl"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-500 dark:text-emerald-400 flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas fa-fish text-sm"></i>
                        </div>
                        Kapasitas & Produksi
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="jenis_ikan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Jenis Ikan <span class="text-red-500">*</span></label>
                            <input type="text" name="jenis_ikan" id="jenis_ikan" value="{{ old('jenis_ikan', $fishFarm->jenis_ikan) }}" required class="input-modern w-full @error('jenis_ikan') border-red-500 @enderror">
                            @error('jenis_ikan') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="banyak_bibit" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Jumlah Bibit <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" min="1" name="banyak_bibit" id="banyak_bibit" value="{{ old('banyak_bibit', $fishFarm->banyak_bibit) }}" required class="input-modern w-full pr-12 @error('banyak_bibit') border-red-500 @enderror">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs font-bold">ekor</span>
                                </div>
                            </div>
                            @error('banyak_bibit') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="luas_tambak" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Luas Lahan <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" step="0.01" min="0.01" name="luas_tambak" id="luas_tambak" value="{{ old('luas_tambak', $fishFarm->luas_tambak) }}" required class="input-modern w-full pr-10 @error('luas_tambak') border-red-500 @enderror">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs font-bold">m²</span>
                                </div>
                            </div>
                            @error('luas_tambak') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Location & Media -->
            <div class="space-y-8">
                
                <!-- Lokasi -->
                <div class="glass-panel border border-white/80 dark:border-slate-700/50 rounded-[2rem] shadow-sm bg-white/70 dark:bg-slate-800/70 p-8">
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <div class="w-8 h-8 rounded-xl bg-rose-100 dark:bg-rose-900/40 text-rose-500 dark:text-rose-400 flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas fa-map-marker-alt text-sm"></i>
                        </div>
                        Detail Lokasi
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label for="alamat" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat" id="alamat" rows="3" required class="input-modern w-full resize-none @error('alamat') border-red-500 @enderror">{{ old('alamat', $fishFarm->alamat) }}</textarea>
                            @error('alamat') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Latitude</label>
                                <input type="number" step="any" name="latitude" id="latitude" value="{{ $latitudeValue }}" class="input-modern w-full text-sm">
                            </div>
                            <div>
                                <label for="longitude" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Longitude</label>
                                <input type="number" step="any" name="longitude" id="longitude" value="{{ $longitudeValue }}" class="input-modern w-full text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media & Deskripsi -->
                <div class="glass-panel border border-white/80 dark:border-slate-700/50 rounded-[2rem] shadow-sm bg-white/70 dark:bg-slate-800/70 p-8">
                    <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 mb-6 flex items-center">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-500 dark:text-purple-400 flex items-center justify-center mr-3 shadow-sm">
                            <i class="fas fa-camera text-sm"></i>
                        </div>
                        Media & Catatan
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label for="foto" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Update Foto Tambak</label>
                            <input type="file" name="foto" id="foto" accept="image/*" class="input-modern w-full p-2.5 @error('foto') border-red-500 @enderror">
                            <p class="text-[10px] font-semibold text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
                            @error('foto') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Catatan Tambahan</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="input-modern w-full resize-none">{{ old('deskripsi', $fishFarm->deskripsi) }}</textarea>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Sticky Footer Actions -->
        <div class="mt-8 glass-panel border border-white/80 dark:border-slate-700/50 rounded-3xl shadow-lg bg-white/80 dark:bg-slate-800/80 backdrop-blur-xl p-4 flex items-center justify-between sticky bottom-6 z-20">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 ml-4 hidden md:block">
                <i class="fas fa-shield-alt mr-1"></i> Periksa kembali data sebelum menyimpan.
            </p>
            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <a href="{{ route('admin.fish-farms.index') }}" class="px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 rounded-xl font-bold transition-all border border-slate-200 dark:border-slate-600 shadow-sm">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5 flex items-center">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>
@endsection
