@extends('layouts.app')

@section('title', 'World Port Index Explorer')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                <i data-lucide="anchor" class="w-6 h-6 text-cyan-400"></i>
                World Ports & Maritime Hub Explorer
            </h1>
            <p class="text-xs text-slate-400">
                Official World Port Index geospatial database with real-time congestion and marine weather parameters.
            </p>
        </div>

        <!-- Search Form -->
        <form action="{{ route('ports.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative w-full sm:w-64">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Port, Country, LOCODE..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
            </div>
            @if(request('search'))
                <a href="{{ route('ports.index') }}" class="p-2 rounded-xl bg-slate-800 text-slate-400 hover:text-white" title="Clear">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- GEOSPATIAL MAP OF GLOBAL PORTS -->
    <div class="glass-panel rounded-3xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i data-lucide="map-pinned" class="w-4 h-4 text-cyan-400"></i>
                Global Maritime Terminal Network
            </h3>
            <span class="text-[11px] text-slate-400 mono-font">{{ $ports->count() }} Verified Terminals</span>
        </div>

        <div class="relative z-0 isolate w-full rounded-2xl overflow-hidden border border-emerald-200" id="portsMap" style="height: 360px; width: 100%; isolation: isolate;"></div>
    </div>

    <!-- PORTS DATA TABLE -->
    <div class="glass-panel rounded-3xl p-5 sm:p-6">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px] tracking-wider bg-slate-900/40">
                        <th class="py-3 px-4">Port Name & LOCODE</th>
                        <th class="py-3 px-4">Country & City</th>
                        <th class="py-3 px-4">Harbor Specs</th>
                        <th class="py-3 px-4">Congestion Level</th>
                        <th class="py-3 px-4">Marine Conditions</th>
                        <th class="py-3 px-4 text-right">Coordinates</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-200">
                    @forelse($ports as $p)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-white">{{ $p->name }}</div>
                                <span class="mono-font text-cyan-400 text-[11px]">{{ $p->code }}</span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-white">{{ $p->city }}</div>
                                <div class="text-[11px] text-slate-400">{{ $p->country_name }} ({{ $p->country_code }})</div>
                            </td>

                            <td class="py-3.5 px-4 text-slate-300">
                                <div>Depth: <strong class="text-white">{{ $p->water_depth }}m</strong></div>
                                <div class="text-[10px] text-slate-400">Size: {{ $p->harbor_size }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ 
                                    $p->port_congestion_level === 'LOW' ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' :
                                    ($p->port_congestion_level === 'MODERATE' ? 'bg-amber-500/10 text-amber-300 border-amber-500/30' : 'bg-rose-500/10 text-rose-300 border-rose-500/30')
                                }}">
                                    {{ $p->port_congestion_level }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-white">{{ $p->weather_temp }}°C • {{ $p->weather_condition }}</div>
                                <div class="text-[10px] text-slate-400">Wave Height: {{ $p->wave_height }}m</div>
                            </td>

                            <td class="py-3.5 px-4 text-right mono-font text-[11px] text-slate-400">
                                {{ number_format($p->latitude, 3) }}°, {{ number_format($p->longitude, 3) }}°
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">
                                No ports found matching the query.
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
    const portMarkers = @json($portMarkers);

    const pMap = L.map('portsMap', {
        attributionControl: true,
        minZoom: 2,
        maxBounds: [[-85, -180], [85, 180]],
        maxBoundsViscosity: 1.0,
        worldCopyJump: false
    }).setView([20.0, 30.0], 2);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        noWrap: true,
        bounds: [[-85, -180], [85, 180]],
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(pMap);

    setTimeout(() => pMap.invalidateSize(), 300);

    portMarkers.forEach(p => {
        const marker = L.circleMarker([p.lat, p.lng], {
            radius: 7,
            color: '#00d8f6',
            fillColor: p.congestion === 'HIGH' ? '#f43f5e' : (p.congestion === 'MODERATE' ? '#f59e0b' : '#10b981'),
            fillOpacity: 0.9,
            weight: 2
        }).addTo(pMap);

        marker.bindPopup(`
            <div style="background: #07101e; color: #fff; padding: 10px; border-radius: 8px; border: 1px solid #00d8f6; font-family: sans-serif; min-width: 180px;">
                <div style="font-weight: bold; color: #00d8f6;">${p.name}</div>
                <div style="font-size: 11px; color: #94a3b8;">${p.city}, ${p.country} (${p.code})</div>
                <div style="font-size: 10px; color: #cbd5e1; margin-top: 4px;">Harbor: ${p.size} (${p.depth}m depth)</div>
                <div style="font-size: 10px; color: #f59e0b; margin-top: 2px;">Congestion: <strong>${p.congestion}</strong></div>
                <div style="font-size: 10px; color: #94a3b8; margin-top: 2px;">Temp: ${p.temp}°C • Waves: ${p.wave}m</div>
            </div>
        `);
    });
</script>
@endpush
