<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') — Global Shipment Intelligence</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        cyber: {
                            bg: '#07101e',
                            surface: '#0d1b2a',
                            card: 'rgba(13, 27, 42, 0.85)',
                            cardBorder: 'rgba(0, 216, 246, 0.22)',
                            cyan: '#00d8f6',
                            cyanHover: '#05b6d0',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #faf6ed;
            color: #1e293b;
        }
        .mono-font {
            font-family: 'JetBrains Mono', monospace;
        }
        .glass-panel {
            background: #ffffff;
            border: 1px solid #e6dcc3;
            box-shadow: 0 6px 20px rgba(45, 106, 79, 0.06);
        }
        /* Unified Emerald & White contrast mapping for main workspace cards */
        main .glass-panel .text-white,
        main h1.text-white, main h2.text-white, main h3.text-white {
            color: #064e3b !important;
        }
        main .glass-panel button.bg-emerald-600,
        main .glass-panel button.bg-rose-500,
        main .glass-panel a.bg-emerald-600,
        main .glass-panel a.bg-rose-500 {
            color: #ffffff !important;
        }
        main .glass-panel .text-slate-100,
        main .glass-panel .text-slate-200,
        main .glass-panel .text-slate-300 {
            color: #334155 !important;
        }
        main .glass-panel .text-slate-400 {
            color: #64748b !important;
        }
        main .glass-panel .text-cyan-400,
        main .glass-panel .text-cyan-300,
        main .glass-panel .text-cyan-200 {
            color: #059669 !important;
        }
        main .glass-panel .bg-cyan-400,
        main .glass-panel .bg-cyan-500\/20,
        main .glass-panel .bg-cyan-500\/15,
        main .glass-panel .bg-cyan-500\/10 {
            background-color: rgba(16, 185, 129, 0.14) !important;
        }
        main .glass-panel a.bg-cyan-400,
        main .glass-panel button.bg-cyan-400 {
            background-color: #059669 !important;
            color: #ffffff !important;
        }
        main .glass-panel .border-cyan-500\/30,
        main .glass-panel .border-cyan-500\/20,
        main .glass-panel .border-cyan-400\/40,
        main .glass-panel .border-cyan-400\/30 {
            border-color: #a7f3d0 !important;
        }
        main .glass-panel .bg-slate-900\/80,
        main .glass-panel .bg-slate-900\/70,
        main .glass-panel .bg-slate-900\/60,
        main .glass-panel .bg-slate-900\/50,
        main .glass-panel .bg-slate-900\/40,
        main .glass-panel .bg-slate-900,
        main .glass-panel .bg-slate-800\/80,
        main .glass-panel .bg-slate-800 {
            background-color: #ecfdf5 !important;
            color: #064e3b !important;
        }
        main .glass-panel input,
        main .glass-panel select,
        main .glass-panel textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-color: #a7f3d0 !important;
        }
        main .glass-panel .border-slate-800,
        main .glass-panel .border-slate-700,
        main .glass-panel .divide-slate-800\/60 > :not([hidden]) ~ :not([hidden]) {
            border-color: #d1fae5 !important;
        }
        /* Keep map overlay legend & toggle crisp white/emerald */
        main #fleetMap ~ div {
            background-color: rgba(255, 255, 255, 0.94) !important;
            border-color: #6ee7b7 !important;
            color: #064e3b !important;
        }
        main #fleetMap ~ div .text-white {
            color: #064e3b !important;
        }
        main #fleetMap ~ div .text-slate-300,
        main #fleetMap ~ div .text-slate-400 {
            color: #334155 !important;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #ecfdf5;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(5, 150, 105, 0.35);
            border-radius: 3px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(5, 150, 105, 0.65);
        }
        /* Leaflet Map Styling */
        .leaflet-container {
            background-color: #e6f4ee !important;
        }
        .dark-osm-tiles .leaflet-tile-pane {
            filter: invert(100%) hue-rotate(155deg) brightness(90%) contrast(95%) saturate(110%);
        }
        .leaflet-popup-content-wrapper, .leaflet-popup-tip {
            background: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #6ee7b7;
            box-shadow: 0 10px 25px rgba(6, 78, 59, 0.22);
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 flex flex-col bg-[#f8f4ea] min-h-screen">

    <!-- TOP HEADER WITH REAL-TIME INTELLIGENCE TICKER (EMERALD, GOLD & CREAM) -->
    <header class="w-full bg-[#fffdf8]/95 border-b border-amber-300/60 backdrop-blur-md px-4 sm:px-6 py-3 sticky top-0 z-[1050] flex items-center justify-between shadow-xs">
        
        <!-- Left: Brand & Mobile Menu Toggle -->
        <div class="flex items-center gap-4">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg bg-amber-50 text-emerald-800 hover:bg-amber-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-900 to-emerald-950 border border-amber-400/70 flex items-center justify-center shadow-md shadow-emerald-950/20">
                    <svg class="w-6 h-6 text-[#f6c453]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                        <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                        <path d="M12 10V4"/>
                        <path d="M12 4h4"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-emerald-950 flex items-center gap-1">
                        Cargo<span class="text-amber-600">Trace</span>
                    </span>
                    <span class="text-[9px] tracking-[0.2em] font-semibold text-emerald-700 uppercase block -mt-1">
                        Global Shipment Intelligence
                    </span>
                </div>
            </a>
        </div>

        <!-- Center: Real-time Intelligence Ticker (Soft Green, Gold & Cream) -->
        <div class="hidden md:flex items-center gap-5 bg-[#f3faf6] text-emerald-950 border border-amber-300/70 px-4 py-1.5 rounded-xl text-xs shadow-xs">
            <!-- UTC Clock -->
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                <div>
                    <span class="mono-font font-bold text-emerald-950" id="header-utc-clock">UTC --:--:--</span>
                    <span class="text-[10px] text-slate-500 ml-1" id="header-utc-date">--- --, ----</span>
                </div>
            </div>

            <div class="h-4 w-[1px] bg-emerald-200"></div>

            <!-- Singapore Hub Weather (Live API) -->
            <div class="flex items-center gap-2">
                <i data-lucide="sun-medium" class="w-4 h-4 text-amber-600"></i>
                <div>
                    <span class="mono-font font-bold text-emerald-950">{{ $headerTemp ?? 28 }}°C</span>
                    <span class="text-[10px] text-slate-500 ml-1">Singapore</span>
                </div>
            </div>

            <div class="h-4 w-[1px] bg-emerald-200"></div>

            <!-- Currency USD/IDR (Live API) -->
            <div class="flex items-center gap-2">
                <i data-lucide="arrow-left-right" class="w-4 h-4 text-amber-600"></i>
                <div>
                    <span class="text-[10px] text-slate-500">USD/IDR</span>
                    <span class="mono-font font-bold text-emerald-950 ml-1">Rp {{ number_format($headerIdrRate ?? 16602, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-amber-800 bg-amber-100 px-1.5 py-0.5 rounded border border-amber-300 ml-1 font-semibold">LIVE</span>
                </div>
            </div>
        </div>

        <!-- Right: Language Switcher, Quick Role Switcher & User Profile -->
        <div class="flex items-center gap-2.5">
            <!-- Language Switcher (Auto System + Manual ID/EN) -->
            <div class="inline-flex items-center gap-0.5 bg-slate-100 border border-slate-200 rounded-lg p-0.5 text-[10px]">
                <button type="button" onclick="window.CargoTraceI18n.setLang('id')" class="lang-btn-id px-2 py-0.5 rounded-md">ID</button>
                <button type="button" onclick="window.CargoTraceI18n.setLang('en')" class="lang-btn-en px-2 py-0.5 rounded-md">EN</button>
            </div>
            @auth
                <!-- Quick Role Switcher for Easy Understanding & Demo -->
                <div class="hidden xl:flex items-center gap-1 bg-emerald-50 border border-emerald-200 rounded-xl p-1 text-[10px] font-bold">
                    <span class="text-emerald-800 px-1.5">View as:</span>
                    <a href="{{ route('quick-login', 'admin') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'admin' ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 hover:text-emerald-900' }}">ADMIN</a>
                    <a href="{{ route('quick-login', 'staff') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'staff' ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:text-emerald-900' }}">STAFF</a>
                    <a href="{{ route('quick-login', 'customer') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'customer' ? 'bg-teal-600 text-white shadow-xs' : 'text-slate-600 hover:text-emerald-900' }}">CUSTOMER</a>
                </div>

                <!-- Role Tag -->
                <span class="xl:hidden px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider border {{ 
                    Auth::user()->role === 'admin' ? 'bg-rose-50 text-rose-700 border-rose-200' :
                    (Auth::user()->role === 'staff' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-teal-50 text-teal-700 border-teal-200')
                }}">
                    {{ Auth::user()->role }}
                </span>

                <!-- User Dropdown -->
                <div class="flex items-center gap-2.5 pl-2 border-l border-emerald-200">
                    <div class="w-8 h-8 rounded-full bg-emerald-600 flex items-center justify-center font-bold text-white text-xs shadow-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-semibold text-slate-900 truncate max-w-[140px]">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-slate-500 truncate max-w-[140px]">{{ Auth::user()->company_name ?? Auth::user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" title="Keluar ke halaman Login" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 flex items-center gap-1.5 transition-colors">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <!-- BODY WRAPPER (SIDEBAR + MAIN CONTENT) -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- SIDEBAR NAVIGATION (SOFT GREEN, GOLD, CREAM & WHITE) -->
        <aside id="app-sidebar" class="w-64 bg-gradient-to-b from-[#235347] via-[#2d6a4f] to-[#1b4332] border-r border-amber-300/40 flex flex-col justify-between p-4 z-[1040] transition-transform duration-300 lg:translate-x-0 -translate-x-full fixed lg:static inset-y-0 left-0 top-[65px] lg:top-0 text-white">
            <div class="space-y-6">
                <!-- Navigation Section -->
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-emerald-200/80 px-3 mb-2">
                        {{ Auth::user()->isCustomer() ? 'Portal Pelanggan' : 'Operasional Pengiriman' }}
                    </div>
                    <nav class="space-y-1">
                        <!-- Global Map Tracker -->
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="map" class="w-4 h-4 {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                            <span>{{ Auth::user()->isCustomer() ? 'Peta Kiriman Saya' : 'Fleet Radar & Map' }}</span>
                        </a>

                        <!-- Shipments Lifecycle -->
                        <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('shipments.index') || request()->routeIs('shipments.show') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="package" class="w-4 h-4 {{ request()->routeIs('shipments.index') || request()->routeIs('shipments.show') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                            <span>{{ Auth::user()->isCustomer() ? 'Daftar Kiriman Saya' : 'Shipments Lifecycle' }}</span>
                        </a>

                        @if(Auth::user()->isAdmin())
                            <!-- Create Shipment (Admin only) -->
                            <a href="{{ route('shipments.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('shipments.create') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                                <i data-lucide="plus-circle" class="w-4 h-4 {{ request()->routeIs('shipments.create') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                                <span>Buat Shipment Baru</span>
                            </a>
                        @endif

                        @if(Auth::user()->isStaff())

                            <!-- Risk Intelligence -->
                            <a href="{{ route('intelligence.risk') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('intelligence.risk') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                                <i data-lucide="shield-alert" class="w-4 h-4 {{ request()->routeIs('intelligence.risk') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                                <span>Supply Chain Risk</span>
                            </a>
                        @endif

                        <!-- World Ports Explorer -->
                        <a href="{{ route('ports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('ports.*') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="anchor" class="w-4 h-4 {{ request()->routeIs('ports.*') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                            <span>{{ Auth::user()->isCustomer() ? 'Info Pelabuhan' : 'World Ports Explorer' }}</span>
                        </a>

                        <!-- News Intelligence & Trade Impact (All Roles) -->
                        <a href="{{ route('intelligence.news') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('intelligence.news') ? 'bg-white text-emerald-900 shadow-md' : 'text-slate-200 hover:text-white hover:bg-white/10' }}">
                            <i data-lucide="newspaper" class="w-4 h-4 {{ request()->routeIs('intelligence.news') ? 'text-emerald-600' : 'text-emerald-300' }}"></i>
                            <span>{{ Auth::user()->isCustomer() ? 'Berita Ekspor-Impor' : 'News & Sentiment AI' }}</span>
                        </a>
                    </nav>
                </div>

                @if(Auth::user()->isAdmin())
                    <!-- KHUSUS ADMIN -->
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-rose-400 px-3 mb-2">
                            Khusus Admin
                        </div>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.users*') ? 'bg-rose-500/15 text-rose-300 border border-rose-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                <i data-lucide="users" class="w-4 h-4 text-rose-400"></i>
                                <span>Kelola User & Role</span>
                            </a>
                            <a href="{{ route('admin.master') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.master*') ? 'bg-rose-500/15 text-rose-300 border border-rose-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                <i data-lucide="database" class="w-4 h-4 text-rose-400"></i>
                                <span>Carrier & Lokasi</span>
                            </a>
                            <a href="{{ route('admin.audit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.audit') ? 'bg-rose-500/15 text-rose-300 border border-rose-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                <i data-lucide="activity" class="w-4 h-4 text-rose-400"></i>
                                <span>Audit Logs & Trails</span>
                            </a>
                        </nav>
                    </div>
                @endif

                <!-- Interactive Testing Tools & Guide -->
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-3 mb-2">
                        Panduan & Alat Uji
                    </div>
                    <nav class="space-y-1">
                        <!-- Panduan 3 Role -->
                        <a href="{{ route('guide') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('guide') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="book-open" class="w-4 h-4 text-cyan-400"></i>
                            <span>Panduan 3 Role</span>
                        </a>

                        @if(Auth::user()->isStaff())
                            <!-- Simulation Controller -->
                            <a href="{{ route('simulator.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('simulator.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-400/30' : 'text-slate-300 hover:text-amber-300 hover:bg-slate-800/60' }}">
                                <i data-lucide="sparkles" class="w-4 h-4 text-amber-400"></i>
                                <span>Demo Simulator</span>
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- 1-Click Role Switcher for Demo -->
                <div class="p-3 rounded-2xl bg-slate-900/60 border border-slate-800 space-y-2">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Coba Pindah Role Cepat</div>
                    <div class="grid grid-cols-3 gap-1.5 text-[10px] font-bold text-center">
                        <a href="{{ route('quick-login', 'admin') }}" class="py-1.5 rounded-lg border {{ Auth::user()->role === 'admin' ? 'bg-rose-500/20 border-rose-400 text-rose-200' : 'bg-slate-800/70 border-slate-700 text-slate-300 hover:text-white' }}">Admin</a>
                        <a href="{{ route('quick-login', 'staff') }}" class="py-1.5 rounded-lg border {{ Auth::user()->role === 'staff' ? 'bg-cyan-500/20 border-cyan-400 text-cyan-200' : 'bg-slate-800/70 border-slate-700 text-slate-300 hover:text-white' }}">Staff</a>
                        <a href="{{ route('quick-login', 'customer') }}" class="py-1.5 rounded-lg border {{ Auth::user()->role === 'customer' ? 'bg-emerald-500/20 border-emerald-400 text-emerald-200' : 'bg-slate-800/70 border-slate-700 text-slate-300 hover:text-white' }}">Customer</a>
                    </div>
                </div>
            </div>

            <!-- Bottom System Info -->
            <div class="p-3.5 rounded-2xl bg-emerald-950/70 border border-emerald-700/60 text-[11px] text-emerald-200">
                <div class="flex items-center justify-between font-semibold text-white mb-1">
                    <span>Engine Status</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                </div>
                <div class="flex items-center justify-between text-[10px]">
                    <span>Laravel v13 / PHP 8.5</span>
                    <span class="text-emerald-300 font-mono">ONLINE</span>
                </div>
            </div>
        </aside>

        <!-- MAIN VIEW CONTAINER (CREAM) -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-4 sm:p-6 lg:p-8 bg-[#faf6ed] text-slate-800">
            <!-- Toast / Flash Notification -->
            @if(session('success'))
                <div class="mb-5 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400 flex-shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400 flex-shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <!-- FLOATING CARGOTRACE CHATBOT ASSISTANT (EMERALD & WHITE THEME) -->
    <div id="cargotrace-chatbot" class="fixed bottom-5 right-5 z-[1100] flex flex-col items-end gap-3">
        <!-- Chat Window -->
        <div id="chatbot-window" class="hidden w-[340px] sm:w-[370px] bg-white border-2 border-emerald-500/40 rounded-2xl shadow-2xl shadow-emerald-950/30 overflow-hidden flex flex-col">
            <!-- Chat Header -->
            <div class="px-4 py-3 bg-gradient-to-r from-emerald-600 to-emerald-500 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-white/20 border border-white/40 flex items-center justify-center text-white">
                        <i data-lucide="bot" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white flex items-center gap-1.5">
                            CargoTrace Assistant
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-200 animate-pulse"></span>
                        </div>
                        <div class="text-[10px] text-emerald-50">Tanya resi, keterlambatan, & rute</div>
                    </div>
                </div>
                <button type="button" onclick="toggleChatbot()" class="text-emerald-100 hover:text-white p-1 rounded-lg hover:bg-white/10">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Quick Suggestion Chips -->
            <div class="px-3 py-2 bg-emerald-50/70 border-b border-emerald-100 flex items-center gap-1.5 overflow-x-auto custom-scrollbar text-[10px]">
                <button type="button" onclick="sendQuickChat('Ringkasan armada')" class="px-2.5 py-1 rounded-full bg-white hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-semibold whitespace-nowrap shadow-xs">📊 Ringkasan</button>
                <button type="button" onclick="sendQuickChat('Cek yang telat')" class="px-2.5 py-1 rounded-full bg-white hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-semibold whitespace-nowrap shadow-xs">⚠️ Yang Telat</button>
                <button type="button" onclick="sendQuickChat('Cek ekspor')" class="px-2.5 py-1 rounded-full bg-white hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-semibold whitespace-nowrap shadow-xs">📤 Ekspor</button>
                <button type="button" onclick="sendQuickChat('Info pelabuhan')" class="px-2.5 py-1 rounded-full bg-white hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-semibold whitespace-nowrap shadow-xs">⚓ Pelabuhan</button>
            </div>

            <!-- Messages Area -->
            <div id="chatbot-messages" class="p-3.5 space-y-3 h-72 overflow-y-auto custom-scrollbar text-xs bg-white">
                <div class="flex items-start gap-2">
                    <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="bot" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-200/80 text-slate-700 rounded-2xl rounded-tl-sm px-3 py-2 leading-relaxed">
                        Halo <strong class="text-emerald-900">{{ Auth::user()->name }}</strong>! Ada yang bisa dibantu? Ketik nomor resi (contoh: <code class="text-emerald-700 font-semibold">CT-2026-EXP101</code>) atau klik tombol cepat di atas.
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <form onsubmit="submitChat(event)" class="p-2.5 border-t border-emerald-100 bg-emerald-50/50 flex items-center gap-2">
                <input type="text" id="chatbot-input" placeholder="Tanya status resi, telat, kapal..." autocomplete="off"
                    class="flex-1 bg-white border border-emerald-200 focus:border-emerald-500 rounded-xl px-3 py-2 text-xs text-slate-800 placeholder-slate-400 focus:outline-none">
                <button type="submit" id="chatbot-send-btn" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center justify-center shadow-sm">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                </button>
            </form>
        </div>

        <!-- Floating Trigger Button -->
        <button type="button" onclick="toggleChatbot()" id="chatbot-toggle-btn"
            class="px-4 py-3 rounded-full bg-gradient-to-r from-emerald-600 to-emerald-500 hover:brightness-110 text-white border-2 border-white/80 font-extrabold text-xs shadow-xl shadow-emerald-600/35 flex items-center gap-2 transition-transform hover:scale-105">
            <i data-lucide="message-square-more" class="w-5 h-5"></i>
            <span class="hidden sm:inline">Tanya Asisten</span>
        </button>
    </div>

    <!-- GLOBAL SCRIPTS -->
    <script src="{{ asset('js/cargotrace-i18n.js') }}"></script>
    <script>
        lucide.createIcons();

        function toggleChatbot() {
            const win = document.getElementById('chatbot-window');
            win.classList.toggle('hidden');
            if (!win.classList.contains('hidden')) {
                document.getElementById('chatbot-input').focus();
            }
        }

        function sendQuickChat(text) {
            document.getElementById('chatbot-input').value = text;
            submitChat(new Event('submit'));
        }

        function formatChatText(text) {
            return text
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/\*\*(.*?)\*\*/g, '<strong class="text-emerald-950 font-bold">$1</strong>')
                .replace(/`(.*?)`/g, '<code class="text-emerald-700 font-mono font-semibold">$1</code>')
                .replace(/\n/g, '<br>');
        }

        async function submitChat(e) {
            e.preventDefault();
            const input = document.getElementById('chatbot-input');
            const box = document.getElementById('chatbot-messages');
            const msg = input.value.trim();
            if (!msg) return;

            input.value = '';

            // User bubble (Emerald)
            const userDiv = document.createElement('div');
            userDiv.className = 'flex justify-end';
            userDiv.innerHTML = `<div class="bg-emerald-600 text-white rounded-2xl rounded-tr-sm px-3 py-2 max-w-[85%] leading-relaxed shadow-sm">${msg.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</div>`;
            box.appendChild(userDiv);
            box.scrollTop = box.scrollHeight;

            try {
                const res = await fetch("{{ route('chatbot.ask') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: msg })
                });
                const data = await res.json();

                const botDiv = document.createElement('div');
                botDiv.className = 'flex items-start gap-2';
                const linkHtml = data.link
                    ? `<div class="mt-2 pt-1.5 border-t border-emerald-200"><a href="${data.link.url}" class="text-emerald-700 hover:underline font-bold">${data.link.label}</a></div>`
                    : '';

                botDiv.innerHTML = `
                    <div class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <span class="text-[11px]">🤖</span>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-200/80 text-slate-700 rounded-2xl rounded-tl-sm px-3 py-2 max-w-[85%] leading-relaxed">
                        ${formatChatText(data.reply || 'Maaf, terjadi kendala saat memproses pertanyaan.')}
                        ${linkHtml}
                    </div>`;
                box.appendChild(botDiv);
                box.scrollTop = box.scrollHeight;
            } catch (err) {
                const errDiv = document.createElement('div');
                errDiv.className = 'text-rose-600 text-[11px] px-2';
                errDiv.innerText = 'Gagal terhubung ke asisten. Coba lagi.';
                box.appendChild(errDiv);
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('app-sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Header Live Clock
        function updateHeaderClock() {
            const clockEl = document.getElementById('header-utc-clock');
            const dateEl = document.getElementById('header-utc-date');
            if (!clockEl) return;

            const now = new Date();
            const h = String(now.getUTCHours()).padStart(2, '0');
            const m = String(now.getUTCMinutes()).padStart(2, '0');
            const s = String(now.getUTCSeconds()).padStart(2, '0');
            clockEl.innerText = `UTC ${h}:${m}:${s}`;

            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            if (dateEl) {
                dateEl.innerText = `${months[now.getUTCMonth()]} ${String(now.getUTCDate()).padStart(2, '0')}, ${now.getUTCFullYear()}`;
            }
        }
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();
    </script>
    @stack('scripts')
</body>
</html>
