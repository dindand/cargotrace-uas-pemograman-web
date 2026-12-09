<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CargoTrace — Global Shipment Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap');

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #031a13;
        }
        .mono {
            font-family: 'JetBrains Mono', monospace;
        }
        .hd-bg {
            background-color: #021c14;
        }
        .hd-bg-layer {
            background-image:
                linear-gradient(90deg, rgba(2, 22, 16, 0.45) 0%, rgba(2, 22, 16, 0.12) 34%, transparent 55%),
                url('{{ asset('images/cargotrace_login_gold.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .role-card {
            background: rgba(6, 30, 22, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 162, 76, 0.26);
            transition: all 0.22s ease;
        }
        .role-card:hover {
            border-color: rgba(246, 196, 83, 0.7);
            background: rgba(10, 42, 31, 0.82);
        }
        .role-card.active {
            border: 1.5px solid #f6c453;
            background: linear-gradient(180deg, rgba(246, 196, 83, 0.16) 0%, rgba(8, 38, 28, 0.88) 100%);
            box-shadow: 0 0 22px rgba(246, 196, 83, 0.28), inset 0 0 14px rgba(246, 196, 83, 0.1);
        }
        .cyber-input {
            background: rgba(6, 26, 20, 0.82);
            backdrop-filter: blur(10px);
            color: #f8fafc !important;
            border: 1px solid rgba(212, 162, 76, 0.32);
            transition: all 0.2s ease;
        }
        .cyber-input::placeholder {
            color: #94a3b8 !important;
        }
        .cyber-input:focus {
            border-color: #f6c453;
            box-shadow: 0 0 0 3px rgba(246, 196, 83, 0.18);
            outline: none;
        }
        .btn-cyan-glow {
            background: linear-gradient(90deg, #e0ab43 0%, #f7cf6b 50%, #e0ab43 100%);
            color: #0b1612 !important;
            box-shadow: 0 6px 24px rgba(246, 196, 83, 0.38);
            transition: all 0.2s ease;
        }
        .btn-cyan-glow:hover {
            filter: brightness(1.07);
            box-shadow: 0 8px 30px rgba(246, 196, 83, 0.55);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="min-h-screen w-full text-slate-100 hd-bg flex flex-col justify-between overflow-x-hidden relative">

    <!-- CLEAN HD EMERALD & GOLD BACKGROUND -->
    <div class="pointer-events-none fixed inset-0 z-0 hd-bg-layer"></div>

    <!-- TOP BAR: LIVE INTELLIGENCE TICKER + LANGUAGE SWITCHER -->
    <header class="w-full px-6 sm:px-10 pt-4 pb-1 flex items-center justify-end gap-3 z-20">
        <!-- Language Switcher (Auto System + Manual ID/EN) -->
        <div class="inline-flex items-center gap-1 bg-[#031c14]/95 backdrop-blur-md border border-[#f6c453]/35 p-1 rounded-xl text-[11px] shadow-xl">
            <button type="button" onclick="window.CargoTraceI18n.setLang('id')" class="lang-btn-id px-2 py-0.5 rounded-md">ID</button>
            <button type="button" onclick="window.CargoTraceI18n.setLang('en')" class="lang-btn-en px-2 py-0.5 rounded-md">EN</button>
        </div>

        <div class="inline-flex flex-wrap items-center gap-4 sm:gap-6 bg-[#031c14]/95 backdrop-blur-md border border-[#f6c453]/35 px-5 py-2.5 rounded-2xl shadow-xl">
            <!-- UTC Clock -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-[#f6c453]/15 border border-[#f6c453]/35 flex items-center justify-center text-[#f6c453]">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                </div>
                <div class="leading-tight">
                    <div id="live-utc-time" class="text-xs font-bold text-white mono">UTC {{ gmdate('H:i:s') }}</div>
                    <div id="live-utc-date" class="text-[10px] text-slate-400">{{ gmdate('M d, Y') }}</div>
                </div>
            </div>

            <div class="hidden sm:block h-6 w-[1px] bg-slate-700/70"></div>

            <!-- Weather -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-amber-500/10 border border-amber-400/20 flex items-center justify-center text-amber-400">
                    <i data-lucide="sun" class="w-3.5 h-3.5"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-xs font-bold text-white mono">{{ round($weather['temperature'] ?? 24) }}°C</div>
                    <div class="text-[10px] text-slate-400">Singapore</div>
                </div>
            </div>

            <div class="hidden sm:block h-6 w-[1px] bg-slate-700/70"></div>

            <!-- Currency -->
            <div class="flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-full bg-emerald-500/10 border border-emerald-400/20 flex items-center justify-center text-emerald-400">
                    <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-xs font-bold text-white mono">USD / IDR</div>
                    <div class="text-[10px] text-slate-200 mono flex items-center gap-1.5">
                        <span>Rp {{ number_format($currency['rates']['IDR'] ?? 16602, 0, ',', '.') }}</span>
                        <span class="text-emerald-400 font-bold">+0.12%</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT: LEFT FLOATING LOGIN PANEL -->
    <main class="flex-1 flex items-center px-6 sm:px-12 lg:px-14 py-2 z-10">
        <div class="w-full max-w-[440px] space-y-3.5">

            <!-- Brand Logo -->
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-xl bg-[#f6c453]/15 border border-[#f6c453]/45 flex items-center justify-center shadow-lg shadow-[#f6c453]/20">
                    <svg class="w-7 h-7 text-[#f6c453]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>
                        <path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/>
                        <path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/>
                        <path d="M12 10V4"/>
                        <path d="M12 4h4"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-none">
                        Cargo<span class="text-[#f6c453]">Trace</span>
                    </h1>
                    <p class="text-[10px] tracking-[0.22em] font-semibold text-emerald-100/80 uppercase mt-1">
                        Global Shipment Intelligence
                    </p>
                </div>
            </div>

            <!-- Welcome Heading -->
            <div>
                <h2 class="text-2xl sm:text-[26px] font-bold text-white leading-tight">
                    Welcome to <span class="text-[#f6c453]">CargoTrace</span>
                </h2>
                <p class="text-sm font-semibold text-slate-200 mt-1">
                    Monitor. Track. Deliver.
                </p>
                <p class="text-xs text-slate-300/85 mt-1 leading-relaxed">
                    Real-time global shipment visibility with advanced tracking and maritime intelligence.
                </p>
            </div>

            <!-- Role Selector -->
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-200 flex items-center gap-1.5">
                        <i data-lucide="users" class="w-3.5 h-3.5 text-[#f6c453]"></i>
                        Select Your Role
                    </span>
                    <span class="text-[10px] text-[#f6c453]/90">Klik role untuk isi otomatis • Double-klik untuk langsung masuk</span>
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    <!-- ADMIN CARD -->
                    <div onclick="selectRole('admin')" ondblclick="window.location.href='{{ route('quick-login', 'admin') }}'" id="card-admin"
                        class="role-card active rounded-xl p-3 cursor-pointer select-none flex flex-col justify-between">
                        <div class="flex items-start justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-[#f6c453]/20 border border-[#f6c453]/40 flex items-center justify-center text-[#f6c453]">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                            </div>
                            <div class="role-check w-4 h-4 rounded-full bg-[#f6c453] flex items-center justify-center text-slate-950">
                                <i data-lucide="check" class="w-2.5 h-2.5 stroke-[3]"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide text-center">ADMIN</div>
                            <p class="text-[9.5px] text-slate-300 leading-snug text-center mt-1">
                                Manage users, carriers, and system configuration.
                            </p>
                        </div>
                    </div>

                    <!-- STAFF CARD -->
                    <div onclick="selectRole('staff')" ondblclick="window.location.href='{{ route('quick-login', 'staff') }}'" id="card-staff"
                        class="role-card rounded-xl p-3 cursor-pointer select-none flex flex-col justify-between">
                        <div class="flex items-start justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-[#f6c453]/10 border border-[#f6c453]/25 flex items-center justify-center text-[#f6c453]">
                                <i data-lucide="ship" class="w-4 h-4"></i>
                            </div>
                            <div class="role-check w-4 h-4 rounded-full border border-slate-500/70 flex items-center justify-center text-transparent">
                                <i data-lucide="check" class="w-2.5 h-2.5 stroke-[3]"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide text-center">STAFF</div>
                            <p class="text-[9.5px] text-slate-300 leading-snug text-center mt-1">
                                Create and update shipments, manage operations.
                            </p>
                        </div>
                    </div>

                    <!-- CUSTOMER CARD -->
                    <div onclick="selectRole('customer')" ondblclick="window.location.href='{{ route('quick-login', 'customer') }}'" id="card-customer"
                        class="role-card rounded-xl p-3 cursor-pointer select-none flex flex-col justify-between">
                        <div class="flex items-start justify-between mb-2">
                            <div class="w-7 h-7 rounded-lg bg-[#f6c453]/10 border border-[#f6c453]/25 flex items-center justify-center text-[#f6c453]">
                                <i data-lucide="package-check" class="w-4 h-4"></i>
                            </div>
                            <div class="role-check w-4 h-4 rounded-full border border-slate-500/70 flex items-center justify-center text-transparent">
                                <i data-lucide="check" class="w-2.5 h-2.5 stroke-[3]"></i>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white tracking-wide text-center">CUSTOMER</div>
                            <p class="text-[9.5px] text-slate-300 leading-snug text-center mt-1">
                                View your shipments, track status and ETA.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-3.5">
                @csrf

                @if ($errors->any())
                    <div class="p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs flex items-center gap-2">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 flex-shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Email -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </div>
                    <input type="email" name="email" id="email" required
                        value="{{ old('email', 'admin@cargotrace.com') }}"
                        placeholder="Email Address"
                        class="cyber-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm text-white placeholder-slate-400">
                </div>

                <!-- Password -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </div>
                    <input type="password" name="password" id="password" required
                        value="password"
                        placeholder="Password"
                        class="cyber-input w-full pl-10 pr-11 py-2.5 rounded-xl text-sm text-white placeholder-slate-400">
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white z-10">
                        <i data-lucide="eye" id="eye-icon" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Remember me & Forgot password -->
                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-300 select-none">
                        <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-slate-600 bg-slate-900 text-[#f6c453] focus:ring-0">
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0)" onclick="alert('Akun Demo:\n• Admin: admin@cargotrace.com\n• Staff: staff@cargotrace.com\n• Customer: customer@cargotrace.com\nPassword semua akun: password')" class="text-[#f6c453] hover:underline font-medium">
                        Forgot password?
                    </a>
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="btn-cyan-glow w-full py-2.5 px-4 rounded-xl text-slate-950 font-bold text-sm flex items-center justify-center gap-2">
                    <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                    <span>Sign In</span>
                </button>

                <!-- 1-Click Direct Demo Links -->
                <div class="flex items-center justify-center gap-2 pt-1 text-[11px] text-slate-300">
                    <span>Masuk instan 1-klik:</span>
                    <a href="{{ route('quick-login', 'admin') }}" class="text-rose-300 hover:text-rose-200 underline font-semibold">Admin</a>
                    <span>•</span>
                    <a href="{{ route('quick-login', 'staff') }}" class="text-cyan-300 hover:text-cyan-200 underline font-semibold">Staff</a>
                    <span>•</span>
                    <a href="{{ route('quick-login', 'customer') }}" class="text-emerald-300 hover:text-emerald-200 underline font-semibold">Customer</a>
                </div>
            </form>

            <!-- Security Note -->
            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-400 pt-1">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-slate-300"></i>
                <span>Your data is secure with CargoTrace</span>
            </div>

        </div>
    </main>

    <!-- FOOTER FEATURE STRIP (MATCHING REFERENCE BOTTOM BADGES) -->
    <footer class="w-full px-6 sm:px-12 lg:px-14 py-3 z-10">
        <div class="flex flex-wrap items-center justify-center lg:justify-end">
            <div class="inline-flex flex-wrap items-center gap-6 sm:gap-10 text-xs bg-[#031c14]/95 backdrop-blur-md border border-[#f6c453]/25 px-6 py-3 rounded-2xl shadow-xl">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-[#f6c453]/15 border border-[#f6c453]/35 flex items-center justify-center text-[#f6c453]">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-bold text-white">Global Coverage</div>
                    <div class="text-[11px] text-slate-300">Track worldwide shipments</div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-[#f6c453]/15 border border-[#f6c453]/35 flex items-center justify-center text-[#f6c453]">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-bold text-white">Real-Time Data</div>
                    <div class="text-[11px] text-slate-300">Live updates & analytics</div>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-[#f6c453]/15 border border-[#f6c453]/35 flex items-center justify-center text-[#f6c453]">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </div>
                <div>
                    <div class="font-bold text-white">Trusted & Secure</div>
                    <div class="text-[11px] text-slate-300">Enterprise-grade security</div>
                </div>
            </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/cargotrace-i18n.js') }}"></script>
    <script>
        lucide.createIcons();

        const roleCredentials = {
            admin: { email: 'admin@cargotrace.com', password: 'password' },
            staff: { email: 'staff@cargotrace.com', password: 'password' },
            customer: { email: 'customer@cargotrace.com', password: 'password' }
        };

        function selectRole(role) {
            ['admin', 'staff', 'customer'].forEach(r => {
                const card = document.getElementById('card-' + r);
                const check = card.querySelector('.role-check');

                if (r === role) {
                    card.classList.add('active');
                    check.className = 'role-check w-4 h-4 rounded-full bg-[#f6c453] flex items-center justify-center text-slate-950';
                } else {
                    card.classList.remove('active');
                    check.className = 'role-check w-4 h-4 rounded-full border border-slate-500/70 flex items-center justify-center text-transparent';
                }
            });

            document.getElementById('email').value = roleCredentials[role].email;
            document.getElementById('password').value = roleCredentials[role].password;
        }

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        function updateUtcClock() {
            const now = new Date();
            const h = String(now.getUTCHours()).padStart(2, '0');
            const m = String(now.getUTCMinutes()).padStart(2, '0');
            const s = String(now.getUTCSeconds()).padStart(2, '0');
            document.getElementById('live-utc-time').innerText = `UTC ${h}:${m}:${s}`;

            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            document.getElementById('live-utc-date').innerText = `${months[now.getUTCMonth()]} ${String(now.getUTCDate()).padStart(2, '0')}, ${now.getUTCFullYear()}`;
        }
        setInterval(updateUtcClock, 1000);
        updateUtcClock();
    </script>
</body>
</html>
