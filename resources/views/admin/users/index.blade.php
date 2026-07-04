@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Pengguna')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-extrabold bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent tracking-tight">Daftar Pengguna</h2>
        <p class="text-slate-500 dark:text-slate-400 mt-1.5 font-medium flex items-center">
            <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span>
            Total {{ $users->total() }} pengguna terdaftar
        </p>
    </div>
    <a href="{{ route('admin.users.create') }}"
       class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-2xl font-bold shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 transition-all duration-300">
        <i class="fas fa-plus mr-2.5"></i>
        Tambah Pengguna
    </a>
</div>

<!-- Search & Filter -->
<div class="glass-panel backdrop-blur-xl bg-white/60 dark:bg-slate-800/60 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 p-4 mb-8 relative overflow-hidden">
    <!-- Subtle gradient background for the filter block -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50/40 via-transparent to-purple-50/40 dark:from-blue-900/10 dark:to-purple-900/10 pointer-events-none"></div>
    
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col lg:flex-row gap-3 relative z-10">
        <div class="flex-1 relative group">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, email, atau telepon..."
                   class="input-modern w-full pl-12 pr-4 py-3 text-sm">
        </div>
        <div class="w-full lg:w-56 relative group">
            <i class="fas fa-layer-group absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-400 group-focus-within:text-blue-500 transition-colors z-10"></i>
            <select name="role" onchange="this.form.submit()" class="input-modern w-full pl-12 pr-10 py-3 appearance-none text-sm cursor-pointer shadow-sm hover:border-slate-300 dark:hover:border-slate-600 transition-all">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>
            <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none z-10"></i>
        </div>
        
        <!-- Hidden submit button so pressing Enter in the search box still works natively -->
        <button type="submit" class="hidden">Filter</button>

        @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users.index') }}" class="px-5 py-3 bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-800 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 dark:hover:text-white rounded-2xl font-bold transition-all flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 shadow-sm whitespace-nowrap group">
                <i class="fas fa-undo-alt mr-2 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-colors"></i>Reset
            </a>
        @endif
    </form>
</div>

<!-- Users Table -->
<div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] border border-white/60 dark:border-slate-700/50 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-transparent to-slate-50/50 dark:to-slate-700/30 border-b border-slate-100/60 dark:border-slate-700/50">
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Telepon</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Bergabung</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($users as $user)
                    <tr class="table-row-hover transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($user->avatar)
                                    <img src="{{ Str::startsWith($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover shadow-sm border border-slate-200 dark:border-slate-700">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0ea5e9&color=fff&rounded=true&bold=true&size=100" alt="{{ $user->name }}" class="w-10 h-10 rounded-full shadow-sm border border-slate-200 dark:border-slate-700">
                                @endif
                                <div class="ml-3">
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">{{ $user->name }}
                                        @if($user->is_banned)
                                            <span class="ml-2 inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">Banned</span>
                                        @endif
                                        @if($user->is_suspended)
                                            <span class="ml-2 inline-flex px-2 py-0.5 text-[10px] font-bold rounded bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400" title="Hak transaksi ditangguhkan">Suspended</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 dark:text-slate-300">{{ $user->email }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-600 dark:text-slate-300">{{ $user->phone ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($user->roles as $role)
                                    <span class="inline-flex px-2.5 py-1 text-xs font-medium rounded-full
                                        @if($role->name == 'admin') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                        @elseif($role->name == 'pembeli') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                        @elseif($role->name == 'penjual_biasa') bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400
                                        @elseif($role->name == 'pengepul') bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400
                                        @elseif($role->name == 'pemilik_tambak') bg-cyan-100 text-cyan-700 dark:bg-cyan-900/30 dark:text-cyan-400
                                        @else bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300
                                        @endif">
                                        {{ ucwords(str_replace('_', ' ', $role->name)) }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-slate-500 dark:text-slate-400 text-sm">{{ $user->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="p-2 text-sky-600 hover:bg-sky-50 dark:hover:bg-sky-900/30 rounded-lg transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST"
                                          @submit.prevent="showConfirm('{{ $user->is_banned ? 'Buka Blokir' : 'Blokir' }} Pengguna', 'Yakin ingin {{ $user->is_banned ? 'membuka blokir' : 'memblokir' }} user ini?', $el)">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-900/30 rounded-lg transition" title="{{ $user->is_banned ? 'Unban' : 'Ban' }}">
                                            <i class="fas {{ $user->is_banned ? 'fa-unlock' : 'fa-ban' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.toggle-suspend', $user) }}" method="POST"
                                          @submit.prevent="showConfirm('{{ $user->is_suspended ? 'Buka Suspend' : 'Suspend' }} Pengguna', 'Yakin ingin {{ $user->is_suspended ? 'membuka suspend (hak transaksi)' : 'men-suspend (hak transaksi)' }} user ini?', $el)">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2 text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-900/30 rounded-lg transition" title="{{ $user->is_suspended ? 'Unsuspend' : 'Suspend' }}">
                                            <i class="fas {{ $user->is_suspended ? 'fa-play' : 'fa-pause' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                          @submit.prevent="showConfirm('Hapus Pengguna', 'Yakin ingin menghapus user ini? Data yang sudah dihapus tidak bisa dikembalikan.', $el)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-users text-slate-400 text-3xl"></i>
                                </div>
                                <p class="text-slate-500 font-medium">Tidak ada pengguna ditemukan</p>
                                <p class="text-slate-400 text-sm mt-1">Coba ubah filter pencarian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="px-6 py-4 border-t border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 backdrop-blur-md">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
