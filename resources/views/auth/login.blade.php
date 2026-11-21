<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CargoTrace — Global Shipment Intelligence</title>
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
                            card: 'rgba(10, 25, 47, 0.78)',
                            cardBorder: 'rgba(0, 216, 246, 0.25)',
                            cyan: '#00d8f6',
                            cyanHover: '#05b6d0',
                            glow: 'rgba(0, 216, 246, 0.4)'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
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
            background: linear-gradient(135deg, rgba(8, 24, 46, 0.88) 0%, rgba(5, 16, 33, 0.94) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 216, 246, 0.22);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), inset 0 1px 1px rgba(255, 255, 255, 0.08);
        }
        .role-card-active {
            border-color: #00d8f6 !important;
            background: rgba(0, 216, 246, 0.12) !important;
            box-shadow: 0 0 15px rgba(0, 216, 246, 0.25);
        }
        .bg-cyber-radial {
            background-image: 
                linear-gradient(to right, rgba(7, 16, 30, 0.95) 0%, rgba(7, 16, 30, 0.75) 45%, rgba(7, 16, 30, 0.35) 100%),
                url('/images/cargotrace_bg.webp');
            background-size: cover;
            background-position: center right;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="h-full text-slate-100 flex flex-col justify-between bg-cyber-radial min-h-screen relative overflow-x-hidden">

    <!-- TOP REAL-TIME INTELLIGENCE TICKER (MATCHING IMAGE) -->
    <header class="w-full px-6 py-4 flex items-center justify-between z-20">
        <!-- Brand on Mobile -->
        <div class="flex items-center gap-3 lg:hidden">
            <div class="w-9 h-9 rounded-lg bg-cyan-500/10 border border-cyan-400/30 flex items-center justify-center text-cyan-400">
                <i data-lucide="ship" class="w-5 h-5"></i>
            </div>
            <span class="font-bold text-lg text-white">CargoTrace</span>
        </div>

        <div></div> <!-- Spacer for Left side -->

        <!-- Top Widgets Pill Container -->
        <div class="flex flex-wrap items-center gap-3 sm:gap-6 bg-slate-900/80 backdrop-blur-md border border-cyan-500/20 px-5 py-2.5 rounded-2xl shadow-lg shadow-cyan-950/40">
            <!-- Live UTC Clock -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-cyan-500/10 flex items-center justify-center text-cyan-400">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
                <div class="text-xs">
                    <div class="font-bold text-white mono-font flex items-center gap-1.5" id="live-utc-time">
                        UTC {{ gmdate('H:i:s') }}
                    </div>
                    <div class="text-slate-400 text-[11px]" id="live-utc-date">
                        {{ gmdate('M d, Y') }}
                    </div>
                </div>
            </div>

            <div class="hidden sm:block h-6 w-[1px] bg-slate-700/60"></div>

            <!-- Singapore Hub Live Weather -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400">
                    <i data-lucide="sun-medium" class="w-4 h-4"></i>
                </div>
                <div class="text-xs">
                    <div class="font-bold text-white mono-font">
                        {{ round($weather['temperature'] ?? 24) }}°C
                    </div>
                    <div class="text-slate-400 text-[11px] flex items-center gap-1">
                        Singapore Hub
                    </div>
                </div>
            </div>

            <div class="hidden sm:block h-6 w-[1px] bg-slate-700/60"></div>

            <!-- Currency Rate Ticker (USD/IDR) -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400">
                    <i data-lucide="arrow-left-right" class="w-4 h-4"></i>
                </div>
                <div class="text-xs">
                    <div class="font-bold text-white flex items-center gap-1.5 mono-font">
                        USD / IDR
                    </div>
                    <div class="text-slate-300 text-[11px] flex items-center gap-1.5">
                        <span class="mono-font text-white font-medium">Rp {{ number_format($currency['rates']['IDR'] ?? 16602, 0, ',', '.') }}</span>
                        <span class="text-emerald-400 font-semibold text-[10px] bg-emerald-500/10 px-1 py-0.2 rounded border border-emerald-500/20">+0.12%</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT: AUTHENTICATION + ROLE CARDS -->
    <main class="w-full flex-1 flex items-center px-4 sm:px-8 lg:px-14 py-4 z-10">
        <div class="w-full max-w-[540px] glass-panel rounded-3xl p-7 sm:p-9">
            
            <!-- Logo Header -->
            <div class="flex items-center gap-3.5 mb-5">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-cyan-500/20 to-blue-600/20 border border-cyan-400/40 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                    <svg class="w-7 h-7 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                        <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                        <path d="M12 10V4"/>
                        <path d="M12 4h4"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-white flex items-center gap-1.5">
                        Cargo<span class="text-cyan-400">Trace</span>
                    </h1>
                    <p class="text-[10px] tracking-[0.2em] font-semibold text-cyan-300 uppercase">
                        Global Shipment Intelligence
                    </p>
                </div>
            </div>

            <!-- Title & Subtitle -->
            <div class="mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-white">
                    Welcome to <span class="text-cyan-400">CargoTrace</span>
                </h2>
                <p class="text-sm font-medium text-cyan-300/90 mt-0.5">
                    Monitor. Track. Deliver.
                </p>
                <p class="text-xs text-slate-300/80 mt-1.5 leading-relaxed">
                    Real-time global shipment visibility with advanced tracking and maritime intelligence.
                </p>
            </div>

            <!-- Role Selector -->
            <div class="mb-5">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2.5 flex items-center gap-1.5">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-cyan-400"></i>
                    Select Your Role
                </label>
                
                <div class="grid grid-cols-3 gap-2.5" id="role-buttons">
                    <!-- Admin Card -->
                    <a href="{{ route('quick-login', 'admin') }}" id="role-btn-admin"
                        class="role-card relative p-3 rounded-xl border border-cyan-400/80 bg-cyan-500/15 hover:border-cyan-400 hover:bg-cyan-500/25 transition-all text-left flex flex-col justify-between group shadow-lg shadow-cyan-950/40">
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-cyan-500/20 border border-cyan-400/40 flex items-center justify-center text-cyan-400">
                                <i data-lucide="shield-alert" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[9px] font-bold text-cyan-400 bg-cyan-400/10 px-1.5 py-0.5 rounded border border-cyan-400/20">1-Klik</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide flex items-center gap-1">
                                <span>ADMIN</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-cyan-400 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                            <div class="text-[10px] text-slate-300 leading-tight mt-0.5 line-clamp-2">Manage users, carriers, and config.</div>
                        </div>
                    </a>

                    <!-- Staff Card -->
                    <a href="{{ route('quick-login', 'staff') }}" id="role-btn-staff"
                        class="role-card relative p-3 rounded-xl border border-slate-700/80 bg-slate-900/60 hover:border-cyan-400 hover:bg-cyan-500/15 transition-all text-left flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-cyan-500/10 border border-cyan-400/30 flex items-center justify-center text-cyan-400">
                                <i data-lucide="ship" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[9px] font-bold text-slate-400 group-hover:text-cyan-400 transition-colors">1-Klik</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide flex items-center gap-1">
                                <span>STAFF</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-cyan-400 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                            <div class="text-[10px] text-slate-400 group-hover:text-slate-300 leading-tight mt-0.5 line-clamp-2">Create & update shipments, exceptions.</div>
                        </div>
                    </a>

                    <!-- Customer Card -->
                    <a href="{{ route('quick-login', 'customer') }}" id="role-btn-customer"
                        class="role-card relative p-3 rounded-xl border border-slate-700/80 bg-slate-900/60 hover:border-cyan-400 hover:bg-cyan-500/15 transition-all text-left flex flex-col justify-between group">
                        <div class="flex items-center justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-cyan-500/10 border border-cyan-400/30 flex items-center justify-center text-cyan-400">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[9px] font-bold text-slate-400 group-hover:text-cyan-400 transition-colors">1-Klik</span>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide flex items-center gap-1">
                                <span>CUSTOMER</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-cyan-400 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                            <div class="text-[10px] text-slate-400 group-hover:text-slate-300 leading-tight mt-0.5 line-clamp-2">View shipments, ETA & live map.</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="selected_role" id="selected_role" value="admin">

                @if ($errors->any())
                    <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 flex-shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Email Input -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" name="email" id="email" required
                            value="{{ old('email', 'admin@cargotrace.com') }}"
                            placeholder="Email Address"
                            class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-900/80 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition-all">
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" name="password" id="password" required
                            value="password"
                            placeholder="Password"
                            class="w-full pl-10 pr-11 py-3 rounded-xl bg-slate-900/80 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition-all">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white transition-colors">
                            <i data-lucide="eye" id="password-eye-icon" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-300 select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-700 bg-slate-900 text-cyan-500 focus:ring-0 focus:ring-offset-0">
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0)" onclick="alert('Demo reset instructions: Test accounts are seeded with password: password')" class="text-cyan-400 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <!-- Sign In Button -->
                <div class="pt-2">
                    <button type="submit" 
                        class="w-full py-3.5 px-4 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-sm tracking-wide flex items-center justify-center gap-2 shadow-lg shadow-cyan-400/30 hover:shadow-cyan-400/50 transition-all active:scale-[0.99]">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Sign In</span>
                    </button>
                </div>
            </form>

            <!-- Bottom Security Micro Badge -->
            <div class="mt-5 pt-4 border-t border-slate-800/80 flex items-center justify-center gap-2 text-[11px] text-slate-400">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-cyan-400"></i>
                <span>Your data is secure with CargoTrace</span>
            </div>

        </div>
    </main>

    <!-- FOOTER FEATURE STRIP (MATCHING IMAGE BOTTOM BADGES) -->
    <footer class="w-full px-6 py-4 z-20">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center sm:justify-start gap-6 sm:gap-10 text-xs text-slate-300">
            
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-cyan-500/10 border border-cyan-400/20 flex items-center justify-center text-cyan-400">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-semibold text-white">Global Coverage</div>
                    <div class="text-[11px] text-slate-400">Track worldwide shipments</div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-blue-500/10 border border-blue-400/20 flex items-center justify-center text-blue-400">
                    <i data-lucide="activity" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-semibold text-white">Real-Time Data</div>
                    <div class="text-[11px] text-slate-400">Live updates & analytics</div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 border border-emerald-400/20 flex items-center justify-center text-emerald-400">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-semibold text-white">Trusted & Secure</div>
                    <div class="text-[11px] text-slate-400">Enterprise-grade security</div>
                </div>
            </div>

        </div>
    </footer>

    <!-- INTERACTIVE JAVASCRIPT -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Role Presets
        const roles = {
            admin: {
                email: 'admin@cargotrace.com',
                password: 'password'
            },
            staff: {
                email: 'staff@cargotrace.com',
                password: 'password'
            },
            customer: {
                email: 'customer@cargotrace.com',
                password: 'password'
            }
        };

        function selectRole(role) {
            document.getElementById('selected_role').value = role;

            // Highlight Active Card
            ['admin', 'staff', 'customer'].forEach(r => {
                const btn = document.getElementById(`role-btn-${r}`);
                const dot = btn.querySelector('.role-dot');
                const indicator = btn.querySelector('.role-indicator');

                if (r === role) {
                    btn.classList.add('role-card-active');
                    indicator.classList.add('border-cyan-400');
                    dot.classList.remove('bg-transparent');
                    dot.classList.add('bg-cyan-400');
                } else {
                    btn.classList.remove('role-card-active');
                    indicator.classList.remove('border-cyan-400');
                    dot.classList.remove('bg-cyan-400');
                    dot.classList.add('bg-transparent');
                }
            });

            // Auto-fill Demo Credentials
            document.getElementById('email').value = roles[role].email;
            document.getElementById('password').value = roles[role].password;
        }

        // Initialize with 'admin' selected
        selectRole('admin');

        // Toggle Password Visibility
        function togglePasswordVisibility() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('password-eye-icon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                pwd.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // Live UTC Clock
        function updateUtcClock() {
            const now = new Date();
            const hours = String(now.getUTCHours()).padStart(2, '0');
            const minutes = String(now.getUTCMinutes()).padStart(2, '0');
            const seconds = String(now.getUTCSeconds()).padStart(2, '0');
            document.getElementById('live-utc-time').innerText = `UTC ${hours}:${minutes}:${seconds}`;

            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const month = months[now.getUTCMonth()];
            const day = String(now.getUTCDate()).padStart(2, '0');
            const year = now.getUTCFullYear();
            document.getElementById('live-utc-date').innerText = `${month} ${day}, ${year}`;
        }
        setInterval(updateUtcClock, 1000);
        updateUtcClock();
    </script>
</body>
</html>
