@extends('layouts.app')

@section('title', 'Fleet Radar & Live Map')

@section('content')
<div class="space-y-6">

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
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" onclick="filterMapMode('ALL')" id="filter-btn-ALL"
                    class="map-filter-btn px-3 py-1.5 rounded-xl border border-cyan-400/40 bg-cyan-500/20 text-cyan-300 font-semibold">
                    All Freight ({{ $shipments->count() }})
                </button>
                <button type="button" onclick="filterMapMode('SEA')" id="filter-btn-SEA"
                    class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                    🚢 Ocean ({{ $shipments->where('transport_mode', 'SEA')->count() }})
                </button>
                <button type="button" onclick="filterMapMode('AIR')" id="filter-btn-AIR"
                    class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                    ✈️ Air Cargo ({{ $shipments->where('transport_mode', 'AIR')->count() }})
                </button>
                <button type="button" onclick="filterMapMode('LAND')" id="filter-btn-LAND"
                    class="map-filter-btn px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white">
                    🚚 Land Trucking ({{ $shipments->where('transport_mode', 'LAND')->count() }})
                </button>
            </div>
        </div>

        <!-- The Map Canvas -->
        <div class="relative w-full h-[520px] rounded-2xl overflow-hidden border border-cyan-500/20">
            <div id="fleetMap" class="w-full h-full z-10"></div>

            <!-- Legend Overlay -->
            <div class="absolute bottom-4 right-4 z-20 bg-slate-900/90 backdrop-blur-md border border-cyan-500/30 px-3.5 py-2.5 rounded-xl text-[11px] text-slate-300 space-y-1.5 shadow-xl">
                <div class="font-bold text-white text-[10px] uppercase tracking-wider mb-1">Radar Legend</div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-cyan-400"></span>
                    <span>🚢 Ocean Vessel</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-400"></span>
                    <span>✈️ Air Cargo</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                    <span>🚚 Land Freight</span>
                </div>
                <div class="flex items-center gap-2 pt-1 border-t border-slate-800">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                    <span class="text-rose-400">Delayed / Exception</span>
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
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <!-- Shipment Number & Type -->
                            <td class="py-3.5 px-4 font-semibold text-white">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-cyan-400 hover:underline mono-font flex items-center gap-1.5">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[11px] text-slate-400 truncate max-w-[180px]">{{ $s->cargo_type }}</div>
                                @if($s->is_simulation)
                                    <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30 uppercase">
                                        SIMULATION DEMO
                                    </span>
                                @endif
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
                                @if($s->is_delayed)
                                    <div class="text-[10px] text-rose-400 font-bold flex items-center gap-1 mt-0.5">
                                        <i data-lucide="clock-alert" class="w-3 h-3"></i>
                                        +{{ $s->delay_duration_hours }}h Delayed ({{ $s->delay_severity }})
                                    </div>
                                @else
                                    <div class="text-[10px] text-emerald-400 font-medium">On Schedule</div>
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
<script>
    const mapPoints = @json($mapPoints);

    // Initialize Map with dark tiles
    const map = L.map('fleetMap', {
        zoomControl: true,
        attributionControl: false
    }).setView([15.0, 65.0], 3);

    // High-tech CartoDB Dark Matter Tile Layer
    L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
        maxZoom: 19,
        subdomains: 'abcd',
    }).addTo(map);

    let markersLayer = L.layerGroup().addTo(map);
    let routesLayer = L.layerGroup().addTo(map);

    function createCustomIcon(point) {
        let iconHtml = '';
        let colorClass = 'text-cyan-400 bg-cyan-950/80 border-cyan-400';

        if (point.mode === 'SEA') {
            colorClass = point.is_delayed ? 'text-rose-400 bg-rose-950/90 border-rose-400' : 'text-cyan-400 bg-cyan-950/90 border-cyan-400';
            iconHtml = `
                <div class="w-9 h-9 rounded-full ${colorClass} border-2 flex items-center justify-center shadow-lg shadow-cyan-950 relative">
                    <span class="text-base">🚢</span>
                    ${point.is_delayed ? '<span class="absolute -top-1 -right-1 w-3 h-3 bg-rose-500 rounded-full animate-ping"></span>' : ''}
                </div>`;
        } else if (point.mode === 'AIR') {
            colorClass = point.is_delayed ? 'text-rose-400 bg-rose-950/90 border-rose-400' : 'text-indigo-400 bg-indigo-950/90 border-indigo-400';
            iconHtml = `
                <div class="w-9 h-9 rounded-full ${colorClass} border-2 flex items-center justify-center shadow-lg shadow-indigo-950 relative">
                    <span class="text-base">✈️</span>
                </div>`;
        } else {
            colorClass = point.is_delayed ? 'text-rose-400 bg-rose-950/90 border-rose-400' : 'text-amber-400 bg-amber-950/90 border-amber-400';
            iconHtml = `
                <div class="w-9 h-9 rounded-full ${colorClass} border-2 flex items-center justify-center shadow-lg shadow-amber-950 relative">
                    <span class="text-base">🚚</span>
                </div>`;
        }

        return L.divIcon({
            html: iconHtml,
            className: 'custom-fleet-marker',
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -18]
        });
    }

    function renderMap(filterMode = 'ALL') {
        markersLayer.clearLayers();
        routesLayer.clearLayers();

        const filtered = filterMode === 'ALL' ? mapPoints : mapPoints.filter(p => p.mode === filterMode);

        filtered.forEach(p => {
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
                color: '#00d8f6',
                fillColor: '#00d8f6',
                fillOpacity: 0.9
            }).bindTooltip(`Destination: ${p.dest_name}`).addTo(markersLayer);

            // Draw Route Polyline (Dashed Line)
            const routePath = [
                [p.origin_lat, p.origin_lng],
                [p.current_lat, p.current_lng],
                [p.dest_lat, p.dest_lng]
            ];

            const polylineColor = p.is_delayed ? '#f43f5e' : (p.mode === 'SEA' ? '#00d8f6' : (p.mode === 'AIR' ? '#818cf8' : '#f59e0b'));

            L.polyline(routePath, {
                color: polylineColor,
                weight: 2,
                dashArray: '6, 8',
                opacity: 0.7
            }).addTo(routesLayer);

            // Draw Active Moving Vehicle Marker
            const marker = L.marker([p.current_lat, p.current_lng], {
                icon: createCustomIcon(p)
            }).addTo(markersLayer);

            // Popup with Dark Cyber Styling
            const popupContent = `
                <div style="background-color: #07101e; color: #f1f5f9; padding: 12px; border-radius: 12px; border: 1px solid rgba(0,216,246,0.3); font-family: sans-serif; min-width: 220px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <span style="font-weight: 800; color: #00d8f6; font-family: monospace;">${p.number}</span>
                        <span style="font-size: 9px; padding: 2px 6px; border-radius: 4px; background: rgba(0,216,246,0.15); color: #00d8f6;">${p.mode}</span>
                    </div>
                    <div style="font-size: 11px; font-weight: 600; color: #ffffff; margin-bottom: 4px;">${p.cargo}</div>
                    <div style="font-size: 10px; color: #94a3b8; margin-bottom: 2px;">Waypoint: <strong style="color: #cbd5e1;">${p.current_loc}</strong></div>
                    <div style="font-size: 10px; color: #94a3b8; margin-bottom: 2px;">ETA: <span style="color: #ffffff;">${p.eta}</span></div>
                    ${p.is_delayed ? `<div style="font-size: 10px; color: #fb7185; font-weight: 700; margin-top: 4px;">⚠️ +${p.delay_hours}h Delay (${p.delay_severity})</div>` : ''}
                    <div style="margin-top: 10px; text-align: right;">
                        <a href="${p.url}" style="display: inline-block; padding: 4px 10px; background: #00d8f6; color: #020617; font-size: 10px; font-weight: 700; border-radius: 6px; text-decoration: none;">Track Details →</a>
                    </div>
                </div>
            `;

            marker.bindPopup(popupContent, {
                className: 'custom-dark-popup'
            });
        });
    }

    function filterMapMode(mode) {
        document.querySelectorAll('.map-filter-btn').forEach(btn => {
            btn.classList.remove('border-cyan-400/40', 'bg-cyan-500/20', 'text-cyan-300');
            btn.classList.add('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        });

        const activeBtn = document.getElementById(`filter-btn-${mode}`);
        if (activeBtn) {
            activeBtn.classList.add('border-cyan-400/40', 'bg-cyan-500/20', 'text-cyan-300');
            activeBtn.classList.remove('border-slate-700', 'bg-slate-900/60', 'text-slate-300');
        }

        renderMap(mode);
    }

    // Initial Render
    renderMap('ALL');
</script>
@endpush
