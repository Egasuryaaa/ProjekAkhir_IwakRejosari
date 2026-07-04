@extends('admin.layouts.app')

@section('title', 'Customer Service')
@section('page-title', 'Customer Service')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 pb-12">
    <!-- Header Panel -->
    <div class="glass-panel backdrop-blur-xl bg-gradient-to-br from-indigo-600 to-blue-700 dark:from-indigo-900 dark:to-blue-900 rounded-[2rem] p-8 shadow-lg shadow-indigo-500/20 border border-white/20 relative overflow-hidden text-white">
        <div class="absolute top-0 right-0 p-8 opacity-10 pointer-events-none">
            <i class="fas fa-headset text-9xl"></i>
        </div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 flex items-center justify-center shadow-inner flex-shrink-0">
                    <i class="fas fa-comments text-4xl text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-black tracking-tight mb-1">Customer Service</h1>
                    <p class="text-indigo-100 font-medium">Balas pesan, keluhan, dan pertanyaan pengguna aplikasi</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4">
                <div class="text-right">
                    <p class="text-indigo-100 text-xs font-bold uppercase tracking-wider mb-0.5">Total Obrolan</p>
                    <p class="text-2xl font-black">{{ count($chats) }}</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="fas fa-inbox text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Chat List Panel -->
    <div class="glass-panel backdrop-blur-xl bg-white/80 dark:bg-slate-900/80 border border-white/60 dark:border-slate-700/50 rounded-[2rem] shadow-sm overflow-hidden">
        
        <!-- Toolbar -->
        <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-sm border border-blue-200 dark:border-blue-800/50">
                    <i class="fas fa-list-ul"></i>
                </div>
                <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-lg">Daftar Obrolan Pengguna</h3>
            </div>
        </div>

        <!-- Chat List -->
        <div class="p-0">
            @if(count($chats) > 0)
                <div class="divide-y divide-slate-100/80 dark:divide-slate-800/50">
                    @foreach($chats as $userId => $chat)
                        <a href="{{ route('admin.cs.show', $userId) }}" class="flex flex-col sm:flex-row sm:items-center justify-between p-6 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition duration-300 group relative">
                            <!-- Left: User Info & Last Message -->
                            <div class="flex items-start gap-4 mb-4 sm:mb-0">
                                <div class="relative mt-1">
                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-400 to-blue-600 flex items-center justify-center text-white font-black text-xl shadow-md border-2 border-white dark:border-slate-800">
                                        {{ strtoupper(substr($chat['user']->name, 0, 1)) }}
                                    </div>
                                    @if($chat['unread_count'] > 0)
                                        <span class="absolute -top-2 -right-2 w-6 h-6 bg-rose-500 border-2 border-white dark:border-slate-800 rounded-full flex items-center justify-center text-[10px] font-black text-white shadow-sm animate-pulse">
                                            {{ $chat['unread_count'] }}
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-extrabold text-slate-800 dark:text-slate-100 text-lg group-hover:text-blue-600 transition">{{ $chat['user']->name }}</h3>
                                        @if($chat['user']->roles)
                                            <div class="flex gap-1">
                                                @foreach($chat['user']->roles as $role)
                                                    @php
                                                        $roleName = $role->name;
                                                        $bgClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                                        
                                                        if ($roleName == 'pengepul') {
                                                            $bgClass = 'bg-amber-100 text-amber-700 border-amber-200';
                                                        } elseif ($roleName == 'pemilik_tambak') {
                                                            $bgClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                                        } elseif ($roleName == 'penjual_biasa') {
                                                            $bgClass = 'bg-blue-100 text-blue-700 border-blue-200';
                                                        }
                                                    @endphp
                                                    <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider border {{ $bgClass }}">
                                                        {{ str_replace('_', ' ', $roleName) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-2">
                                        <span><i class="fas fa-envelope mr-1 text-slate-400"></i>{{ $chat['user']->email ?? 'Tidak ada email' }}</span>
                                        <span><i class="fas fa-phone-alt mr-1 text-slate-400"></i>{{ $chat['user']->phone ?? 'Tidak ada telepon' }}</span>
                                    </div>

                                    <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800/50 inline-block max-w-full lg:max-w-xl">
                                        <p class="text-sm text-slate-600 dark:text-slate-300 truncate font-medium">
                                            @if($chat['last_message']->pengirim_id == auth()->id())
                                                <i class="fas fa-reply text-[10px] text-blue-500 mr-1.5 bg-blue-100 dark:bg-blue-900/40 p-1 rounded"></i>
                                            @endif
                                            {{ $chat['last_message']->isi ?: 'Mengirim sebuah gambar/lampiran' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Time & Action -->
                            <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2">
                                <div class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/50">
                                    <i class="far fa-clock text-[10px] text-slate-400 mr-1.5"></i>
                                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300">
                                        {{ \Carbon\Carbon::parse($chat['last_message']->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 font-bold text-sm group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm border border-blue-100 dark:border-blue-800/50 group-hover:shadow-blue-500/30">
                                    Balas <i class="fas fa-chevron-right ml-2 text-[10px]"></i>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <div class="relative w-24 h-24 mx-auto mb-6">
                        <div class="absolute inset-0 bg-blue-100 dark:bg-blue-900/40 rounded-full blur-xl animate-pulse"></div>
                        <div class="relative w-24 h-24 bg-white dark:bg-slate-800 border-4 border-slate-50 dark:border-slate-700 rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-check-circle text-emerald-400 text-4xl"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 dark:text-slate-100 mb-2">Semua Bersih!</h3>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">Saat ini belum ada obrolan atau keluhan dari pengguna.<br>Anda bisa bersantai sejenak.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
