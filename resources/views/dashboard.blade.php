@extends('layouts.app')

@section('title', 'Fleet Radar & Live Map')

@section('content')
<div class="space-y-6">

    <!-- ROLE CONTEXT BANNER (MAKES 3 ROLES IMMEDIATELY CLEAR) -->
    <div class="glass-panel rounded-2xl p-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border {{ 
        Auth::user()->role === 'admin' ? 'border-rose-500/30 bg-rose-950/10' :
        (Auth::user()->role === 'staff' ? 'border-cyan-500/30 bg-cyan-950/10' : 'border-emerald-500/30 bg-emerald-950/10')
    }}">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 {{ 
                Auth::user()->role === 'admin' ? 'bg-rose-500/15 text-rose-400 border border-rose-500/30' :
                (Auth::user()->role === 'staff' ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-500/30' : 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30')
            }}">
                <i data-lucide="{{ Auth::user()->role === 'admin' ? 'shield-alert' : (Auth::user()->role === 'staff' ? 'ship' : 'user-check') }}" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-white">
                        @if(Auth::user()->role === 'admin')
                            Mode Administrator — Kontrol Penuh Sistem
                        @elseif(Auth::user()->role === 'staff')
                            Mode Logistics Staff — Operasional Pengiriman
                        @else
                            Mode Customer — Portal Pelacakan Klien ({{ Auth::user()->company_name ?? Auth::user()->name }})
                        @endif
                    </span>
                </div>
                <p class="text-xs text-slate-300 mt-0.5">
                    @if(Auth::user()->role === 'admin')
                        Anda melihat seluruh shipment global, mengelola master data & pengguna, serta dapat memeriksa Audit Log keamanan.
                    @elseif(Auth::user()->role === 'staff')
                        Tugas Anda: Daftarkan shipment baru, perbarui status perjalanan, input koordinat kapal, dan tangani kendala (exceptions).
                    @else
                        Anda hanya melihat pengiriman milik perusahaan Anda. Pantau posisi live di peta, estimasi tiba (ETA), dan notifikasi kendala.
                    @endif
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs flex-shrink-0">
            <a href="{{ route('guide') }}" class="px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 border border-slate-700 text-slate-200 font-semibold flex items-center gap-1.5">
                <i data-lucide="book-open" class="w-3.5 h-3.5 text-cyan-400"></i>
                <span>Panduan 3 Role</span>
            </a>
            @if(Auth::user()->isStaff())
                <a href="{{ route('shipments.create') }}" class="px-3 py-1.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold flex items-center gap-1.5">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Shipment</span>
                </a>
                <a href="{{ route('simulator.index') }}" class="px-3 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 border border-amber-500/30 text-amber-200 font-semibold flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Simulator</span>
                </a>
            @endif
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.users') }}" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 font-semibold flex items-center gap-1.5">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    <span>Kelola User</span>
                </a>
                <a href="{{ route('admin.master') }}" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 font-semibold flex items-center gap-1.5">
                    <i data-lucide="database" class="w-3.5 h-3.5"></i>
                    <span>Carrier & Lokasi</span>
                </a>
                <a href="{{ route('admin.audit') }}" class="px-3 py-1.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 text-rose-200 font-semibold flex items-center gap-1.5">
                    <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                    <span>Audit Log</span>
                </a>
            @endif
        </div>
    </div>

    <!-- TOP KPI SUMMARY STRIP -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
        
        <!-- Total Shipments -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Total Fleet</span>
                <div class="w-7 h-7 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-white mono-font">{{ $totalShipments }}</span>
                <span class="text-[10px] text-slate-400">Active</span>
            </div>
        </div>

        <!-- In Transit -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">In Transit</span>
                <div class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center">
                    <i data-lucide="navigation" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-cyan-400 mono-font">{{ $inTransitCount }}</span>
                <span class="text-[10px] text-blue-400 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span> Live Moving
                </span>
            </div>
        </div>

        <!-- Delivered -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Delivered</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mono-font">{{ $deliveredCount }}</span>
                <span class="text-[10px] text-emerald-400">Completed</span>
            </div>
        </div>

        <!-- Delayed -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Delayed</span>
                <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-400 flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-rose-400 mono-font">{{ $delayedCount }}</span>
                <span class="text-[10px] text-rose-400 font-semibold">{{ $openExceptionsCount }} Exceptions</span>
            </div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">On-Time Rate</span>
                <div class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center">
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-white mono-font">{{ $onTimeRate }}%</span>
                <span class="text-[10px] text-amber-300">Target > 90%</span>
            </div>
        </div>

    </div>

    <!-- RADAR MAP & FILTER SECTION -->
    <div class="glass-panel rounded-3xl p-5 sm:p-6 space-y-4">
        
        <!-- Header Controls & Filters -->
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i data-lucide="radar" class="w-5 h-5 text-cyan-400"></i>
                    Global Fleet Visibility Radar
                </h2>
                <p class="text-xs text-slate-400">
                    Live geospatial tracking with multimodal routing (🚢 Ocean, ✈️ Air, 🚚 Land).
                </p>
            </div>

            <!-- Mode Filter Tabs -->
            <div class="flex flex-col items-start lg:items-end gap-2">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <button type="button" onclick="setModeFilter('ALL')" id="filter-btn-ALL"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-cyan-400/40 bg-cyan-500/20 text-cyan-300 font-semibold">
                        Semua Jalur ({{ $shipments->count() }})
                    </button>
                    <button type="button" onclick="setModeFilter('SEA')" id="filter-btn-SEA"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                        🚢 Kapal Laut ({{ $shipments->where('transport_mode', 'SEA')->count() }})
                    </button>
                    <button type="button" onclick="setModeFilter('AIR')" id="filter-btn-AIR"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                        ✈️ Pesawat ({{ $shipments->where('transport_mode', 'AIR')->count() }})
                    </button>
                    <button type="button" onclick="setModeFilter('LAND')" id="filter-btn-LAND"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                        🚚 Darat ({{ $shipments->where('transport_mode', 'LAND')->count() }})
                    </button>
                </div>

                <!-- Source & Trade Filters (Asli Biru vs Buatan Merah, Ekspor/Impor) -->
                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                    <button type="button" onclick="setSourceFilter('ALL')" id="source-btn-ALL"
                        class="source-filter-btn px-2.5 py-1 rounded-lg border border-cyan-400/40 bg-cyan-500/15 text-cyan-200 font-semibold">
                        Semua Sumber
                    </button>
                    <button type="button" onclick="setSourceFilter('SYSTEM')" id="source-btn-SYSTEM"
                        class="source-filter-btn px-2.5 py-1 rounded-lg border border-slate-700 bg-slate-900/60 text-blue-300 hover:border-blue-400/50">
                        🔵 Asli Sistem ({{ $shipments->where('is_simulation', false)->count() }})
                    </button>
                    <button type="button" onclick="setSourceFilter('CUSTOM')" id="source-btn-CUSTOM"
                        class="source-filter-btn px-2.5 py-1 rounded-lg border border-slate-700 bg-slate-900/60 text-rose-300 hover:border-rose-400/50">
                        🔴 Buatan / Dummy ({{ $shipments->where('is_simulation', true)->count() }})
                    </button>
                    <span class="text-slate-600 hidden sm:inline">|</span>
                    <button type="button" onclick="setTradeFilter('ALL')" id="trade-btn-ALL"
                        class="trade-filter-btn px-2.5 py-1 rounded-lg border border-cyan-400/40 bg-cyan-500/15 text-cyan-200 font-semibold">
                        Ekspor & Impor
                    </button>
                    <button type="button" onclick="setTradeFilter('EXPORT')" id="trade-btn-EXPORT"
                        class="trade-filter-btn px-2.5 py-1 rounded-lg border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                        📤 Ekspor
                    </button>
                    <button type="button" onclick="setTradeFilter('IMPORT')" id="trade-btn-IMPORT"
                        class="trade-filter-btn px-2.5 py-1 rounded-lg border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                        📥 Impor
                    </button>
                </div>
            </div>
        </div>

        <!-- The Map Canvas -->
        <div class="relative w-full rounded-2xl overflow-hidden border border-emerald-200" style="height: 520px;">
            <div id="fleetMap" style="height: 520px; width: 100%; z-index: 1;"></div>

            <!-- Map Theme Toggle -->
            <div class="absolute top-3 right-3 z-[1000] flex items-center gap-1.5 bg-white/95 backdrop-blur-md border border-emerald-200 p-1 rounded-xl text-[10px] font-bold shadow-sm">
                <button type="button" onclick="setMapTheme('light')" id="theme-light-btn" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white">Peta Terang</button>
                <button type="button" onclick="setMapTheme('dark')" id="theme-dark-btn" class="px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800">Mode Gelap</button>
            </div>

            <!-- Legend Overlay -->
            <div class="absolute bottom-4 right-4 z-[1000] bg-slate-900/90 backdrop-blur-md border border-cyan-500/30 px-3.5 py-2.5 rounded-xl text-[11px] text-slate-300 space-y-1.5 shadow-xl">
                <div class="font-bold text-white text-[10px] uppercase tracking-wider mb-1">Radar Legend</div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-blue-500 border border-blue-300"></span>
                    <span class="text-blue-200 font-semibold">Pemantauan Asli Sistem</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 border border-rose-300"></span>
                    <span class="text-rose-200 font-semibold">Data Buatan / Dummy</span>
                </div>
                <div class="pt-1 border-t border-slate-800 space-y-1 text-[10px] text-slate-300">
                    <div class="flex items-center justify-between gap-3">
                        <span>🚢 Kapal Laut</span>
                        <span class="text-slate-400">Garis Solid</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span>✈️ Pesawat</span>
                        <span class="text-slate-400">Garis Titik</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span>🚚 Darat</span>
                        <span class="text-slate-400">Garis Putus</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-1 border-t border-slate-800">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="text-amber-300">Terlambat / Delay</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SHIPMENT INVENTORY & STATUS TABLE -->
    <div class="glass-panel rounded-3xl p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="list" class="w-4 h-4 text-cyan-400"></i>
                    Tracked Shipment Manifest
                </h3>
                <p class="text-xs text-slate-400">Detailed operational logs with ETA calculation and exception status.</p>
            </div>

            <!-- Quick Search Bar -->
            <form action="{{ route('dashboard') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Number, Port, Cargo..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-900/80 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                </div>
                @if(request('search'))
                    <a href="{{ route('dashboard') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white" title="Clear Filter">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </a>
                @endif
            </form>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px] tracking-wider bg-slate-900/40">
                        <th class="py-3 px-4">Shipment #</th>
                        <th class="py-3 px-4">Mode & Carrier</th>
                        <th class="py-3 px-4">Origin & Destination</th>
                        <th class="py-3 px-4">Current Waypoint</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">ETA & Delay</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-200">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-slate-800/40 transition-colors shipment-row"
                            data-mode="{{ $s->transport_mode }}"
                            data-source="{{ $s->is_simulation ? 'CUSTOM' : 'SYSTEM' }}"
                            data-trade="{{ $s->trade_type ?? 'EXPORT' }}">
                            <!-- Shipment Number & Type -->
                            <td class="py-3.5 px-4 font-semibold text-white">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-cyan-400 hover:underline mono-font flex items-center gap-1.5">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[11px] text-slate-400 truncate max-w-[180px]">{{ $s->cargo_type }}</div>
                                <div class="flex flex-wrap items-center gap-1 mt-1">
                                    @if($s->is_simulation)
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-500/15 text-rose-300 border border-rose-500/40 uppercase">
                                            🔴 BUATAN / DUMMY
                                        </span>
                                    @else
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-500/15 text-blue-300 border border-blue-500/40 uppercase">
                                            🔵 ASLI SISTEM
                                        </span>
                                    @endif
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-bold bg-slate-800 text-slate-300 border border-slate-700 uppercase">
                                        {{ ($s->trade_type ?? 'EXPORT') === 'IMPORT' ? '📥 IMPOR' : (($s->trade_type ?? 'EXPORT') === 'DOMESTIC' ? '🏠 DOMESTIK' : '📤 EKSPOR') }}
                                    </span>
                                </div>
                            </td>

                            <!-- Transport Mode & Carrier -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 font-medium text-white">
                                    @if($s->transport_mode === 'SEA')
                                        <span class="text-cyan-400">🚢 Ocean Freight</span>
                                    @elseif($s->transport_mode === 'AIR')
                                        <span class="text-indigo-400">✈️ Air Cargo</span>
                                    @else
                                        <span class="text-amber-400">🚚 Land Truck</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-400">{{ $s->carrier->name ?? 'Standard Dispatch' }}</div>
                            </td>

                            <!-- Origin & Destination -->
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-white">{{ $s->origin->city }} ({{ $s->origin->country_code }})</div>
                                <div class="text-slate-400 flex items-center gap-1">
                                    <i data-lucide="arrow-down" class="w-3 h-3 text-cyan-400"></i>
                                    {{ $s->destination->city }} ({{ $s->destination->country_code }})
                                </div>
                            </td>

                            <!-- Current Waypoint -->
                            <td class="py-3.5 px-4 text-slate-300 max-w-[200px]">
                                <div class="truncate font-medium text-white">{{ $s->current_location_name ?? $s->origin->name }}</div>
                                <div class="text-[10px] text-slate-400 mono-font">
                                    {{ number_format($s->current_latitude ?? 0, 3) }}°, {{ number_format($s->current_longitude ?? 0, 3) }}°
                                </div>
                            </td>

                            <!-- Current Status -->
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ 
                                    $s->current_status === 'DELIVERED' ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' :
                                    ($s->current_status === 'IN_TRANSIT' ? 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30 animate-pulse' :
                                    ($s->current_status === 'PICKED_UP' ? 'bg-blue-500/10 text-blue-300 border-blue-500/30' : 'bg-slate-700/40 text-slate-300 border-slate-600'))
                                }}">
                                    {{ $s->current_status }}
                                </span>
                            </td>

                            <!-- ETA & Delay -->
                            <td class="py-3.5 px-4">
                                <div class="mono-font text-white">{{ $s->estimated_arrival->format('M d, H:i') }}</div>
                                @if($s->current_status === 'DELIVERED')
                                    <div class="text-[10px] text-emerald-400 font-semibold mt-0.5">✅ Sudah Sampai</div>
                                @elseif($s->is_delayed)
                                    <div class="text-[10px] text-rose-400 font-bold flex items-center gap-1 mt-0.5">
                                        <i data-lucide="clock-alert" class="w-3 h-3"></i>
                                        Telat +{{ $s->delay_duration_hours }} jam ({{ $s->delay_severity }})
                                    </div>
                                @else
                                    @php
                                        $diffHours = max(0, now()->diffInHours($s->estimated_arrival, false));
                                        $days = intdiv($diffHours, 24);
                                        $hours = $diffHours % 24;
                                        if ($days >= 7) {
                                            $weeks = intdiv($days, 7);
                                            $remDays = $days % 7;
                                            $etaHuman = "Tiba {$weeks} minggu" . ($remDays > 0 ? " {$remDays} hari" : '') . " lagi";
                                        } elseif ($days > 0) {
                                            $etaHuman = "Tiba {$days} hari" . ($hours > 0 ? " {$hours} jam" : '') . " lagi";
                                        } else {
                                            $etaHuman = $diffHours > 0 ? "Tiba {$hours} jam lagi" : "Segera tiba";
                                        }
                                    @endphp
                                    <div class="text-[10px] text-cyan-300 font-semibold mt-0.5">⏳ {{ $etaHuman }}</div>
                                @endif
                            </td>

                            <!-- Action -->
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-cyan-500/20 border border-slate-700 hover:border-cyan-400/40 text-cyan-300 transition-all font-semibold">
                                    <span>Track</span>
                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">
                                No shipments found matching the specified query.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/cargotrace-routing.js') }}"></script>
<script>
    const mapPoints = @json($mapPoints);

    // Initialize Map with OpenStreetMap (Single World Map, no horizontal wrap/duplication)
    const map = L.map('fleetMap', {
        zoomControl: true,
        attributionControl: true,
        minZoom: 2,
        maxBounds: [[-85, -180], [85, 180]],
        maxBoundsViscosity: 1.0,
        worldCopyJump: false
    }).setView([15.0, 65.0], 2);

    // OpenStreetMap Tile Layer (Reliable & compliant with Slide 9 attribution)
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        noWrap: true,
        bounds: [[-85, -180], [85, 180]],
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    setTimeout(() => map.invalidateSize(), 300);

    function setMapTheme(theme) {
        const el = document.getElementById('fleetMap');
        const darkBtn = document.getElementById('theme-dark-btn');
        const lightBtn = document.getElementById('theme-light-btn');
        if (theme === 'dark') {
            el.classList.add('dark-osm-tiles');
            darkBtn.className = 'px-2.5 py-1 rounded-lg bg-emerald-600 text-white';
            lightBtn.className = 'px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800';
        } else {
            el.classList.remove('dark-osm-tiles');
            lightBtn.className = 'px-2.5 py-1 rounded-lg bg-emerald-600 text-white';
            darkBtn.className = 'px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800';
        }
    }

    let markersLayer = L.layerGroup().addTo(map);
    let routesLayer = L.layerGroup().addTo(map);
    let movingVehicles = [];
    let animationTimer = null;

    let activeMode = 'ALL';
    let activeSource = 'ALL';
    let activeTrade = 'ALL';

    function formatRemainingEta(etaIso, status, isDelayed, delayHours) {
        if (status === 'DELIVERED') return '<span style="color:#34d399;font-weight:700;">✅ Sudah Sampai</span>';
        if (isDelayed) return `<span style="color:#fbbf24;font-weight:700;">⚠️ Telat +${delayHours} jam</span>`;
        if (!etaIso) return '<span style="color:#38bdf8;">Dalam Perjalanan</span>';

        const diffMs = new Date(etaIso).getTime() - Date.now();
        if (diffMs <= 0) return '<span style="color:#38bdf8;font-weight:700;">⏳ Segera Tiba</span>';

        const totalHours = Math.floor(diffMs / 3600000);
        const days = Math.floor(totalHours / 24);
        const hours = totalHours % 24;

        if (days >= 7) {
            const weeks = Math.floor(days / 7);
            const remDays = days % 7;
            return `<span style="color:#38bdf8;font-weight:700;">⏳ Tiba ${weeks} minggu${remDays > 0 ? ' ' + remDays + ' hari' : ''} lagi</span>`;
        }
        if (days > 0) {
            return `<span style="color:#38bdf8;font-weight:700;">⏳ Tiba ${days} hari${hours > 0 ? ' ' + hours + ' jam' : ''} lagi</span>`;
        }
        return `<span style="color:#38bdf8;font-weight:700;">⏳ Tiba ${Math.max(1, hours)} jam lagi</span>`;
    }

    function interpolateAlongPath(path, progress) {
        if (!path || path.length === 0) return null;
        if (path.length === 1 || progress <= 0) return path[0];
        if (progress >= 1) return path[path.length - 1];

        let totalLen = 0;
        const segLens = [];
        for (let i = 0; i < path.length - 1; i++) {
            const dLat = path[i + 1][0] - path[i][0];
            const dLng = path[i + 1][1] - path[i][1];
            // Skip antimeridian jump segments
            const len = Math.abs(dLng) > 180 ? 0 : Math.hypot(dLat, dLng);
            segLens.push(len);
            totalLen += len;
        }
        if (totalLen === 0) return path[0];

        const target = totalLen * progress;
        let acc = 0;
        for (let i = 0; i < segLens.length; i++) {
            const len = segLens[i];
            if (acc + len >= target && len > 0) {
                const localT = (target - acc) / len;
                return [
                    path[i][0] + (path[i + 1][0] - path[i][0]) * localT,
                    path[i][1] + (path[i + 1][1] - path[i][1]) * localT
                ];
            }
            acc += len;
        }
        return path[path.length - 1];
    }

    function startVehicleAnimation() {
        if (animationTimer) clearInterval(animationTimer);
        if (movingVehicles.length === 0) return;

        const updateRealTimePositions = () => {
            const nowMs = Date.now();
            movingVehicles.forEach(v => {
                if (!v.depMs || !v.etaMs || v.etaMs <= v.depMs) return;
                const progress = Math.max(0.02, Math.min(0.98, (nowMs - v.depMs) / (v.etaMs - v.depMs)));
                const pos = interpolateAlongPath(v.path, progress);
                if (pos) v.marker.setLatLng(pos);
            });
        };

        // Update gently every 5 seconds according to real-world elapsed time
        animationTimer = setInterval(updateRealTimePositions, 5000);
    }

    function createCustomIcon(point) {
        const isCustom = Boolean(point.is_simulation);
        const emoji = point.mode === 'SEA' ? '🚢' : (point.mode === 'AIR' ? '✈️' : '🚚');

        // Merah untuk data buatan/dummy, Biru untuk pemantauan asli sistem
        const colorClass = isCustom
            ? 'text-rose-200 bg-rose-950/90 border-rose-500 shadow-rose-500/40'
            : 'text-sky-200 bg-blue-950/90 border-sky-400 shadow-sky-500/40';

        const delayBadge = point.is_delayed
            ? '<span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-amber-400 text-slate-950 text-[8px] font-black rounded-full flex items-center justify-center animate-pulse">!</span>'
            : '';

        const iconHtml = `
            <div class="w-9 h-9 rounded-full ${colorClass} border-2 flex items-center justify-center shadow-lg relative">
                <span class="text-base leading-none">${emoji}</span>
                ${delayBadge}
            </div>`;

        return L.divIcon({
            html: iconHtml,
            className: 'custom-fleet-marker',
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18]
        });
    }

    function renderMap() {
        markersLayer.clearLayers();
        routesLayer.clearLayers();
        movingVehicles = [];
        if (animationTimer) {
            clearInterval(animationTimer);
            animationTimer = null;
        }

        const filtered = mapPoints.filter(p => {
            const matchMode = activeMode === 'ALL' || p.mode === activeMode;
            const matchSource = activeSource === 'ALL'
                || (activeSource === 'CUSTOM' && Boolean(p.is_simulation))
                || (activeSource === 'SYSTEM' && !Boolean(p.is_simulation));
            const matchTrade = activeTrade === 'ALL' || (p.trade_type || 'EXPORT') === activeTrade;
            return matchMode && matchSource && matchTrade;
        });

        filtered.forEach(p => {
            const isCustom = Boolean(p.is_simulation);
            const routeColor = isCustom ? '#ef4444' : '#38bdf8';
            const dashPattern = p.mode === 'SEA' ? null : (p.mode === 'AIR' ? '3, 7' : '10, 5');
            const lineWeight = p.mode === 'AIR' ? 2 : 2.5;

            // Draw Origin Marker
            L.circleMarker([p.origin_lat, p.origin_lng], {
                radius: 4,
                color: '#64748b',
                fillColor: '#94a3b8',
                fillOpacity: 0.8
            }).bindTooltip(`Origin: ${p.origin_name}`).addTo(markersLayer);

            // Draw Destination Marker
            L.circleMarker([p.dest_lat, p.dest_lng], {
                radius: 5,
                color: routeColor,
                fillColor: routeColor,
                fillOpacity: 0.9
            }).bindTooltip(`Destination: ${p.dest_name}`).addTo(markersLayer);

            // Draw Route Polyline (Maritime Sea-Lanes for SEA, Great Circle for AIR, Highway for LAND)
            const routeSegments = window.CargoTraceRouting.getRouteSegments(
                p.mode,
                [p.origin_lat, p.origin_lng],
                [p.current_lat, p.current_lng],
                [p.dest_lat, p.dest_lng]
            );

            routeSegments.forEach(segment => {
                L.polyline(segment, {
                    color: routeColor,
                    weight: lineWeight,
                    dashArray: dashPattern,
                    opacity: 0.78
                }).addTo(routesLayer);
            });

            // Draw Active Moving Vehicle Marker
            const marker = L.marker([p.current_lat, p.current_lng], {
                icon: createCustomIcon(p)
            }).addTo(markersLayer);

            // Move IN_TRANSIT vehicles strictly by real-time elapsed progress (departure -> ETA)
            if (p.status === 'IN_TRANSIT' && routeSegments.length > 0 && p.departure_iso && p.eta_iso) {
                const flatPath = routeSegments.flat();
                const depMs = new Date(p.departure_iso).getTime();
                const etaMs = new Date(p.eta_iso).getTime();
                if (etaMs > depMs) {
                    const progress = Math.max(0.02, Math.min(0.98, (Date.now() - depMs) / (etaMs - depMs)));
                    const realTimePos = interpolateAlongPath(flatPath, progress);
                    if (realTimePos) {
                        marker.setLatLng(realTimePos);
                    }
                    movingVehicles.push({
                        marker,
                        path: flatPath,
                        depMs,
                        etaMs
                    });
                }
            }

            const sourceBadge = isCustom
                ? '<span style="font-size: 9px; padding: 2px 6px; border-radius: 4px; background: rgba(239,68,68,0.2); color: #fda4af; border: 1px solid rgba(239,68,68,0.4);">🔴 BUATAN / DUMMY</span>'
                : '<span style="font-size: 9px; padding: 2px 6px; border-radius: 4px; background: rgba(56,189,248,0.2); color: #7dd3fc; border: 1px solid rgba(56,189,248,0.4);">🔵 ASLI SISTEM</span>';

            const etaCountdown = formatRemainingEta(p.eta_iso, p.status, p.is_delayed, p.delay_hours);

            // Popup with Dark Cyber Styling
            const popupContent = `
                <div style="background-color: #07101e; color: #f1f5f9; padding: 12px; border-radius: 12px; border: 1px solid ${isCustom ? 'rgba(239,68,68,0.45)' : 'rgba(56,189,248,0.45)'}; font-family: sans-serif; min-width: 230px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; margin-bottom: 6px;">
                        <span style="font-weight: 800; color: ${routeColor}; font-family: monospace;">${p.number}</span>
                        <span style="font-size: 9px; padding: 2px 6px; border-radius: 4px; background: rgba(148,163,184,0.15); color: #e2e8f0;">${p.mode} • ${p.trade_type || 'EXPORT'}</span>
                    </div>
                    <div style="margin-bottom: 6px;">${sourceBadge}</div>
                    <div style="font-size: 11px; font-weight: 600; color: #ffffff; margin-bottom: 4px;">${p.cargo}</div>
                    <div style="font-size: 10px; color: #94a3b8; margin-bottom: 2px;">Waypoint: <strong style="color: #cbd5e1;">${p.current_loc}</strong></div>
                    <div style="font-size: 10px; color: #94a3b8; margin-bottom: 2px;">ETA: <span style="color: #ffffff;">${p.eta}</span></div>
                    <div style="font-size: 11px; margin-top: 4px;">${etaCountdown}</div>
                    <div style="margin-top: 10px; text-align: right;">
                        <a href="${p.url}" style="display: inline-block; padding: 4px 10px; background: ${routeColor}; color: #020617; font-size: 10px; font-weight: 700; border-radius: 6px; text-decoration: none;">Track Details →</a>
                    </div>
                </div>
            `;

            marker.bindPopup(popupContent, {
                className: 'custom-dark-popup'
            });
        });

        startVehicleAnimation();

        // Sync manifest table rows below with active filters
        document.querySelectorAll('.shipment-row').forEach(row => {
            const rowMode = row.getAttribute('data-mode');
            const rowSource = row.getAttribute('data-source');
            const rowTrade = row.getAttribute('data-trade');

            const show = (activeMode === 'ALL' || rowMode === activeMode)
                && (activeSource === 'ALL' || rowSource === activeSource)
                && (activeTrade === 'ALL' || rowTrade === activeTrade);

            row.style.display = show ? '' : 'none';
        });
    }

    function setModeFilter(mode) {
        activeMode = mode;
        document.querySelectorAll('.map-filter-btn').forEach(btn => {
            btn.classList.remove('border-cyan-400/40', 'bg-cyan-500/20', 'text-cyan-300', 'font-semibold');
            btn.classList.add('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        });
        const activeBtn = document.getElementById(`filter-btn-${mode}`);
        if (activeBtn) {
            activeBtn.classList.add('border-cyan-400/40', 'bg-cyan-500/20', 'text-cyan-300', 'font-semibold');
            activeBtn.classList.remove('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        }
        renderMap();
    }

    function setSourceFilter(source) {
        activeSource = source;
        document.querySelectorAll('.source-filter-btn').forEach(btn => {
            btn.classList.remove('border-cyan-400/40', 'bg-cyan-500/15', 'text-cyan-200', 'font-semibold');
            btn.classList.add('border-slate-700', 'bg-slate-900/60');
        });
        const activeBtn = document.getElementById(`source-btn-${source}`);
        if (activeBtn) {
            activeBtn.classList.add('border-cyan-400/40', 'bg-cyan-500/15', 'font-semibold');
            activeBtn.classList.remove('border-slate-700', 'bg-slate-900/60');
        }
        renderMap();
    }

    function setTradeFilter(trade) {
        activeTrade = trade;
        document.querySelectorAll('.trade-filter-btn').forEach(btn => {
            btn.classList.remove('border-cyan-400/40', 'bg-cyan-500/15', 'text-cyan-200', 'font-semibold');
            btn.classList.add('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        });
        const activeBtn = document.getElementById(`trade-btn-${trade}`);
        if (activeBtn) {
            activeBtn.classList.add('border-cyan-400/40', 'bg-cyan-500/15', 'text-cyan-200', 'font-semibold');
            activeBtn.classList.remove('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        }
        renderMap();
    }

    // Initial Render
    renderMap();
</script>
@endpush
