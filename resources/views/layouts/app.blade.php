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
            background-color: #07101e;
        }
        .mono-font {
            font-family: 'JetBrains Mono', monospace;
        }
        .glass-panel {
            background: linear-gradient(135deg, rgba(11, 28, 48, 0.85) 0%, rgba(7, 18, 34, 0.92) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 216, 246, 0.18);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(10, 25, 47, 0.5);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(0, 216, 246, 0.3);
            border-radius: 3px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 216, 246, 0.6);
        }
        /* Custom Leaflet Dark Tiles Filter */
        .leaflet-container {
            background-color: #07101e !important;
        }
        .dark-osm-tiles .leaflet-tile-pane {
            filter: invert(100%) hue-rotate(195deg) brightness(88%) contrast(95%) saturate(130%);
        }
        .leaflet-popup-content-wrapper, .leaflet-popup-tip {
            background: #07101e !important;
            color: #f1f5f9 !important;
            border: 1px solid rgba(0, 216, 246, 0.35);
            box-shadow: 0 10px 25px rgba(0,0,0,0.7);
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-100 flex flex-col bg-[#07101e] min-h-screen">

    <!-- TOP HEADER WITH REAL-TIME INTELLIGENCE TICKER -->
    <header class="w-full bg-[#081528]/90 border-b border-cyan-500/20 backdrop-blur-md px-4 sm:px-6 py-3 sticky top-0 z-40 flex items-center justify-between">
        
        <!-- Left: Brand & Mobile Menu Toggle -->
        <div class="flex items-center gap-4">
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg bg-slate-800 text-cyan-400 hover:bg-slate-700">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-600/20 border border-cyan-400/40 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                    <svg class="w-6 h-6 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                        <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                        <path d="M12 10V4"/>
                        <path d="M12 4h4"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-white flex items-center gap-1">
                        Cargo<span class="text-cyan-400">Trace</span>
                    </span>
                    <span class="text-[9px] tracking-[0.2em] font-semibold text-cyan-300 uppercase block -mt-1">
                        Global Shipment Intelligence
                    </span>
                </div>
            </a>
        </div>

        <!-- Center: Real-time Intelligence Ticker -->
        <div class="hidden md:flex items-center gap-5 bg-slate-900/80 border border-cyan-500/20 px-4 py-1.5 rounded-xl text-xs">
            <!-- UTC Clock -->
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-4 h-4 text-cyan-400"></i>
                <div>
                    <span class="mono-font font-bold text-white" id="header-utc-clock">UTC --:--:--</span>
                    <span class="text-[10px] text-slate-400 ml-1" id="header-utc-date">--- --, ----</span>
                </div>
            </div>

            <div class="h-4 w-[1px] bg-slate-700"></div>

            <!-- Singapore Hub Weather -->
            <div class="flex items-center gap-2">
                <i data-lucide="sun-medium" class="w-4 h-4 text-amber-400"></i>
                <div>
                    <span class="mono-font font-bold text-white">28°C</span>
                    <span class="text-[10px] text-slate-400 ml-1">Singapore</span>
                </div>
            </div>

            <div class="h-4 w-[1px] bg-slate-700"></div>

            <!-- Currency USD/IDR -->
            <div class="flex items-center gap-2">
                <i data-lucide="arrow-left-right" class="w-4 h-4 text-emerald-400"></i>
                <div>
                    <span class="text-[10px] text-slate-400">USD/IDR</span>
                    <span class="mono-font font-bold text-white ml-1">Rp 16.602</span>
                    <span class="text-[10px] text-emerald-400 bg-emerald-500/10 px-1 py-0.5 rounded border border-emerald-500/20 ml-1">+0.12%</span>
                </div>
            </div>
        </div>

        <!-- Right: Quick Role Switcher & User Profile -->
        <div class="flex items-center gap-3">
            @auth
                <!-- Quick Role Switcher for Easy Understanding & Demo -->
                <div class="hidden xl:flex items-center gap-1 bg-slate-900/90 border border-slate-700/80 rounded-xl p-1 text-[10px] font-bold">
                    <span class="text-slate-400 px-1.5">View as:</span>
                    <a href="{{ route('quick-login', 'admin') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'admin' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : 'text-slate-400 hover:text-white' }}">ADMIN</a>
                    <a href="{{ route('quick-login', 'staff') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'staff' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40' : 'text-slate-400 hover:text-white' }}">STAFF</a>
                    <a href="{{ route('quick-login', 'customer') }}" class="px-2 py-1 rounded-lg transition-all {{ Auth::user()->role === 'customer' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'text-slate-400 hover:text-white' }}">CUSTOMER</a>
                </div>

                <!-- Role Tag -->
                <span class="xl:hidden px-2.5 py-1 rounded-lg text-xs font-bold uppercase tracking-wider border {{ 
                    Auth::user()->role === 'admin' ? 'bg-rose-500/10 text-rose-300 border-rose-500/30' :
                    (Auth::user()->role === 'staff' ? 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30' : 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30')
                }}">
                    {{ Auth::user()->role }}
                </span>

                <!-- User Dropdown -->
                <div class="flex items-center gap-2.5 pl-2 border-l border-slate-700">
                    <div class="w-8 h-8 rounded-full bg-cyan-500/20 border border-cyan-400/40 flex items-center justify-center font-bold text-cyan-300 text-xs">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-semibold text-white truncate max-w-[140px]">{{ Auth::user()->name }}</div>
                        <div class="text-[10px] text-slate-400 truncate max-w-[140px]">{{ Auth::user()->company_name ?? Auth::user()->email }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" title="Logout" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <!-- BODY WRAPPER (SIDEBAR + MAIN CONTENT) -->
    <div class="flex-1 flex overflow-hidden">
        
        <!-- SIDEBAR NAVIGATION -->
        <aside id="app-sidebar" class="w-64 bg-[#0a182c]/95 border-r border-cyan-500/20 flex flex-col justify-between p-4 z-30 transition-transform duration-300 lg:translate-x-0 -translate-x-full fixed lg:static inset-y-0 left-0 top-[65px] lg:top-0">
            <div class="space-y-6">
                <!-- Navigation Section -->
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-3 mb-2">
                        Platform Operations
                    </div>
                    <nav class="space-y-1">
                        <!-- Global Map Tracker -->
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30 shadow-md shadow-cyan-950/40' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="map" class="w-4 h-4 text-cyan-400"></i>
                            <span>Fleet Radar & Map</span>
                        </a>

                        <!-- Shipments Lifecycle -->
                        <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('shipments.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="package" class="w-4 h-4 text-cyan-400"></i>
                            <span>Shipments Lifecycle</span>
                        </a>

                        <!-- Risk Intelligence -->
                        <a href="{{ route('intelligence.risk') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('intelligence.risk') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="shield-alert" class="w-4 h-4 text-cyan-400"></i>
                            <span>Supply Chain Risk</span>
                        </a>

                        <!-- World Ports Explorer -->
                        <a href="{{ route('ports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('ports.*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="anchor" class="w-4 h-4 text-cyan-400"></i>
                            <span>World Ports Explorer</span>
                        </a>

                        <!-- News Intelligence & Lexicon Sentiment -->
                        <a href="{{ route('intelligence.news') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('intelligence.news') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <i data-lucide="newspaper" class="w-4 h-4 text-cyan-400"></i>
                            <span>News & Sentiment AI</span>
                        </a>
                    </nav>
                </div>

                <!-- Interactive Testing Tools & Guide -->
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-3 mb-2">
                        Guide & Administration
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

                        @if(Auth::user()->isAdmin())
                            <!-- Audit Logs -->
                            <a href="{{ route('admin.audit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.audit') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-400/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                <i data-lucide="activity" class="w-4 h-4 text-cyan-400"></i>
                                <span>Audit Logs & Trails</span>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Bottom System Info -->
            <div class="p-3.5 rounded-2xl bg-slate-900/70 border border-slate-800 text-[11px] text-slate-400">
                <div class="flex items-center justify-between font-semibold text-white mb-1">
                    <span>Engine Status</span>
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                </div>
                <div class="flex items-center justify-between text-[10px]">
                    <span>Laravel v13 / PHP 8.5</span>
                    <span class="text-cyan-400 font-mono">ONLINE</span>
                </div>
            </div>
        </aside>

        <!-- MAIN VIEW CONTAINER -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-4 sm:p-6 lg:p-8 bg-[#07101e]">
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

    <!-- GLOBAL SCRIPTS -->
    <script>
        lucide.createIcons();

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
