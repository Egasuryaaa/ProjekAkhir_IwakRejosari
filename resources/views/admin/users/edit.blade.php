@extends('admin.layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 overflow-hidden">
        <div class="p-6 border-b border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar User
            </a>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Avatar Header -->
                <div class="flex items-center space-x-5 p-4 bg-slate-50/50 dark:bg-slate-800/30 border border-slate-100 dark:border-slate-700/50 rounded-2xl mb-6">
                    <div class="relative">
                        @if($user->avatar)
                            <img src="{{ Str::startsWith($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover shadow-md border-4 border-white dark:border-slate-700">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0ea5e9&color=fff&rounded=true&bold=true&size=200" alt="{{ $user->name }}" class="w-20 h-20 rounded-full shadow-md border-4 border-white dark:border-slate-700">
                        @endif
                        @if($user->is_banned)
                            <div class="absolute -bottom-1 -right-1 bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full border-2 border-white dark:border-slate-800">
                                BANNED
                            </div>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">{{ $user->name }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 border border-blue-200 dark:border-blue-800/50">
                                {{ ucfirst(str_replace('_', ' ', $user->getRoleDisplayName())) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Data Pribadi Section -->
                <div class="space-y-6">
                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-slate-700/50 pb-2">Data Personal</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative group">
                                <i class="fas fa-user absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                    class="input-modern w-full pl-12 pr-5 py-3.5 bg-white/90 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm hover:border-slate-300 @error('name') border-rose-500 focus:ring-rose-500/10 focus:border-rose-500 @enderror">
                            </div>
                            @error('name')
                                <p class="mt-1 text-sm text-rose-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Nomor Telepon
                            </label>
                            <div class="relative group">
                                <i class="fas fa-phone-alt absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                    class="input-modern w-full pl-12 pr-5 py-3.5 bg-white/90 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm hover:border-slate-300 @error('phone') border-rose-500 focus:ring-rose-500/10 focus:border-rose-500 @enderror">
                            </div>
                            @error('phone')
                                <p class="mt-1 text-sm text-rose-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative group">
                            <i class="fas fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="input-modern w-full pl-12 pr-5 py-3.5 bg-white/90 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm hover:border-slate-300 @error('email') border-rose-500 focus:ring-rose-500/10 focus:border-rose-500 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-rose-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Data Verifikasi (KYC) Section -->
                @php
                    $verification = $user->roleUpgradeRequests()->whereNotNull('foto_ktp')->orWhereNotNull('foto_wajah')->latest()->first();
                @endphp
                
                @if($verification)
                <div class="space-y-6 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 pb-2 border-b border-slate-100 dark:border-slate-700/50">
                        Dokumen Verifikasi Identitas
                        @if($verification->status == 'approved')
                            <span class="ml-2 inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">Terverifikasi</span>
                        @elseif($verification->status == 'pending')
                            <span class="ml-2 inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">Menunggu Verifikasi</span>
                        @else
                            <span class="ml-2 inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400">Ditolak</span>
                        @endif
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($verification->nik)
                            <div class="col-span-full">
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-1">Nomor Induk Kependudukan (NIK)</label>
                                <p class="text-slate-800 dark:text-slate-200 bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-100 dark:border-slate-700 font-mono">{{ $verification->nik }}</p>
                            </div>
                        @endif

                        @if($verification->foto_ktp)
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Foto KTP</label>
                                <div class="relative group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 aspect-[4/3]">
                                    <img src="{{ Str::startsWith($verification->foto_ktp, 'http') ? $verification->foto_ktp : asset('storage/' . $verification->foto_ktp) }}" alt="Foto KTP" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <a href="{{ Str::startsWith($verification->foto_ktp, 'http') ? $verification->foto_ktp : asset('storage/' . $verification->foto_ktp) }}" target="_blank" class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="bg-white/90 text-slate-800 px-4 py-2 rounded-lg font-bold text-sm shadow-lg"><i class="fas fa-search-plus mr-2"></i>Lihat Penuh</span>
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($verification->foto_wajah)
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Foto Wajah (Selfie)</label>
                                <div class="relative group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 aspect-[4/3]">
                                    <img src="{{ Str::startsWith($verification->foto_wajah, 'http') ? $verification->foto_wajah : asset('storage/' . $verification->foto_wajah) }}" alt="Foto Wajah" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    <a href="{{ Str::startsWith($verification->foto_wajah, 'http') ? $verification->foto_wajah : asset('storage/' . $verification->foto_wajah) }}" target="_blank" class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <span class="bg-white/90 text-slate-800 px-4 py-2 rounded-lg font-bold text-sm shadow-lg"><i class="fas fa-search-plus mr-2"></i>Lihat Penuh</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Roles Section -->
                <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Hak Akses</h4>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Peran (Roles) <span class="text-rose-500">*</span>
                    </label>
                    <div class="p-4 bg-blue-50/50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-900/30 rounded-2xl mb-4">
                        <p class="text-sm text-blue-600 dark:text-blue-400 font-medium flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Pengguna dapat memiliki lebih dari satu peran. Centang minimal satu peran yang sesuai.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($roles as $role)
                            <label class="relative flex items-center p-4 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all group has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/30 dark:has-[:checked]:bg-blue-900/10 shadow-sm">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                       {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                       class="w-5 h-5 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 transition-all">
                                <span class="ml-4">
                                    <span class="block font-bold text-slate-700 dark:text-slate-200 group-has-[:checked]:text-blue-700 dark:group-has-[:checked]:text-blue-400 transition-colors">
                                        @switch($role->name)
                                            @case('admin') <i class="fas fa-shield-alt text-rose-500 w-5 text-center mr-1"></i> @break
                                            @case('pembeli') <i class="fas fa-shopping-bag text-blue-500 w-5 text-center mr-1"></i> @break
                                            @case('penjual_biasa') <i class="fas fa-store text-emerald-500 w-5 text-center mr-1"></i> @break
                                            @case('pengepul') <i class="fas fa-truck text-purple-500 w-5 text-center mr-1"></i> @break
                                            @case('pemilik_tambak') <i class="fas fa-water text-cyan-500 w-5 text-center mr-1"></i> @break
                                        @endswitch
                                        {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('roles')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    @error('roles.*')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Keamanan</h4>
                    
                    <div class="p-4 bg-amber-50/50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/30 rounded-2xl mb-4">
                        <p class="text-sm text-amber-600 dark:text-amber-400 font-medium flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Kosongkan kolom password di bawah ini jika Anda tidak ingin mengubah password pengguna.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Password Baru
                            </label>
                            <div class="relative group">
                                <i class="fas fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                <input type="password" id="password" name="password"
                                    placeholder="Minimal 8 karakter"
                                    class="input-modern w-full pl-12 pr-5 py-3.5 bg-white/90 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm hover:border-slate-300 @error('password') border-rose-500 focus:ring-rose-500/10 focus:border-rose-500 @enderror">
                            </div>
                            @error('password')
                                <p class="mt-1 text-sm text-rose-500"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Confirmation -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                Konfirmasi Password Baru
                            </label>
                            <div class="relative group">
                                <i class="fas fa-check-circle absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Ulangi password baru"
                                    class="input-modern w-full pl-12 pr-5 py-3.5 bg-white/90 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700/80 rounded-2xl text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-800 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all shadow-sm hover:border-slate-300">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 pt-0 mt-8 flex items-center justify-end space-x-4">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-3 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all font-bold shadow-sm whitespace-nowrap">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 transition-all duration-300 flex items-center whitespace-nowrap">
                    <i class="fas fa-save mr-2"></i>Update Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
