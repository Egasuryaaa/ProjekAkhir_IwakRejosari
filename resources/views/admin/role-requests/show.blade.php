@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan - ' . $roleRequest->nama_lengkap)
@section('page-title', 'Detail Pengajuan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 pb-24">
    <!-- Header Navigation -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('admin.role-requests.index') }}" class="inline-flex items-center text-sm font-bold text-slate-500 hover:text-purple-600 dark:text-slate-400 dark:hover:text-purple-400 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Pengajuan
        </a>
    </div>

    <!-- Status Banner -->
    @php
        $bannerClass = 'from-amber-500 to-orange-600 shadow-amber-500/20';
        $iconClass = 'fa-clock text-amber-100';
        $statusTitle = 'Menunggu Persetujuan';
        $statusDesc = 'Pengajuan ini sedang menunggu tinjauan dan keputusan dari Admin.';
        
        if ($roleRequest->status == 'approved') {
            $bannerClass = 'from-emerald-500 to-teal-600 shadow-emerald-500/20';
            $iconClass = 'fa-check-circle text-emerald-100';
            $statusTitle = 'Pengajuan Disetujui';
            $statusDesc = 'Disetujui oleh ' . ($roleRequest->reviewer->name ?? 'Admin') . ' pada ' . ($roleRequest->reviewed_at ? $roleRequest->reviewed_at->format('d M Y H:i') : '-');
        } elseif ($roleRequest->status == 'rejected') {
            $bannerClass = 'from-rose-500 to-red-600 shadow-rose-500/20';
            $iconClass = 'fa-times-circle text-rose-100';
            $statusTitle = 'Pengajuan Ditolak';
            $statusDesc = 'Ditolak oleh ' . ($roleRequest->reviewer->name ?? 'Admin') . ' pada ' . ($roleRequest->reviewed_at ? $roleRequest->reviewed_at->format('d M Y H:i') : '-');
        }
    @endphp

    <div class="glass-panel backdrop-blur-xl bg-gradient-to-br {{ $bannerClass }} rounded-[2rem] p-6 shadow-lg border border-white/20 relative overflow-hidden flex items-center gap-5 text-white">
        <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center flex-shrink-0 shadow-inner">
            <i class="fas {{ $iconClass }} text-3xl"></i>
        </div>
        <div class="relative z-10">
            <h2 class="text-2xl font-black tracking-tight mb-1">{{ $statusTitle }}</h2>
            <p class="text-white/80 font-medium">{{ $statusDesc }}</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Kolom Kiri: Informasi -->
        <div class="space-y-6">
            <!-- Informasi Pemohon -->
            <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] p-6 sm:p-8 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-blue-500"></div>
                <h3 class="text-xl font-black text-slate-800 dark:text-slate-100 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    Informasi Pemohon
                </h3>
                
                <div class="space-y-5">
                    <!-- User Profile Info -->
                    <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white font-black text-xl shadow-md">
                            {{ strtoupper(substr($roleRequest->user->name ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-black text-slate-800 dark:text-slate-200 text-lg">{{ $roleRequest->user->name ?? '-' }}</p>
                            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $roleRequest->user->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Nama Sesuai KTP</p>
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->nama_lengkap }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Nomor Induk Kependudukan (NIK)</p>
                            <p class="font-bold text-slate-800 dark:text-slate-200 font-mono">{{ $roleRequest->nik ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">No. Telepon</p>
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->no_telepon }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Peran Saat Ini</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($roleRequest->user->roles as $role)
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                        {{ str_replace('_', ' ', $role->name) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Pengajuan -->
            <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] p-6 sm:p-8 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full bg-purple-500"></div>
                <h3 class="text-xl font-black text-slate-800 dark:text-slate-100 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    Detail Pengajuan
                </h3>

                <div class="space-y-5">
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Peran yang Diajukan</p>
                        @php
                            $roleName = $roleRequest->requested_role;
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
                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-black uppercase tracking-wider border {{ $bgClass }} shadow-sm">
                            <i class="fas {{ $icon }} mr-2"></i>
                            {{ $roleRequest->requested_role_display }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-2 md:col-span-1">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Nama Toko / Usaha</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->nama_toko ?? '-' }}</p>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Tanggal Diajukan</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <div class="col-span-2">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Alamat Lengkap</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->alamat }}</p>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Kota</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->kota }}</p>
                            </div>
                            <div class="col-span-2 md:col-span-1">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Provinsi</p>
                                <p class="font-bold text-slate-800 dark:text-slate-200">{{ $roleRequest->provinsi }}</p>
                            </div>
                        </div>
                    </div>

                    @if($roleRequest->alasan_pengajuan)
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Alasan / Motivasi Pengajuan</p>
                        <div class="p-4 bg-purple-50 dark:bg-purple-900/10 border border-purple-100 dark:border-purple-800/30 rounded-2xl">
                            <p class="font-medium text-purple-800 dark:text-purple-300 italic">"{{ $roleRequest->alasan_pengajuan }}"</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Catatan Admin (Jika sudah direview) -->
            @if($roleRequest->catatan_admin)
            <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] p-6 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 w-2 h-full {{ $roleRequest->status == 'approved' ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>
                <h3 class="text-lg font-black text-slate-800 dark:text-slate-100 mb-3 flex items-center gap-2">
                    <i class="fas fa-clipboard-check {{ $roleRequest->status == 'approved' ? 'text-emerald-500' : 'text-rose-500' }}"></i> Catatan Admin
                </h3>
                <p class="font-medium text-slate-700 dark:text-slate-300">{{ $roleRequest->catatan_admin }}</p>
            </div>
            @endif
        </div>

        <!-- Kolom Kanan: Dokumen & Foto -->
        <div class="space-y-6">
            @if($roleRequest->foto_ktp || $roleRequest->foto_wajah)
            <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] p-6 sm:p-8 shadow-sm h-full flex flex-col">
                <h3 class="text-xl font-black text-slate-800 dark:text-slate-100 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i class="fas fa-id-card"></i>
                    </div>
                    Dokumen Identitas
                </h3>

                <div class="flex-1 space-y-6">
                    <!-- Peringatan Visual -->
                    <div class="p-4 bg-emerald-50 dark:bg-emerald-900/10 border border-emerald-200 dark:border-emerald-800/30 rounded-2xl flex items-start gap-3">
                        <i class="fas fa-shield-alt text-emerald-500 text-lg mt-0.5"></i>
                        <div>
                            <p class="font-bold text-emerald-800 dark:text-emerald-400 text-sm">Verifikasi Keamanan</p>
                            <p class="text-xs font-medium text-emerald-700 dark:text-emerald-500 mt-1">Pastikan foto wajah pemohon (selfie) benar-benar sama dan cocok dengan foto yang ada pada Kartu Tanda Penduduk (KTP).</p>
                        </div>
                    </div>

                    <!-- Foto KTP -->
                    @if($roleRequest->foto_ktp)
                    <div class="space-y-2">
                        <p class="text-sm font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider flex items-center gap-2">
                            <i class="far fa-address-card text-slate-400"></i> Foto KTP Fisik
                        </p>
                        <div class="rounded-2xl overflow-hidden border-4 border-slate-100 dark:border-slate-800 shadow-md group relative">
                            <img src="{{ asset('storage/' . $roleRequest->foto_ktp) }}"
                                 alt="Foto KTP"
                                 class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Foto+KTP+Tidak+Tersedia'">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                                <a href="{{ asset('storage/' . $roleRequest->foto_ktp) }}" target="_blank" class="px-4 py-2 bg-white text-slate-800 rounded-xl font-bold shadow-lg">Lihat Ukuran Penuh</a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Foto Wajah -->
                    @if($roleRequest->foto_wajah)
                    <div class="space-y-2">
                        <p class="text-sm font-black text-slate-700 dark:text-slate-300 uppercase tracking-wider flex items-center gap-2 mt-4">
                            <i class="fas fa-camera text-slate-400"></i> Foto Selfie Bersama KTP
                        </p>
                        <div class="rounded-2xl overflow-hidden border-4 border-slate-100 dark:border-slate-800 shadow-md group relative">
                            <img src="{{ asset('storage/' . $roleRequest->foto_wajah) }}"
                                 alt="Foto Wajah"
                                 class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105"
                                 onerror="this.src='https://via.placeholder.com/600x400?text=Foto+Wajah+Tidak+Tersedia'">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                                <a href="{{ asset('storage/' . $roleRequest->foto_wajah) }}" target="_blank" class="px-4 py-2 bg-white text-slate-800 rounded-xl font-bold shadow-lg">Lihat Ukuran Penuh</a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Sticky Footer Action Bar for Pending Requests -->
    @if($roleRequest->isPending())
    <div class="mt-8 glass-panel border border-white/80 dark:border-slate-700/50 rounded-3xl shadow-[0_-4px_20px_rgb(0,0,0,0.05)] bg-white/90 dark:bg-slate-800/90 backdrop-blur-xl p-4 sm:p-6 sticky bottom-6 z-20 mx-1 flex flex-col md:flex-row items-center justify-between gap-6" x-data="{ approveModalOpen: false, rejectModalOpen: false }">
        
        <div class="flex items-center gap-3 w-full md:w-auto">
            <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center flex-shrink-0 animate-bounce">
                <i class="fas fa-question text-xl"></i>
            </div>
            <div>
                <p class="font-black text-slate-800 dark:text-slate-100">Ambil Keputusan</p>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Setujui atau tolak pengajuan peran ini dengan cermat.</p>
            </div>
        </div>

        <div class="flex items-center space-x-3 w-full md:w-auto justify-end">
            <!-- Tombol Tolak -->
            <button type="button" @click="rejectModalOpen = true" class="px-6 py-3 bg-white hover:bg-rose-50 text-rose-600 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-rose-400 rounded-xl font-bold transition-all border border-rose-200 dark:border-slate-600 shadow-sm flex items-center min-w-[140px] justify-center">
                <i class="fas fa-times-circle mr-2"></i> Tolak
            </button>
            
            <!-- Tombol Setuju -->
            <button type="button" @click="approveModalOpen = true" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-xl font-bold shadow-lg shadow-emerald-500/30 transition-all hover:-translate-y-0.5 flex items-center min-w-[140px] justify-center">
                <i class="fas fa-check-circle mr-2"></i> Setujui
            </button>
        </div>

        <!-- Modal Setuju -->
        <template x-teleport="body">
            <div x-show="approveModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="approveModalOpen = false" x-transition.opacity></div>
                <div class="relative bg-white dark:bg-slate-800 rounded-[2rem] shadow-2xl w-full max-w-md p-6 sm:p-8 transform transition-all" x-transition.scale.origin.bottom>
                    <div class="w-16 h-16 rounded-full bg-emerald-100 dark:bg-emerald-900/30 text-emerald-500 flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-white dark:border-slate-800 shadow-sm -mt-12">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100 mb-2 text-center">Setujui Pengajuan?</h3>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400 text-center mb-6">Peran <strong>{{ $roleRequest->requested_role_display }}</strong> akan langsung ditambahkan ke akun <strong>{{ $roleRequest->user->name ?? 'pengguna ini' }}</strong>.</p>
                    
                    <form action="{{ route('admin.role-requests.approve', $roleRequest) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-6">
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Catatan Admin (Opsional)</label>
                            <textarea name="catatan_admin" rows="3" class="input-modern w-full resize-none bg-slate-50 dark:bg-slate-900" placeholder="Pesan selamat atau informasi tambahan untuk pengguna..."></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" @click="approveModalOpen = false" class="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition">Batal</button>
                            <button type="submit" class="flex-1 px-4 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-xl transition shadow-lg shadow-emerald-500/30">Ya, Setujui</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>

        <!-- Modal Tolak -->
        <template x-teleport="body">
            <div x-show="rejectModalOpen" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="rejectModalOpen = false" x-transition.opacity></div>
                <div class="relative bg-white dark:bg-slate-800 rounded-[2rem] shadow-2xl w-full max-w-md p-6 sm:p-8 transform transition-all" x-transition.scale.origin.bottom>
                    <div class="w-16 h-16 rounded-full bg-rose-100 dark:bg-rose-900/30 text-rose-500 flex items-center justify-center text-2xl mx-auto mb-4 border-4 border-white dark:border-slate-800 shadow-sm -mt-12">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 dark:text-slate-100 mb-2 text-center">Tolak Pengajuan?</h3>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400 text-center mb-6">Silakan berikan alasan yang jelas agar pengguna dapat memperbaikinya nanti.</p>
                    
                    <form action="{{ route('admin.role-requests.reject', $roleRequest) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-6">
                            <label class="block text-xs font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Alasan Penolakan <span class="text-rose-500">*</span></label>
                            <textarea name="catatan_admin" rows="3" required class="input-modern w-full resize-none bg-slate-50 dark:bg-slate-900" placeholder="Contoh: Foto KTP buram, atau nama di KTP tidak sesuai dengan nama akun..."></textarea>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" @click="rejectModalOpen = false" class="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition">Batal</button>
                            <button type="submit" class="flex-1 px-4 py-3 bg-rose-500 hover:bg-rose-600 text-white font-bold rounded-xl transition shadow-lg shadow-rose-500/30">Ya, Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
    @endif
</div>
@endsection
