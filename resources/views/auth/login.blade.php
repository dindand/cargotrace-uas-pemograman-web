<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CargoTrace — Global Shipment Intelligence</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap');
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body, html {
            height: 100%;
            width: 100%;
            overflow: hidden;
            background-color: #040d1a;
            font-family: 'Inter', system-ui, sans-serif;
        }

        /* 16:9 Aspect Ratio Master Stage */
        .stage-container {
            position: relative;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #040d1a;
        }

        .stage-canvas {
            position: relative;
            width: 100%;
            height: 100%;
            max-width: calc(100vh * (16 / 9));
            max-height: calc(100vw * (9 / 16));
            aspect-ratio: 16 / 9;
            background-image: url('/images/cargotrace_bg.webp');
            background-size: 100% 100%;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 0 80px rgba(0, 0, 0, 0.9);
        }

        /* Interactive Hotspots matching exact image coordinates (1024x576) */
        .hotspot {
            position: absolute;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .role-hotspot {
            border-radius: 10px;
            cursor: pointer;
        }

        .role-hotspot:hover {
            box-shadow: 0 0 18px rgba(0, 216, 246, 0.6), inset 0 0 12px rgba(0, 216, 246, 0.2);
            border: 1.5px solid #00d8f6 !important;
        }

        .role-active {
            box-shadow: 0 0 20px rgba(0, 216, 246, 0.7);
            border: 2px solid #00d8f6 !important;
        }

        .input-hotspot {
            background: transparent;
            color: #ffffff;
            font-size: 0.95vw;
            font-weight: 500;
            outline: none;
            border: none;
            padding-left: 3.2vw;
            padding-right: 2.5vw;
        }

        @media (min-width: 1920px) {
            .input-hotspot {
                font-size: 14px;
                padding-left: 45px;
                padding-right: 35px;
            }
        }

        .btn-hotspot {
            cursor: pointer;
            border-radius: 9999px;
            transition: all 0.2s ease;
        }

        .btn-hotspot:hover {
            box-shadow: 0 0 25px rgba(0, 216, 246, 0.85);
            filter: brightness(1.15);
        }

        .btn-hotspot:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <div class="stage-container">
        <div class="stage-canvas">
            
            <!-- FORM WRAPPER -->
            <form action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf
                <input type="hidden" name="selected_role" id="selected_role" value="admin">

                <!-- 1. TOP-RIGHT LIVE TICKER (OVERLAY FOR LIVE TIME & WEATHER) -->
                <div class="hotspot flex items-center justify-between text-white"
                     style="top: 5.6%; right: 4.8%; width: 33.2%; height: 6.8%; font-family: 'JetBrains Mono', monospace; font-size: 0.75vw;">
                    <!-- UTC Clock -->
                    <div class="w-1/3 text-center pr-1 flex flex-col justify-center">
                        <span id="canvas-utc-time" class="font-bold text-white tracking-wider" style="font-size: 0.8vw;">UTC {{ gmdate('H:i:s') }}</span>
                        <span id="canvas-utc-date" class="text-slate-300 tracking-tight" style="font-size: 0.65vw;">{{ gmdate('M d, Y') }}</span>
                    </div>

                    <!-- Weather -->
                    <div class="w-1/3 text-center px-1 flex flex-col justify-center">
                        <span class="font-bold text-white" style="font-size: 0.8vw;">{{ round($weather['temperature'] ?? 24) }}°C</span>
                        <span class="text-slate-300 tracking-tight" style="font-size: 0.65vw;">Singapore</span>
                    </div>

                    <!-- Currency -->
                    <div class="w-1/3 text-center pl-1 flex flex-col justify-center">
                        <span class="font-bold text-white tracking-tight" style="font-size: 0.75vw;">USD / IDR</span>
                        <span class="text-slate-200" style="font-size: 0.65vw;">
                            Rp {{ number_format($currency['rates']['IDR'] ?? 16602, 0, ',', '.') }} 
                            <span class="text-emerald-400 font-bold">+0.12%</span>
                        </span>
                    </div>
                </div>

                <!-- 2. ROLE CARD 1: ADMIN (CLICK TO INSTANTLY ENTER AS ADMIN) -->
                <a href="{{ route('quick-login', 'admin') }}" 
                   title="Click to directly enter as Administrator"
                   class="hotspot role-hotspot role-active" 
                   id="role-card-admin"
                   style="top: 42.4%; left: 5.8%; width: 9.6%; height: 15.6%;">
                </a>

                <!-- 3. ROLE CARD 2: STAFF (CLICK TO INSTANTLY ENTER AS STAFF) -->
                <a href="{{ route('quick-login', 'staff') }}" 
                   title="Click to directly enter as Logistics Staff"
                   class="hotspot role-hotspot" 
                   id="role-card-staff"
                   style="top: 42.4%; left: 16.1%; width: 9.6%; height: 15.6%;">
                </a>

                <!-- 4. ROLE CARD 3: CUSTOMER (CLICK TO INSTANTLY ENTER AS CUSTOMER) -->
                <a href="{{ route('quick-login', 'customer') }}" 
                   title="Click to directly enter as Customer"
                   class="hotspot role-hotspot" 
                   id="role-card-customer"
                   style="top: 42.4%; left: 26.4%; width: 9.6%; height: 15.6%;">
                </a>

                <!-- 5. EMAIL INPUT HOTSPOT -->
                <input type="email" name="email" id="email" required
                       value="admin@cargotrace.com"
                       placeholder="Email Address"
                       class="hotspot input-hotspot"
                       style="top: 61.1%; left: 5.8%; width: 30.2%; height: 6.2%;">

                <!-- 6. PASSWORD INPUT HOTSPOT -->
                <input type="password" name="password" id="password" required
                       value="password"
                       placeholder="Password"
                       class="hotspot input-hotspot"
                       style="top: 69.1%; left: 5.8%; width: 30.2%; height: 6.2%;">

                <!-- Password Toggle Eye Icon Click Area -->
                <div onclick="togglePasswordVisibility()" 
                     title="Toggle password visibility"
                     class="hotspot cursor-pointer flex items-center justify-center text-slate-400 hover:text-white"
                     style="top: 69.1%; left: 32.5%; width: 3.5%; height: 6.2%;">
                    <i data-lucide="eye" id="password-eye-icon" class="w-4 h-4 opacity-70 hover:opacity-100"></i>
                </div>

                <!-- 7. REMEMBER ME CHECKBOX HOTSPOT -->
                <div class="hotspot flex items-center gap-1.5 cursor-pointer"
                     style="top: 76.0%; left: 5.8%; width: 14%; height: 2.8%;">
                    <input type="checkbox" name="remember" id="remember" checked
                           class="w-3.5 h-3.5 rounded border-slate-700 bg-slate-900 text-cyan-400 focus:ring-0 cursor-pointer opacity-80">
                </div>

                <!-- 8. FORGOT PASSWORD LINK HOTSPOT -->
                <a href="javascript:void(0)" 
                   onclick="alert('All test accounts are seeded with password: password')"
                   class="hotspot cursor-pointer"
                   title="Reset Password"
                   style="top: 76.0%; left: 27.5%; width: 8.5%; height: 2.8%;">
                </a>

                <!-- 9. SIGN IN BUTTON HOTSPOT (CLICK TO SUBMIT / INSTANT SIGN IN) -->
                <button type="submit" 
                        id="signInBtn"
                        title="Click to Sign In"
                        class="hotspot btn-hotspot"
                        style="top: 79.5%; left: 5.8%; width: 30.2%; height: 5.2%;">
                </button>

            </form>

        </div>
    </div>

    <!-- SCRIPT FOR LIVE CLOCK & PASSWORD TOGGLE -->
    <script>
        lucide.createIcons();

        // Live UTC Clock
        function updateClock() {
            const timeEl = document.getElementById('canvas-utc-time');
            const dateEl = document.getElementById('canvas-utc-date');
            if (!timeEl) return;

            const now = new Date();
            const h = String(now.getUTCHours()).padStart(2, '0');
            const m = String(now.getUTCMinutes()).padStart(2, '0');
            const s = String(now.getUTCSeconds()).padStart(2, '0');
            timeEl.innerText = `UTC ${h}:${m}:${s}`;

            const months = ['Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'];
            const month = months[now.getUTCMonth()];
            const day = String(now.getUTCDate()).padStart(2, '0');
            const year = now.getUTCFullYear();
            if (dateEl) {
                dateEl.innerText = `${month} ${day}, ${year}`;
            }
        }
        setInterval(updateClock, 1000);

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
    </script>
</body>
</html>
