@extends('admin.layouts.app')

@section('title', 'Tambah Tambak Ikan')
@section('page-title', 'Tambah Tambak')

@section('content')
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
            <div class="w-32 h-32 rounded-[2rem] bg-gradient-to-br from-cyan-100 to-teal-100 dark:from-cyan-900/40 dark:to-teal-900/40 border-4 border-white dark:border-slate-700 shadow-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-plus text-cyan-500 dark:text-cyan-400 text-5xl"></i>
            </div>
            
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-3xl font-extrabold text-slate-800 dark:text-slate-100 mb-2">Tambak Ikan Baru</h2>
                <p class="text-slate-500 dark:text-slate-400 font-semibold max-w-xl mx-auto md:mx-0">
                    Lengkapi formulir di bawah ini untuk mendaftarkan lahan tambak baru ke dalam sistem. Data ini akan membantu pengepul menemukan lokasi yang tepat.
                </p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('admin.fish-farms.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required placeholder="Contoh: Tambak Lele Makmur" class="input-modern w-full @error('nama') border-red-500 @enderror">
                            @error('nama') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>
                        
                        <div class="col-span-2 md:col-span-1">
                            <label for="user_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Pemilik Tambak <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="user_id" id="user_id" required class="input-modern w-full appearance-none pr-10 @error('user_id') border-red-500 @enderror">
                                    <option value="">Pilih Pemilik</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                            </div>
                            @error('user_id') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="no_telepon" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">No. Telepon / Kontak <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-phone-alt text-slate-400 text-sm"></i>
                                </div>
                                <input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon') }}" required placeholder="08xxxxxxxxxx" class="input-modern w-full pl-10 @error('no_telepon') border-red-500 @enderror">
                            </div>
                            @error('no_telepon') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Status Operasional <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="status" id="status" required class="input-modern w-full appearance-none pr-10">
                                    <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif Beroperasi</option>
                                    <option value="tidak_aktif" {{ old('status') == 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif / Maintenance</option>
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
                            <input type="text" name="jenis_ikan" id="jenis_ikan" value="{{ old('jenis_ikan') }}" required placeholder="Contoh: Nila" class="input-modern w-full @error('jenis_ikan') border-red-500 @enderror">
                            @error('jenis_ikan') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="banyak_bibit" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Jumlah Bibit <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" min="1" name="banyak_bibit" id="banyak_bibit" value="{{ old('banyak_bibit') }}" required placeholder="0" class="input-modern w-full pr-12 @error('banyak_bibit') border-red-500 @enderror">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-xs font-bold">ekor</span>
                                </div>
                            </div>
                            @error('banyak_bibit') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="luas_tambak" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Luas Lahan <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" step="0.01" min="0.01" name="luas_tambak" id="luas_tambak" value="{{ old('luas_tambak') }}" required placeholder="0.0" class="input-modern w-full pr-10 @error('luas_tambak') border-red-500 @enderror">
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
                            <textarea name="alamat" id="alamat" rows="3" required placeholder="Alamat lengkap lokasi tambak..." class="input-modern w-full resize-none @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>
                            @error('alamat') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Latitude</label>
                                <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="-6.2088" class="input-modern w-full text-sm">
                            </div>
                            <div>
                                <label for="longitude" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Longitude</label>
                                <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="106.8456" class="input-modern w-full text-sm">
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
                            <label for="foto" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Foto Tambak</label>
                            <input type="file" name="foto" id="foto" accept="image/*" class="input-modern w-full p-2.5 @error('foto') border-red-500 @enderror">
                            @error('foto') <p class="mt-1.5 text-xs font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Catatan Tambahan</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" placeholder="Keterangan tambahan..." class="input-modern w-full resize-none">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Sticky Footer Actions -->
        <div class="mt-8 glass-panel border border-white/80 dark:border-slate-700/50 rounded-3xl shadow-lg bg-white/80 dark:bg-slate-800/80 backdrop-blur-xl p-4 flex items-center justify-between sticky bottom-6 z-20">
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 ml-4 hidden md:block">
                <i class="fas fa-shield-alt mr-1"></i> Periksa kembali kelengkapan data.
            </p>
            <div class="flex items-center space-x-4 w-full md:w-auto justify-end">
                <a href="{{ route('admin.fish-farms.index') }}" class="px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 rounded-xl font-bold transition-all border border-slate-200 dark:border-slate-600 shadow-sm">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5 flex items-center">
                    <i class="fas fa-save mr-2"></i> Simpan Data Baru
                </button>
            </div>
        </div>

    </form>
</div>
@endsection
