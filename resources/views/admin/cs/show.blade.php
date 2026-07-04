@extends('admin.layouts.app')

@section('title', 'Chat dengan ' . $user->name)
@section('page-title', 'Detail Obrolan CS')

@section('content')
<div class="max-w-5xl mx-auto pb-6">
    <div class="glass-panel backdrop-blur-xl bg-white/90 dark:bg-slate-900/90 border border-white/60 dark:border-slate-700/50 rounded-[2rem] shadow-card flex flex-col relative overflow-hidden" style="height: calc(100vh - 140px);">
        
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23000000\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

        <!-- Chat Header -->
        <div class="p-4 sm:p-6 border-b border-slate-100/80 dark:border-slate-800 flex items-center justify-between bg-white/50 dark:bg-slate-800/50 backdrop-blur-md rounded-t-[2rem] z-10 shrink-0">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.cs.index') }}" class="w-10 h-10 flex items-center justify-center bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 rounded-xl transition-colors tooltip" title="Kembali">
                    <i class="fas fa-arrow-left"></i>
                </a>
                
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-400 to-blue-600 flex items-center justify-center text-white font-black text-lg shadow-md border-2 border-white dark:border-slate-700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full"></div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-extrabold text-slate-800 dark:text-slate-100">{{ $user->name }}</h2>
                            @if($user->roles)
                                <div class="flex gap-1">
                                    @foreach($user->roles as $role)
                                        @php
                                            $roleName = $role->name;
                                            $bgClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                            if ($roleName == 'pengepul') $bgClass = 'bg-amber-100 text-amber-700 border-amber-200';
                                            elseif ($roleName == 'pemilik_tambak') $bgClass = 'bg-emerald-100 text-emerald-700 border-emerald-200';
                                            elseif ($roleName == 'penjual_biasa') $bgClass = 'bg-blue-100 text-blue-700 border-blue-200';
                                        @endphp
                                        <span class="px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-wider border {{ $bgClass }}">
                                            {{ str_replace('_', ' ', $roleName) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 mt-0.5 text-xs text-slate-500 dark:text-slate-400 font-medium">
                            <span><i class="fas fa-envelope mr-1"></i>{{ $user->email }}</span>
                            <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                            <span><i class="fas fa-phone-alt mr-1"></i>{{ $user->phone ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="w-10 h-10 flex items-center justify-center bg-slate-50 hover:bg-slate-100 dark:bg-slate-800/50 dark:hover:bg-slate-700 text-slate-400 rounded-xl transition-colors">
                <i class="fas fa-ellipsis-v"></i>
            </button>
        </div>

        <!-- Chat Messages -->
        <div class="flex-1 p-4 sm:p-6 overflow-y-auto z-10 scroll-smooth custom-scrollbar" id="chat-container">
            @if(count($messages) > 0)
                <div class="space-y-4 flex flex-col">
                    @php $lastDate = null; @endphp
                    @foreach($messages as $msg)
                        @php 
                            $isAdmin = $msg->pengirim_id == auth()->id(); 
                            $msgDate = \Carbon\Carbon::parse($msg->created_at)->format('Y-m-d');
                        @endphp
                        
                        <!-- Date Separator -->
                        @if($lastDate !== $msgDate)
                            <div class="flex justify-center my-4">
                                <span class="px-3 py-1 bg-slate-200/50 dark:bg-slate-800/50 backdrop-blur-sm text-[10px] font-bold text-slate-500 uppercase tracking-widest rounded-full">
                                    {{ \Carbon\Carbon::parse($msg->created_at)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                            @php $lastDate = $msgDate; @endphp
                        @endif

                        <div class="flex {{ $isAdmin ? 'justify-end' : 'justify-start' }} group/msg">
                            <div class="max-w-[80%] lg:max-w-[65%] flex flex-col {{ $isAdmin ? 'items-end' : 'items-start' }}">
                                <div class="relative group">
                                    <div class="px-5 py-3.5 rounded-2xl shadow-sm
                                        {{ $isAdmin 
                                            ? 'bg-gradient-to-br from-blue-500 to-indigo-600 text-white rounded-br-sm' 
                                            : 'bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-800 dark:text-slate-200 rounded-bl-sm' }}">
                                        <p class="text-[14px] leading-relaxed whitespace-pre-wrap">{{ $msg->isi }}</p>
                                    </div>
                                    
                                    <!-- Timestamp & Status -->
                                    <div class="flex items-center gap-1 mt-1 px-1 opacity-60 group-hover/msg:opacity-100 transition-opacity {{ $isAdmin ? 'justify-end' : 'justify-start' }}">
                                        <span class="text-[10px] font-bold text-slate-400">
                                            {{ \Carbon\Carbon::parse($msg->created_at)->format('H:i') }}
                                        </span>
                                        @if($isAdmin)
                                            <i class="fas fa-check-double text-[10px] text-blue-400"></i>
                                        @endif

                                        <form action="{{ route('admin.cs.destroy', $msg->id) }}" method="POST" class="inline-block ml-2" onsubmit="confirmDelete(event, this);">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600 focus:outline-none transition-colors" title="Hapus pesan">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-full flex flex-col items-center justify-center text-center">
                    <div class="w-24 h-24 bg-blue-50 dark:bg-blue-900/20 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-hand-sparkles text-4xl text-blue-400"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100 mb-2">Mulai Percakapan</h3>
                    <p class="text-slate-500 dark:text-slate-400 font-medium text-sm">Kirim pesan sambutan kepada {{ $user->name }}.</p>
                </div>
            @endif
        </div>

        <!-- Chat Input -->
        <div class="p-4 sm:p-5 bg-white/80 dark:bg-slate-800/80 backdrop-blur-md border-t border-slate-100/80 dark:border-slate-700/50 rounded-b-[2rem] z-10 shrink-0">
            <form action="{{ route('admin.cs.reply', $user->id) }}" method="POST" class="flex items-end gap-3" id="chat-form">
                @csrf
                <button type="button" class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-slate-50 hover:bg-slate-100 dark:bg-slate-900 dark:hover:bg-slate-700 text-slate-400 rounded-2xl transition border border-slate-200 dark:border-slate-600">
                    <i class="fas fa-paperclip"></i>
                </button>
                
                <div class="flex-1 relative bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl focus-within:ring-2 focus-within:ring-blue-500/20 focus-within:border-blue-500 transition-all overflow-hidden flex items-end">
                    <textarea name="message" id="message-input" rows="1" required
                           class="w-full bg-transparent text-slate-700 dark:text-slate-200 text-sm py-3.5 pl-4 pr-4 outline-none resize-none min-h-[48px] max-h-[120px] custom-scrollbar"
                           placeholder="Ketik balasan untuk {{ $user->name }}..."></textarea>
                </div>
                
                <button type="submit" class="w-12 h-12 flex-shrink-0 flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-2xl shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5">
                    <i class="fas fa-paper-plane ml-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: #475569;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(event, form) {
        event.preventDefault();
        Swal.fire({
            title: 'Hapus Pesan?',
            text: "Pesan ini akan dihapus permanen dan tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl',
                cancelButton: 'rounded-xl'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('chat-container');
        const textarea = document.getElementById('message-input');
        
        // Auto-scroll to bottom
        if(container) {
            container.scrollTop = container.scrollHeight;
        }

        // Auto-resize textarea
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Submit on Enter (prevent default new line), Shift+Enter for new line
        textarea.addEventListener('keydown', function(e) {
            if(e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                if(this.value.trim() !== '') {
                    document.getElementById('chat-form').submit();
                }
            }
        });

        // Polling setiap 3 detik untuk pesan baru
        setInterval(function() {
            fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('chat-container').innerHTML;
                
                const currentContainer = document.getElementById('chat-container');
                // Cek jika ada pesan baru dengan membandingkan jumlah elemen
                const currentMsgCount = currentContainer.querySelectorAll('.group\\/msg').length;
                const newMsgCount = doc.getElementById('chat-container').querySelectorAll('.group\\/msg').length;
                
                if (currentMsgCount !== newMsgCount) {
                    // Update content
                    currentContainer.innerHTML = newContent;
                    
                    // Smooth scroll to bottom
                    currentContainer.scrollTo({
                        top: currentContainer.scrollHeight,
                        behavior: 'smooth'
                    });
                }
            })
            .catch(error => console.error('Error polling messages:', error));
        }, 3000);
    });
</script>
@endpush
