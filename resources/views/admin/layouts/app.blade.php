<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - IwakMart</title>

    <!-- Tailwind CSS -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0faff',
                            100: '#e0f4fe',
                            200: '#bae8fd',
                            300: '#7dd5fc',
                            400: '#36bef8',
                            500: '#0ca4e9',
                            600: '#0083c7',
                            700: '#0168a1',
                        },
                        surface: '#f8fafc',
                        panel: '#ffffff',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'glass': '0 8px 32px rgba(0, 0, 0, 0.06)',
                        'card': '0 1px 3px rgba(0,0,0,0.04), 0 6px 16px rgba(0,0,0,0.04)',
                        'card-hover': '0 4px 12px rgba(0,0,0,0.06), 0 12px 28px rgba(0,0,0,0.06)',
                        'nav': '0 1px 2px rgba(0,0,0,0.03)',
                        'sidebar': '4px 0 24px rgba(0,0,0,0.06)',
                    },
                    borderRadius: {
                        '2xl': '1rem',
                        '3xl': '1.25rem',
                        '4xl': '1.5rem',
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts - Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }

        /* Subtle scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        /* Nav items */
        .nav-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 14px;
            position: relative;
        }
        .nav-item::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 50%;
            transform: translateY(-50%) scaleY(0);
            width: 4px;
            height: 0;
            background: #fff;
            border-radius: 0 4px 4px 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
        }
        .nav-item:hover {
            background: #f1f5f9;
            color: #0f172a;
            transform: translateX(4px);
        }
        .dark .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #f8fafc;
        }
        .nav-item.active {
            background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%);
            color: white;
            box-shadow: 0 8px 20px -4px rgba(14, 165, 233, 0.4);
            transform: scale(1.02);
            padding-left: 1rem;
        }
        .nav-item.active::before {
            transform: translateY(-50%) scaleY(1);
            height: 60%;
            opacity: 1;
            left: 0;
        }
        .dark .nav-item.active {
            color: white;
            box-shadow: 0 8px 20px -4px rgba(14, 165, 233, 0.3);
        }
        .nav-item.active i { color: white !important; }
        .nav-item.active .nav-icon-wrap {
            background: rgba(255,255,255,0.2) !important;
            box-shadow: inset 0 2px 4px rgba(255,255,255,0.2);
            transform: scale(1.05);
        }
        .nav-icon-wrap {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-item:hover .nav-icon-wrap {
            transform: scale(1.1) rotate(5deg);
        }

        /* Cards */
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.06), 0 12px 28px rgba(0,0,0,0.06);
        }

        /* Table */
        .table-row-hover { transition: background 0.15s ease; }
        .table-row-hover:hover { background: #f8fafc; }
        .dark .table-row-hover:hover { background: rgba(255,255,255,0.02); }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transition: all 0.25s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35);
        }
        .btn-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            transition: all 0.25s ease;
        }
        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(34, 197, 94, 0.35);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            transition: all 0.25s ease;
        }
        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.35);
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #0ea5e9, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Premium Form Controls */
        .input-modern, select.input-modern, textarea.input-modern { 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            border: 2px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            border-radius: 1rem !important;
            color: #334155 !important;
            font-weight: 500 !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02) !important;
        }
        .dark .input-modern, .dark select.input-modern, .dark textarea.input-modern {
            border-color: rgba(255, 255, 255, 0.08) !important;
            background-color: rgba(15, 23, 42, 0.4) !important;
            color: #f8fafc !important;
        }
        .input-modern:hover, select.input-modern:hover, textarea.input-modern:hover {
            border-color: #cbd5e1 !important;
            background-color: #ffffff !important;
        }
        .dark .input-modern:hover, .dark select.input-modern:hover, .dark textarea.input-modern:hover {
            border-color: rgba(255, 255, 255, 0.15) !important;
            background-color: rgba(15, 23, 42, 0.6) !important;
        }
        .input-modern:focus, select.input-modern:focus, textarea.input-modern:focus {
            border-color: #0ea5e9 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15), 0 4px 12px rgba(0,0,0,0.05) !important;
            outline: none !important;
            transform: translateY(-1px);
        }
        .dark .input-modern:focus, .dark select.input-modern:focus, .dark textarea.input-modern:focus {
            border-color: #38bdf8 !important;
            background-color: rgba(15, 23, 42, 0.9) !important;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.15), 0 4px 12px rgba(0,0,0,0.2) !important;
        }
        /* Style standard form inputs automatically in case they miss the class */
        form input[type="text"]:not(.input-modern),
        form input[type="email"]:not(.input-modern),
        form input[type="password"]:not(.input-modern),
        form input[type="number"]:not(.input-modern),
        form textarea:not(.input-modern),
        form select:not(.input-modern) {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            border: 2px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            border-radius: 1rem !important;
            color: #334155 !important;
            font-weight: 500 !important;
            padding: 0.75rem 1.25rem !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02) !important;
            width: 100%;
        }
        .dark form input:not(.input-modern),
        .dark form textarea:not(.input-modern),
        .dark form select:not(.input-modern) {
            border-color: rgba(255, 255, 255, 0.08) !important;
            background-color: rgba(15, 23, 42, 0.4) !important;
            color: #f8fafc !important;
        }
        form input:not(.input-modern):hover,
        form textarea:not(.input-modern):hover,
        form select:not(.input-modern):hover {
            border-color: #cbd5e1 !important;
            background-color: #ffffff !important;
        }
        .dark form input:not(.input-modern):hover,
        .dark form textarea:not(.input-modern):hover,
        .dark form select:not(.input-modern):hover {
            border-color: rgba(255, 255, 255, 0.15) !important;
            background-color: rgba(15, 23, 42, 0.6) !important;
        }
        form input:focus:not(.input-modern), form textarea:focus:not(.input-modern), form select:focus:not(.input-modern) {
            border-color: #0ea5e9 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15), 0 4px 12px rgba(0,0,0,0.05) !important;
            outline: none !important;
            transform: translateY(-1px);
        }
        .dark form input:focus:not(.input-modern), .dark form textarea:focus:not(.input-modern), .dark form select:focus:not(.input-modern) {
            border-color: #38bdf8 !important;
            background-color: rgba(15, 23, 42, 0.9) !important;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.15), 0 4px 12px rgba(0,0,0,0.2) !important;
        }
        
        /* Global Label Styling */
        form label {
            display: inline-block;
            font-size: 0.875rem !important;
            font-weight: 700 !important;
            color: #475569 !important;
            margin-bottom: 0.5rem !important;
            letter-spacing: 0.01em;
        }
        .dark form label {
            color: #cbd5e1 !important;
        }
        form label span.text-red-500 {
            color: #ef4444 !important;
            margin-left: 0.25rem;
        }

        /* Error state globals */
        form input.border-red-500, form select.border-red-500, form textarea.border-red-500 {
            border-color: #ef4444 !important;
            background-color: #fef2f2 !important;
        }
        .dark form input.border-red-500, .dark form select.border-red-500, .dark form textarea.border-red-500 {
            border-color: #ef4444 !important;
            background-color: rgba(239, 68, 68, 0.1) !important;
        }

        /* Floating animation */
        @keyframes float { 0%,100%{ transform: translateY(0); } 50%{ transform: translateY(-6px); } }
        .float-animation { animation: float 6s ease-in-out infinite; }

        /* Page load fade-in */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards; }

        /* Waving hand animation */
        @keyframes wave {
            0% { transform: rotate(0.0deg) }
            10% { transform: rotate(14.0deg) }
            20% { transform: rotate(-8.0deg) }
            30% { transform: rotate(14.0deg) }
            40% { transform: rotate(-4.0deg) }
            50% { transform: rotate(10.0deg) }
            60% { transform: rotate(0.0deg) }
            100% { transform: rotate(0.0deg) }
        }
        .animate-wave { animation: wave 2.5s infinite; }

        /* Blob animation */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }

        /* Wiggle animation */
        @keyframes wiggle {
            0%, 100% { transform: rotate(-3deg); }
            50% { transform: rotate(3deg); }
        }
        .animate-wiggle { animation: wiggle 0.3s ease-in-out infinite; }

        /* Glassmorphism utilities */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .dark .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Gradient Text Premium */
        .gradient-text-premium {
            background: linear-gradient(135deg, #0ea5e9 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
            animation: gradient-flow 5s ease infinite;
        }
        @keyframes gradient-flow { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        /* Sidebar Collapse & Nav Text Transitions */
        .nav-text, .nav-badge, .nav-header, .logo-text, .user-info {
            white-space: nowrap;
            opacity: 1;
            transition: opacity 0.2s ease-in-out, width 0.3s ease-in-out, margin 0.3s ease-in-out;
            overflow: hidden;
        }
        
        .sidebar-collapsed .nav-text,
        .sidebar-collapsed .nav-badge,
        .sidebar-collapsed .nav-header,
        .sidebar-collapsed .logo-text,
        .sidebar-collapsed .user-info { 
            opacity: 0; 
            width: 0; 
            margin-left: 0;
            margin-right: 0;
            padding-left: 0;
            padding-right: 0;
            border: none;
        }

        .sidebar-collapsed .nav-item { justify-content: center; padding-left: 0; padding-right: 0; }
        .sidebar-collapsed .nav-item .nav-icon-wrap { margin: 0 auto; }
        .sidebar-collapsed .user-section-container { padding: 0.5rem; justify-content: center; }
        .sidebar-collapsed .user-section-container .user-avatar { margin-right: 0; }
        .sidebar-collapsed .nav-item:hover { transform: translateY(-2px); }
        .sidebar-collapsed .nav-item.active { transform: translateY(-2px); padding-left: 0; }
        .sidebar-collapsed .nav-item.active::before { display: none; }
    </style>

    @stack('styles')
</head>
<body class="bg-[#f0f4f8] dark:bg-slate-900 transition-colors duration-200 antialiased" x-data="{
    sidebarMobile: false,
    sidebarExpanded: localStorage.getItem('sidebar-expanded') !== null ? localStorage.getItem('sidebar-expanded') === 'true' : window.innerWidth >= 1024,
    darkMode: localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
    
    init() {
        window.addEventListener('resize', () => {
            if (window.innerWidth < 1024) {
                this.sidebarExpanded = true; 
            }
        });
    },
    
    toggleSidebar() {
        this.sidebarExpanded = !this.sidebarExpanded;
        localStorage.setItem('sidebar-expanded', this.sidebarExpanded);
    },
    
    toggleDarkMode() {
        this.darkMode = !this.darkMode;
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('color-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('color-theme', 'light');
        }
    },
    // Confirm modal
    confirmModal: false,
    confirmTitle: '',
    confirmMessage: '',
    confirmForm: null,
    showConfirm(title, message, formEl) {
        this.confirmTitle = title;
        this.confirmMessage = message;
        this.confirmForm = formEl;
        this.confirmModal = true;
    },
    doConfirm() {
        if (this.confirmForm) this.confirmForm.submit();
        this.confirmModal = false;
    }
}" x-init="init()">
    <div class="min-h-screen flex">

        <!-- Mobile Overlay -->
        <div x-show="sidebarMobile"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarMobile = false"
             class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm z-40 lg:hidden"
             x-cloak></div>

        <!-- ============================================ -->
        <!-- SIDEBAR - Glassmorphism Style                -->
        <!-- ============================================ -->
        <aside :class="[
                sidebarMobile ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                sidebarExpanded ? 'w-[260px]' : 'w-[80px]',
                !sidebarExpanded ? 'sidebar-collapsed' : ''
               ]"
               class="glass-panel fixed h-[calc(100vh-20px)] top-[10px] left-[10px] z-50 flex flex-col transition-all duration-300 ease-in-out rounded-3xl shadow-sidebar overflow-hidden">

            <!-- Logo -->
            <div class="px-5 py-6 flex items-center" :class="sidebarExpanded ? 'justify-between' : 'justify-center'">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 min-w-0">
                    <div class="w-11 h-11 bg-white rounded-2xl flex items-center justify-center shadow-[0_8px_16px_-4px_rgba(37,99,235,0.4)] flex-shrink-0 float-animation overflow-hidden p-1 border border-slate-100">
                        <img src="{{ asset('images/logo-iwakmart.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0 logo-text">
                        <span class="text-[19px] font-extrabold gradient-text-premium tracking-tight">IwakMart</span>
                        <p class="text-[10px] text-slate-500 font-bold tracking-[0.2em] uppercase mt-0.5">Admin Space</p>
                    </div>
                </a>
                <!-- Close mobile sidebar -->
                <button @click="sidebarMobile = false" class="lg:hidden w-8 h-8 flex items-center justify-center bg-slate-100 dark:bg-slate-700/50 rounded-full text-slate-500 hover:text-slate-700 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Divider -->
            <div class="mx-4 border-t border-slate-100 dark:border-slate-700/50"></div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto sidebar-scroll py-4 px-3 space-y-1">
                <!-- MENU UTAMA -->
                <p class="px-3 text-[10px] uppercase tracking-[0.1em] text-slate-400 font-bold mb-2 mt-1 nav-header" x-cloak>Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-sky-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-chart-pie text-sm text-sky-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Dashboard</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-violet-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-users text-sm text-violet-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Pengguna</span>
                </a>

                <!-- PRODUK & TRANSAKSI -->
                <div class="pt-4 pb-1">
                    <div class="mx-2 border-t border-slate-100"></div>
                </div>
                <p class="px-3 text-[10px] uppercase tracking-[0.1em] text-slate-400 font-bold mb-2 nav-header" x-cloak>Produk & Transaksi</p>

                <a href="{{ route('admin.products.index') }}"
                   class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-fish text-sm text-emerald-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-tags text-sm text-amber-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Kategori</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-shopping-cart text-sm text-orange-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Pesanan</span>
                </a>



                <!-- MANAJEMEN TAMBAK -->
                <div class="pt-4 pb-1">
                    <div class="mx-2 border-t border-slate-100"></div>
                </div>
                <p class="px-3 text-[10px] uppercase tracking-[0.1em] text-slate-400 font-bold mb-2 nav-header" x-cloak>Manajemen Tambak</p>

                <a href="{{ route('admin.fish-farms.index') }}"
                   class="nav-item {{ request()->routeIs('admin.fish-farms.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-cyan-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-warehouse text-sm text-cyan-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Tambak Ikan</span>
                </a>

                <a href="{{ route('admin.collectors.index') }}"
                   class="nav-item {{ request()->routeIs('admin.collectors.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-pink-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-store text-sm text-pink-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Pengepul</span>
                </a>

                <a href="{{ route('admin.appointments.index') }}"
                   class="nav-item {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar-check text-sm text-indigo-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Janji Penjemputan</span>
                </a>

                <!-- FEEDBACK -->
                <div class="pt-4 pb-1">
                    <div class="mx-2 border-t border-slate-100"></div>
                </div>
                <p class="px-3 text-[10px] uppercase tracking-[0.1em] text-slate-400 font-bold mb-2 nav-header" x-cloak>Feedback</p>

                <a href="{{ route('admin.withdrawals.index') }}"
                   class="nav-item {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-green-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-money-bill-wave text-sm text-green-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Penarikan Saldo</span>
                    @php $pendingWithdrawals = \App\Models\Withdrawal::where('status', 'pending')->count(); @endphp
                    @if($pendingWithdrawals > 0)
                        <span class="ml-auto bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full nav-badge" x-cloak>{{ $pendingWithdrawals }}</span>
                    @endif
                </a>


                <a href="{{ route('admin.cs.index') }}"
                   class="nav-item {{ request()->routeIs('admin.cs.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-teal-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-headset text-sm text-teal-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Customer Service</span>
                </a>

                <a href="{{ route('admin.role-requests.index') }}"
                   class="nav-item {{ request()->routeIs('admin.role-requests.*') ? 'active' : '' }} flex items-center px-3 py-2.5 text-slate-600 mb-0.5">
                    <div class="nav-icon-wrap w-8 h-8 rounded-xl bg-rose-50 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-user-plus text-sm text-rose-500"></i>
                    </div>
                    <span class="ml-3 text-[13px] font-semibold nav-text" x-cloak>Pengajuan Role</span>
                    @php $pendingCount = \App\Models\RoleUpgradeRequest::pending()->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full nav-badge" x-cloak>{{ $pendingCount }}</span>
                    @endif
                </a>
            </nav>

            <!-- User Section -->
            <div class="mx-3 mb-4">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2.5 py-3 px-2 bg-red-50 hover:bg-red-100 dark:bg-red-500/10 dark:hover:bg-red-500/20 text-red-600 dark:text-red-400 rounded-xl transition-all duration-300 font-bold text-[13px] border border-red-100 dark:border-red-500/20 group">
                        <i class="fas fa-power-off group-hover:scale-110 transition-transform"></i>
                        <span class="nav-text">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ============================================ -->
        <!-- MAIN CONTENT                                 -->
        <!-- ============================================ -->
        <main :class="sidebarExpanded ? 'lg:pl-[280px]' : 'lg:pl-[100px]'" class="flex-1 min-h-screen flex flex-col relative transition-all duration-300 ease-in-out">

            <!-- Decorative background blob -->
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-sky-200/30 dark:bg-sky-900/10 rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-pulse -z-10" style="animation-duration: 8s;"></div>
            <div class="absolute top-40 left-80 w-[400px] h-[400px] bg-purple-200/30 dark:bg-purple-900/10 rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-pulse -z-10" style="animation-duration: 10s; animation-delay: 2s;"></div>

            <!-- Top Bar -->
            <header class="sticky top-0 z-30 px-4 lg:px-6 pt-4 pb-2 transition-all duration-300">
                <div class="glass-panel border border-white/60 dark:border-slate-700/50 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.1)] px-5 py-3.5 backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 relative overflow-hidden">
                    <!-- Subtle top highlight for 3D effect -->
                    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/80 dark:via-white/10 to-transparent"></div>

                    <div class="flex items-center justify-between relative z-10">
                        <div class="flex items-center space-x-4">
                            <!-- Mobile Menu Toggle -->
                            <button @click="sidebarMobile = true" class="lg:hidden w-10 h-10 flex items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-blue-600 dark:hover:text-blue-400 rounded-xl transition-all shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-600">
                                <i class="fas fa-bars text-lg"></i>
                            </button>

                            <!-- Desktop Sidebar Toggle -->
                            <button @click="toggleSidebar()" class="hidden lg:flex w-10 h-10 items-center justify-center text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700/50 hover:text-blue-600 dark:hover:text-blue-400 rounded-xl transition-all shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-600">
                                <i class="fas fa-bars text-lg"></i>
                            </button>

                            <!-- Breadcrumb -->
                            <div class="hidden sm:flex items-center bg-slate-50/50 dark:bg-slate-900/30 px-3 py-1.5 rounded-lg border border-slate-100 dark:border-slate-700/50">
                                <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-blue-600 dark:text-slate-500 dark:hover:text-blue-400 transition-colors">
                                    <i class="fas fa-home text-sm"></i>
                                </a>
                                <i class="fas fa-chevron-right text-slate-300 dark:text-slate-600 mx-2 text-[10px]"></i>
                                <span class="text-slate-700 dark:text-slate-200 font-bold text-[13px] tracking-wide">@yield('page-title', 'Dashboard')</span>
                            </div>
                            <h1 class="sm:hidden text-base font-bold text-slate-800 dark:text-slate-200 bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 bg-clip-text text-transparent">@yield('page-title', 'Dashboard')</h1>
                        </div>

                        <div class="flex items-center space-x-2.5">
                            <!-- Theme Toggle -->
                            <button @click="toggleDarkMode()" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-amber-500 dark:text-slate-400 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 group relative">
                                <i class="fas transition-transform group-hover:rotate-12" :class="darkMode ? 'fa-sun' : 'fa-moon'"></i>
                            </button>

                            <!-- Date -->
                            <div class="hidden md:flex items-center px-4 py-2 bg-gradient-to-r from-slate-50 to-white dark:from-slate-800 dark:to-slate-800/80 rounded-xl text-xs text-slate-600 dark:text-slate-300 font-bold border border-slate-200/60 dark:border-slate-700/80 shadow-sm">
                                <div class="w-6 h-6 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-500 flex items-center justify-center mr-2.5 -ml-1.5">
                                    <i class="far fa-calendar-alt"></i>
                                </div>
                                {{ now()->locale('id')->isoFormat('dddd, D MMM Y') }}
                            </div>

                            <!-- Notifications -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 group relative">
                                    <i class="fas fa-bell text-sm group-hover:animate-wiggle"></i>
                                    <!-- Notification Dot -->
                                    <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 border-2 border-white dark:border-slate-800"></span>
                                    <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-rose-500 animate-ping opacity-75"></span>
                                </button>
                                
                                <!-- Dropdown -->
                                <div x-show="open" @click.away="open = false" x-cloak
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-150"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 mt-3 w-80 bg-white/95 dark:bg-slate-800/95 backdrop-blur-xl rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] dark:shadow-[0_10px_40px_-10px_rgba(0,0,0,0.4)] border border-slate-200/80 dark:border-slate-700 py-2 origin-top-right">
                                    <div class="px-5 py-3 flex justify-between items-center border-b border-slate-100 dark:border-slate-700/80">
                                        <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Notifikasi</p>
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-rose-100 text-rose-600 rounded-full">Baru</span>
                                    </div>
                                    <div class="max-h-80 overflow-y-auto custom-scrollbar">
                                        <div class="px-5 py-10 text-center text-slate-400 dark:text-slate-500 flex flex-col items-center">
                                            <div class="w-16 h-16 bg-slate-50 dark:bg-slate-900/50 rounded-full flex items-center justify-center mb-3">
                                                <i class="fas fa-bell-slash text-2xl text-slate-300 dark:text-slate-600"></i>
                                            </div>
                                            <p class="text-sm font-semibold">Semua bersih!</p>
                                            <p class="text-xs mt-1">Tidak ada notifikasi baru untuk saat ini.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User avatar -->
                            <div class="relative group cursor-pointer ml-1">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 p-[2px] transition-transform duration-300 group-hover:scale-105 shadow-md">
                                    <div class="w-full h-full rounded-full bg-white dark:bg-slate-800 border-2 border-white dark:border-slate-800 flex items-center justify-center text-slate-800 dark:text-white text-sm font-extrabold">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                    </div>
                                </div>
                                <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="flex-1 px-4 lg:px-6 py-6 animate-fade-in">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/60 text-emerald-700 rounded-2xl flex items-center justify-between"
                         x-data="{ show: true }" x-show="show"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0">
                        <div class="flex items-center">
                            <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-check text-emerald-600"></i>
                            </div>
                            <span class="text-sm font-semibold">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 p-1.5 hover:bg-emerald-100 rounded-lg transition">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-200/60 text-red-700 rounded-2xl flex items-center justify-between"
                         x-data="{ show: true }" x-show="show"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0">
                        <div class="flex items-center">
                            <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-600"></i>
                            </div>
                            <span class="text-sm font-semibold">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-red-400 hover:text-red-600 p-1.5 hover:bg-red-100 rounded-lg transition">
                            <i class="fas fa-times text-xs"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200/60 text-red-700 rounded-2xl">
                        <div class="flex items-start">
                            <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold mb-1.5">Terjadi kesalahan:</p>
                                <ul class="list-disc list-inside text-xs space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="px-6 py-4 mt-auto">
                <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 font-medium">
                    <p>&copy; {{ date('Y') }} IwakMart. All rights reserved.</p>
                    <p class="mt-1 sm:mt-0">Made with <i class="fas fa-heart text-red-400 mx-0.5"></i> in Indonesia</p>
                </div>
            </footer>
        </main>
    </div>

    <!-- ============================================ -->
    <!-- CUSTOM CONFIRM MODAL                         -->
    <!-- ============================================ -->
    <template x-teleport="body">
        <div x-show="confirmModal" x-cloak
             class="fixed inset-0 z-[100] flex items-center justify-center p-4"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="confirmModal = false"></div>
            <!-- Modal -->
            <div class="relative bg-white dark:bg-slate-800 rounded-3xl shadow-2xl w-full max-w-sm p-6 border border-slate-200/60 dark:border-slate-700/50"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                <!-- Icon -->
                <div class="w-14 h-14 bg-red-50 dark:bg-red-900/40 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                </div>
                <!-- Title -->
                <h3 class="text-lg font-extrabold text-slate-800 dark:text-slate-100 text-center" x-text="confirmTitle"></h3>
                <!-- Message -->
                <p class="text-sm text-slate-400 dark:text-slate-400 text-center mt-2 leading-relaxed" x-text="confirmMessage"></p>
                <!-- Actions -->
                <div class="flex gap-3 mt-6">
                    <button @click="confirmModal = false" class="flex-1 px-4 py-2.5 bg-slate-100 dark:bg-slate-700/50 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold text-sm rounded-xl transition">
                        Batal
                    </button>
                    <button @click="doConfirm()" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-red-500/25 transition">
                        Ya
                    </button>
                </div>
            </div>
        </div>
    </template>

    @stack('scripts')
</body>
</html>

