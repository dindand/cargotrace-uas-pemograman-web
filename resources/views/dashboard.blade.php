@extends('layouts.app')

@section('title', 'Fleet Radar & Live Map')

@section('content')
<div class="space-y-6">

    <!-- CLEAN COMPACT HEADER & QUICK ACTIONS -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg sm:text-xl font-extrabold text-emerald-950 tracking-tight">
                    @if(Auth::user()->isCustomer())
                        Portal Pelacakan Pengiriman Anda
                    @else
                        Global Fleet & Trade Command
                    @endif
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200">
                    {{ Auth::user()->role === 'admin' ? 'Administrator' : (Auth::user()->role === 'staff' ? 'Logistics Staff' : 'Customer') }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                @if(Auth::user()->isCustomer())
                    Pantau posisi kapal/pesawat/truk, estimasi tiba (ETA), dan riwayat kiriman perusahaan Anda secara real-time.
                @else
                    Pemantauan ekspor–impor real-time lintas jalur laut, udara, dan darat dengan data API cuaca & kurs aktif.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 text-xs">
            <a href="{{ route('guide') }}" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                <i data-lucide="book-open" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Panduan 3 Role</span>
            </a>
            @if(Auth::user()->isStaff())
                <a href="{{ route('shipments.create') }}" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold flex items-center gap-1.5 shadow-sm whitespace-nowrap">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    <span>Buat Shipment</span>
                </a>
                <a href="{{ route('simulator.index') }}" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-amber-50 border border-amber-200 text-amber-700 font-semibold flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Simulator</span>
                </a>
            @endif
            @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.users') }}" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Kelola User</span>
                </a>
                <a href="{{ route('admin.master') }}" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i data-lucide="database" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Carrier & Lokasi</span>
                </a>
                <a href="{{ route('admin.audit') }}" class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold flex items-center gap-1.5 shadow-xs whitespace-nowrap">
                    <i data-lucide="activity" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Audit Log</span>
                </a>
            @endif
        </div>
    </div>

    <!-- RADAR MAP & FILTER SECTION (AT THE TOP FOR MONITORING) -->
    <div class="glass-panel rounded-3xl p-4 sm:p-5 space-y-3.5">
        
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
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-emerald-500/40 bg-emerald-500/15 text-emerald-800 font-semibold inline-flex items-center gap-1.5">
                        <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                        <span>Semua Jalur ({{ $shipments->count() }})</span>
                    </button>
                    <button type="button" onclick="setModeFilter('SEA')" id="filter-btn-SEA"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white inline-flex items-center gap-1.5">
                        <i data-lucide="ship" class="w-3.5 h-3.5"></i>
                        <span>Kapal Laut ({{ $shipments->where('transport_mode', 'SEA')->count() }})</span>
                    </button>
                    <button type="button" onclick="setModeFilter('AIR')" id="filter-btn-AIR"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white inline-flex items-center gap-1.5">
                        <i data-lucide="plane" class="w-3.5 h-3.5"></i>
                        <span>Pesawat ({{ $shipments->where('transport_mode', 'AIR')->count() }})</span>
                    </button>
                    <button type="button" onclick="setModeFilter('LAND')" id="filter-btn-LAND"
                        class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white inline-flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        <span>Darat ({{ $shipments->where('transport_mode', 'LAND')->count() }})</span>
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

        <!-- The Map Canvas (isolated stacking context so Leaflet never overlaps header/sidebar/modals) -->
        <div class="relative z-0 isolate w-full rounded-2xl overflow-hidden border border-emerald-200" style="height: 520px; isolation: isolate;">
            <div id="fleetMap" style="height: 520px; width: 100%; z-index: 1;"></div>

            <!-- 4 Map Layer Type Switcher -->
            <div class="absolute top-3 right-3 z-[1000] flex flex-wrap items-center gap-1 bg-white/95 backdrop-blur-md border border-emerald-200 p-1 rounded-xl text-[10px] font-bold shadow-md">
                <button type="button" onclick="setMapTheme('light')" id="theme-light-btn" class="map-theme-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800">Peta Bersih</button>
                <button type="button" onclick="setMapTheme('standard')" id="theme-standard-btn" class="map-theme-btn px-2.5 py-1 rounded-lg bg-emerald-600 text-white">Standar OSM</button>
                <button type="button" onclick="setMapTheme('satellite')" id="theme-satellite-btn" class="map-theme-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800">Satelit</button>
                <button type="button" onclick="setMapTheme('dark')" id="theme-dark-btn" class="map-theme-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800">Mode Gelap</button>
            </div>

            <!-- Legend Overlay (Bottom-Left so it never overlaps Chatbot button) -->
            <div class="absolute bottom-4 left-4 z-[1000] bg-white/95 backdrop-blur-md border border-emerald-200 px-3.5 py-2.5 rounded-xl text-[11px] text-slate-700 space-y-1.5 shadow-lg">
                <div class="font-bold text-emerald-950 text-[10px] uppercase tracking-wider mb-1">Legenda Peta</div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-blue-600 border border-white shadow-xs"></span>
                    <span class="text-blue-700 font-semibold">Pemantauan Asli Sistem</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-600 border border-white shadow-xs"></span>
                    <span class="text-red-700 font-semibold">Data Buatan / Dummy</span>
                </div>
                <div class="pt-1 border-t border-emerald-100 space-y-1 text-[10px] text-slate-600">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-blue-700"><span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span> Kapal Laut</span>
                        <span class="text-slate-400">Garis Solid</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-violet-700"><span class="w-2.5 h-2.5 rounded-full bg-violet-600 inline-block"></span> Pesawat</span>
                        <span class="text-slate-400">Garis Titik</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block"></span> Darat</span>
                        <span class="text-slate-400">Garis Putus</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-1 border-t border-emerald-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="text-amber-700 font-semibold">Terlambat / Delay</span>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI SUMMARY STRIP (RIGHT BELOW THE MAP) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
        <!-- Total Shipments -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Total Fleet</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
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
                <div class="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-600 flex items-center justify-center">
                    <i data-lucide="navigation" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-blue-600 mono-font">{{ $inTransitCount }}</span>
                <span class="text-[10px] text-blue-600 flex items-center gap-1 font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-ping"></span> Live Moving
                </span>
            </div>
        </div>

        <!-- Delivered -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Delivered</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mono-font">{{ $deliveredCount }}</span>
                <span class="text-[10px] text-emerald-600 font-semibold">Completed</span>
            </div>
        </div>

        <!-- Delayed -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">Delayed</span>
                <div class="w-7 h-7 rounded-lg bg-rose-500/10 text-rose-600 flex items-center justify-center">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-rose-600 mono-font">{{ $delayedCount }}</span>
                <span class="text-[10px] text-rose-600 font-semibold">{{ $openExceptionsCount }} Exceptions</span>
            </div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="glass-panel rounded-2xl p-4 flex flex-col justify-between col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-xs font-semibold uppercase tracking-wider">On-Time Rate</span>
                <div class="w-7 h-7 rounded-lg bg-amber-500/10 text-amber-600 flex items-center justify-center">
                    <i data-lucide="percent" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl sm:text-3xl font-extrabold text-white mono-font">{{ $onTimeRate }}%</span>
                <span class="text-[10px] text-amber-600 font-semibold">Target > 90%</span>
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
        minZoom: 2.25,
        zoomSnap: 0.25,
        maxBounds: [[-80, -179], [80, 179]],
        maxBoundsViscosity: 1.0,
        worldCopyJump: false
    }).setView([15.0, 65.0], 2.25);

    // 4 Reliable Map Tile Providers (Verified 200 OK, zero CartoDB block)
    const tileLayers = {
        light: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            noWrap: true,
            className: 'opacity-90 saturate-50 brightness-105',
            bounds: [[-85, -180], [85, 180]],
            attribution: '&copy; OpenStreetMap contributors'
        }),
        standard: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            noWrap: true,
            bounds: [[-85, -180], [85, 180]],
            attribution: '&copy; OpenStreetMap contributors'
        }),
        satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 18,
            noWrap: true,
            bounds: [[-85, -180], [85, 180]],
            attribution: 'Tiles &copy; Esri'
        }),
        dark: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            noWrap: true,
            className: 'invert hue-rotate-180 brightness-95 contrast-90',
            bounds: [[-85, -180], [85, 180]],
            attribution: '&copy; OpenStreetMap contributors'
        })
    };

    let activeTileLayer = tileLayers.standard.addTo(map);

    setTimeout(() => map.invalidateSize(), 300);

    function setMapTheme(theme) {
        if (activeTileLayer) map.removeLayer(activeTileLayer);
        activeTileLayer = tileLayers[theme] || tileLayers.light;
        activeTileLayer.addTo(map);

        document.querySelectorAll('.map-theme-btn').forEach(btn => {
            btn.className = 'map-theme-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-emerald-800';
        });
        const activeBtn = document.getElementById(`theme-${theme}-btn`);
        if (activeBtn) {
            activeBtn.className = 'map-theme-btn px-2.5 py-1 rounded-lg bg-emerald-600 text-white';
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
                if (v.marker._isDragged) return;
                if (!v.depMs || !v.etaMs || v.etaMs <= v.depMs) return;
                const progress = Math.max(0.02, Math.min(0.98, (nowMs - v.depMs) / (v.etaMs - v.depMs)));
                const pos = interpolateAlongPath(v.path, progress);
                if (pos) v.marker.setLatLng(pos);
            });
        };

        // Update gently every 5 seconds according to real-world elapsed time
        animationTimer = setInterval(updateRealTimePositions, 5000);
    }

    function getVehicleColor(mode, isCustom) {
        if (isCustom) return { bg: '#dc2626', shadow: 'rgba(220,38,38,0.45)' }; // Merah: Buatan/Dummy
        if (mode === 'SEA') return { bg: '#0284c7', shadow: 'rgba(2,132,199,0.45)' }; // Biru Laut: Kapal
        if (mode === 'AIR') return { bg: '#ea580c', shadow: 'rgba(234,88,12,0.45)' }; // Oranye Terang: Pesawat
        return { bg: '#059669', shadow: 'rgba(5,150,105,0.45)' }; // Hijau Emerald: Darat
    }

    function createCustomIcon(point) {
        const isCustom = Boolean(point.is_simulation);
        const svgIcon = window.CargoTraceRouting.getModeSvg(point.mode, 18);
        const { bg: bgHex, shadow: shadowColor } = getVehicleColor(point.mode, isCustom);

        const delayBadge = point.is_delayed
            ? '<span style="position:absolute;top:-4px;right:-4px;width:14px;height:14px;background:#f59e0b;color:#0f172a;font-size:9px;font-weight:900;border-radius:9999px;display:flex;align-items:center;justify-content:center;border:1.5px solid #ffffff;z-index:2;">!</span>'
            : '';

        let shapeStyle = 'border-radius:9999px;'; // SEA: Lingkaran
        let innerTransform = '';
        if (point.mode === 'AIR') {
            shapeStyle = 'border-radius:8px;transform:rotate(45deg);'; // AIR: Belah ketupat (Diamond)
            innerTransform = 'transform:rotate(-45deg);';
        } else if (point.mode === 'LAND') {
            shapeStyle = 'border-radius:9px;'; // LAND: Kotak membulat
        }

        const iconHtml = `
            <div style="width:36px;height:36px;position:relative;display:flex;align-items:center;justify-content:center;">
                <div style="width:34px;height:34px;${shapeStyle}background:${bgHex};color:#ffffff;border:2.5px solid #ffffff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px ${shadowColor};">
                    <span style="display:flex;align-items:center;justify-content:center;${innerTransform}">${svgIcon}</span>
                </div>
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
            const routeColor = getVehicleColor(p.mode, isCustom).bg;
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

            // Draw Active Moving Vehicle Marker (Draggable directly on map!)
            const marker = L.marker([p.current_lat, p.current_lng], {
                icon: createCustomIcon(p),
                draggable: true
            }).addTo(markersLayer);

            let customDragLine = null;
            const updateDraggedRoute = (latLng) => {
                marker._isDragged = true;
                const pts = [[p.origin_lat, p.origin_lng], [latLng.lat, latLng.lng], [p.dest_lat, p.dest_lng]];
                if (!customDragLine) {
                    customDragLine = L.polyline(pts, {
                        color: '#f59e0b',
                        weight: 3.5,
                        dashArray: dashPattern || '6, 6',
                        opacity: 0.95
                    }).addTo(routesLayer);
                } else {
                    customDragLine.setLatLngs(pts);
                }
            };

            marker.on('drag', (e) => updateDraggedRoute(e.target.getLatLng()));
            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                updateDraggedRoute(pos);
                marker.bindPopup(
                    `<div style="font-family:sans-serif;min-width:180px;">
                        <div style="font-weight:800;color:#065f46;font-size:13px;">${p.tracking_number}</div>
                        <div style="font-size:11px;color:#475569;margin-top:2px;">${p.origin_name} &rarr; ${p.dest_name}</div>
                        <div style="font-size:11px;color:#b45309;font-weight:700;margin-top:4px;">Posisi Baru: ${pos.lat.toFixed(4)}, ${pos.lng.toFixed(4)}</div>
                    </div>`
                ).openPopup();
            });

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
