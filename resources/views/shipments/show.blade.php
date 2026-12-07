@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->shipment_number)

@section('content')
<div class="space-y-6">

    <!-- Top Breadcrumb & Status Header -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('shipments.index') }}" class="hover:text-cyan-400">Shipments</a>
                <span>/</span>
                <span class="text-slate-200 mono-font">{{ $shipment->shipment_number }}</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-white mono-font">{{ $shipment->shipment_number }}</h1>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider border {{ 
                    $shipment->current_status === 'DELIVERED' ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' :
                    ($shipment->current_status === 'IN_TRANSIT' ? 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30 animate-pulse' :
                    ($shipment->current_status === 'PICKED_UP' ? 'bg-blue-500/10 text-blue-300 border-blue-500/30' : 'bg-slate-700/40 text-slate-300 border-slate-600'))
                }}">
                    {{ $shipment->current_status }}
                </span>
                @if($shipment->is_simulation)
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30">
                        SIMULATION DEMO
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1">{{ $shipment->cargo_type }} • {{ $shipment->carrier->name }}</p>
        </div>

        <!-- Quick Status Metrics -->
        <div class="flex flex-wrap items-center gap-3 text-xs">
            <!-- Delay Status Badge -->
            @if($shipment->is_delayed)
                <div class="p-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 flex items-center gap-2">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-400"></i>
                    <div>
                        <div class="font-bold">+{{ $shipment->delay_duration_hours }}h Delayed ({{ $shipment->delay_severity }})</div>
                        <div class="text-[10px] text-rose-400/80">Threshold: {{ $shipment->delay_threshold_hours }}h</div>
                    </div>
                </div>
            @else
                <div class="p-2.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                    <div>
                        <div class="font-bold">On Schedule</div>
                        <div class="text-[10px] text-emerald-400/80">Within SLA threshold</div>
                    </div>
                </div>
            @endif

            <!-- Live Weather at Waypoint -->
            <div class="p-2.5 rounded-xl bg-slate-900/80 border border-cyan-500/20 text-slate-300 flex items-center gap-2">
                <i data-lucide="cloud-sun" class="w-4 h-4 text-cyan-400"></i>
                <div>
                    <div class="font-bold text-white mono-font">{{ round($currentWeather['temperature'] ?? 26) }}°C • {{ $currentWeather['condition'] ?? 'Clear' }}</div>
                    <div class="text-[10px] text-slate-400">Weather at Waypoint</div>
                </div>
            </div>
        </div>
    </div>

    <!-- LIFECYCLE PROGRESS PIPELINE (SLIDE 6) -->
    <div class="glass-panel rounded-3xl p-6">
        <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center justify-between">
            <span>Shipment Lifecycle Pipeline</span>
            <span class="text-[11px] text-cyan-400 lowercase font-mono">state machine: strict backend validation</span>
        </div>

        @php
            $statuses = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
            $currentIndex = array_search($shipment->current_status, $statuses);
            if ($currentIndex === false) $currentIndex = -1;
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($statuses as $index => $st)
                @php
                    $isPassed = $currentIndex >= $index;
                    $isCurrent = $shipment->current_status === $st;
                @endphp
                <div class="relative p-3.5 rounded-2xl border text-center transition-all {{ 
                    $isCurrent ? 'bg-cyan-500/20 border-cyan-400 text-white shadow-lg shadow-cyan-950/60 ring-1 ring-cyan-400/50' :
                    ($isPassed ? 'bg-slate-900/90 border-slate-700 text-cyan-300' : 'bg-slate-900/40 border-slate-800 text-slate-500')
                }}">
                    <div class="text-[10px] font-bold uppercase tracking-wider mb-1 flex items-center justify-center gap-1.5">
                        @if($isPassed)
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-cyan-400"></i>
                        @else
                            <i data-lucide="circle" class="w-3.5 h-3.5 text-slate-600"></i>
                        @endif
                        <span>Step {{ $index + 1 }}</span>
                    </div>
                    <div class="font-bold text-xs tracking-wide {{ $isCurrent ? 'text-white' : ($isPassed ? 'text-cyan-300' : 'text-slate-500') }}">
                        {{ $st }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Staff Status Transition Controls -->
        @if(Auth::user()->isStaff() && $shipment->current_status !== 'DELIVERED')
            <div class="mt-5 pt-4 border-t border-slate-800 flex flex-wrap items-center justify-between gap-3 text-xs">
                <span class="text-slate-400">Transition Status Workflow:</span>
                <form action="{{ route('shipments.transition', $shipment->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <select name="new_status" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:outline-none focus:border-cyan-400">
                        @if($shipment->current_status === 'CREATED')
                            <option value="BOOKED">Advance to: BOOKED</option>
                            <option value="CANCELLED">Cancel Order</option>
                        @elseif($shipment->current_status === 'BOOKED')
                            <option value="PICKED_UP">Advance to: PICKED_UP</option>
                            <option value="CANCELLED">Cancel Order</option>
                        @elseif($shipment->current_status === 'PICKED_UP')
                            <option value="IN_TRANSIT">Advance to: IN_TRANSIT</option>
                            <option value="CANCELLED">Cancel Order</option>
                        @elseif($shipment->current_status === 'IN_TRANSIT')
                            <option value="DELIVERED">Complete Delivery: DELIVERED</option>
                        @endif
                    </select>
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs">
                        Confirm Transition
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- MAIN TWO-COLUMN VIEW (MAP & CARGO INFO) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Map & Route (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Interactive Route Map -->
            <div class="glass-panel rounded-3xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-cyan-400"></i>
                        Live Geocoded Route Visualizer
                    </h3>
                    <span class="text-[11px] text-slate-400">
                        {{ $shipment->origin->city }} &rarr; {{ $shipment->destination->city }}
                    </span>
                </div>

                <div class="relative z-0 isolate w-full rounded-2xl overflow-hidden border border-emerald-200" id="singleShipmentMap" style="height: 340px; width: 100%; isolation: isolate;"></div>
            </div>

            <!-- Historical Tracking Timeline (Slide 7) -->
            <div class="glass-panel rounded-3xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-white flex items-center gap-2">
                            <i data-lucide="milestone" class="w-4 h-4 text-cyan-400"></i>
                            Chronological Tracking Events
                        </h3>
                        <p class="text-[11px] text-slate-400">Append-only audit trail of historical journey checkpoints.</p>
                    </div>

                    @if(Auth::user()->isStaff() && $shipment->current_status !== 'DELIVERED')
                        <button type="button" onclick="document.getElementById('event-modal').classList.remove('hidden')"
                            class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-cyan-300 border border-cyan-500/30 text-xs font-semibold flex items-center gap-1.5">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Add Event</span>
                        </button>
                    @endif
                </div>

                <!-- Timeline list -->
                <div class="relative border-l border-slate-800 ml-3 space-y-6 text-xs">
                    @forelse($shipment->trackingEvents as $ev)
                        <div class="relative pl-6">
                            <!-- Bullet -->
                            <div class="absolute -left-1.5 top-0.5 w-3 h-3 rounded-full {{ $ev->is_exception ? 'bg-rose-500 ring-4 ring-rose-500/20' : 'bg-cyan-400 ring-4 ring-cyan-400/20' }}"></div>

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                                <span class="font-bold text-white {{ $ev->is_exception ? 'text-rose-400' : 'text-cyan-300' }}">
                                    {{ $ev->event_type }}
                                </span>
                                <span class="text-[10px] text-slate-400 mono-font">
                                    {{ $ev->occurred_at->format('M d, Y H:i') }}
                                </span>
                            </div>

                            <div class="font-medium text-slate-200">{{ $ev->location_name }}</div>
                            <p class="text-slate-400 text-[11px] mt-0.5">{{ $ev->description }}</p>
                        </div>
                    @empty
                        <div class="pl-6 text-slate-500">No events recorded yet.</div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right: Exceptions, Items & Specs (1 Col) -->
        <div class="space-y-6">

            <!-- Exceptions Management Box (Slide 8) -->
            <div class="glass-panel rounded-3xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-400"></i>
                        Exception Management
                    </h3>

                    @if(Auth::user()->isStaff() && $shipment->current_status !== 'DELIVERED')
                        <button type="button" onclick="document.getElementById('exception-modal').classList.remove('hidden')"
                            class="px-2.5 py-1 rounded-lg bg-rose-500/10 text-rose-300 border border-rose-500/30 text-[11px] font-semibold hover:bg-rose-500/20">
                            + Report Issue
                        </button>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $ex)
                        <div class="p-3.5 rounded-2xl bg-slate-900/80 border {{ $ex->status === 'RESOLVED' ? 'border-emerald-500/30 bg-emerald-500/5' : 'border-rose-500/30 bg-rose-500/5' }} text-xs">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-bold text-white uppercase">{{ $ex->exception_type }}</span>
                                <span class="px-2 py-0.2 rounded text-[9px] font-bold uppercase {{ $ex->status === 'RESOLVED' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                    {{ $ex->status }}
                                </span>
                            </div>
                            <p class="text-slate-300 text-[11px] leading-relaxed mb-2">{{ $ex->description }}</p>

                            @if($ex->status === 'OPEN' && Auth::user()->isStaff())
                                <form action="{{ route('shipments.exceptions.resolve', $ex->id) }}" method="POST" class="pt-2 border-t border-slate-800 flex items-center gap-1.5">
                                    @csrf
                                    <input type="text" name="resolution_notes" required placeholder="Resolution notes..."
                                        class="flex-1 px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-[11px] text-white">
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-400 text-slate-950 font-bold text-[10px]">
                                        Resolve
                                    </button>
                                </form>
                            @elseif($ex->status === 'RESOLVED')
                                <div class="text-[10px] text-emerald-400 pt-1 border-t border-slate-800">
                                    Resolved: {{ $ex->resolution_notes }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 rounded-2xl bg-slate-900/40 border border-slate-800/80 text-center text-slate-400 text-xs">
                            <i data-lucide="shield-check" class="w-6 h-6 text-emerald-400 mx-auto mb-1"></i>
                            No operational exceptions detected.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Cargo Items & Declared Valuation -->
            <div class="glass-panel rounded-3xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <i data-lucide="boxes" class="w-4 h-4 text-cyan-400"></i>
                        Cargo Items & Tariff
                    </h3>
                    <span class="text-[10px] text-slate-400">FX: Rp {{ number_format($usdToIdrRate, 0, ',', '.') }}</span>
                </div>

                <div class="space-y-2.5 text-xs">
                    @forelse($shipment->items as $it)
                        <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between items-start">
                            <div>
                                <div class="font-bold text-white">{{ $it->item_name }}</div>
                                <div class="text-[10px] text-slate-400">Qty: {{ $it->quantity }} • {{ number_format($it->weight_kg) }} KG • HS: {{ $it->hs_code ?? 'N/A' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-cyan-400 mono-font">${{ number_format($it->declared_value_usd, 2) }}</div>
                                <div class="text-[10px] text-slate-400 mono-font">Rp {{ number_format($it->declared_value_usd * $usdToIdrRate, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-slate-400 text-center py-3 text-xs">No specific sub-items registered.</div>
                    @endforelse
                </div>

                <!-- Total Summary -->
                <div class="mt-4 pt-3 border-t border-slate-800 text-xs flex justify-between items-center text-slate-300">
                    <span>Total Weight / Volume:</span>
                    <span class="font-bold text-white mono-font">{{ number_format($shipment->total_weight_kg) }} KG / {{ $shipment->total_volume_cbm }} CBM</span>
                </div>
            </div>

            <!-- Key Schedules & Timing Specs -->
            <div class="glass-panel rounded-3xl p-5 text-xs space-y-2.5 text-slate-300">
                <h3 class="font-bold text-white text-sm mb-2">Schedule Metrics</h3>
                <div class="flex justify-between py-1 border-b border-slate-800">
                    <span class="text-slate-400">Departure:</span>
                    <span class="text-white mono-font">{{ $shipment->estimated_departure->format('M d, Y H:i') }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800">
                    <span class="text-slate-400">Agreed SLA Deadline:</span>
                    <span class="text-white mono-font">{{ $shipment->expected_arrival->format('M d, Y H:i') }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800">
                    <span class="text-slate-400">Current Calculated ETA:</span>
                    <span class="text-cyan-400 mono-font font-bold">{{ $shipment->estimated_arrival->format('M d, Y H:i') }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-slate-400">Delay Threshold:</span>
                    <span class="text-white mono-font">{{ $shipment->delay_threshold_hours }} Hours</span>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- MODAL: ADD TRACKING EVENT -->
<div id="event-modal" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 hidden">
    <div class="glass-panel max-w-lg w-full rounded-3xl p-6 text-xs text-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-white">Log Tracking Waypoint</h3>
            <button type="button" onclick="document.getElementById('event-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form action="{{ route('shipments.events.store', $shipment->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-400 mb-1">Event Type *</label>
                <select name="event_type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                    <option value="IN_TRANSIT_CHECKPOINT">IN_TRANSIT_CHECKPOINT</option>
                    <option value="CUSTOMS_INSPECTION">CUSTOMS_INSPECTION</option>
                    <option value="WEATHER_SLOW_STEAM">WEATHER_SLOW_STEAM</option>
                    <option value="PORT_BERTH_ARRIVAL">PORT_BERTH_ARRIVAL</option>
                </select>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Location Name *</label>
                <input type="text" name="location_name" required placeholder="e.g. Malacca Strait Sector 4"
                    class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 mb-1">Latitude</label>
                    <input type="number" step="0.0001" name="latitude" placeholder="e.g. 2.1896"
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Longitude</label>
                    <input type="number" step="0.0001" name="longitude" placeholder="e.g. 102.2501"
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Description *</label>
                <textarea name="description" rows="2" required placeholder="Observations, waypoint clearance notes..."
                    class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('event-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-cyan-400 text-slate-950 font-bold">Save Waypoint</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: REPORT EXCEPTION -->
<div id="exception-modal" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-sm flex items-center justify-center p-4 hidden">
    <div class="glass-panel max-w-lg w-full rounded-3xl p-6 text-xs text-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400"></i>
                Report Operational Exception
            </h3>
            <button type="button" onclick="document.getElementById('exception-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <form action="{{ route('shipments.exceptions.store', $shipment->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-slate-400 mb-1">Exception Category *</label>
                <select name="exception_type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                    <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                    <option value="DAMAGED">DAMAGED</option>
                    <option value="MISROUTED">MISROUTED</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-400 mb-1">Severity *</label>
                    <select name="severity" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                        <option value="LOW">LOW</option>
                        <option value="MEDIUM" selected>MEDIUM</option>
                        <option value="HIGH">HIGH</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-400 mb-1">Estimated Impact (+Hours)</label>
                    <input type="number" step="0.5" name="additional_delay_hours" placeholder="e.g. 14"
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Incident Report / Description *</label>
                <textarea name="description" rows="2" required placeholder="Detailed reason for delay, berth queue, customs hold..."
                    class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('exception-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-rose-500 hover:bg-rose-400 text-white font-bold">Publish Incident Alert</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/cargotrace-routing.js') }}"></script>
<script>
    const originLat = {{ (float) $shipment->origin->latitude }};
    const originLng = {{ (float) $shipment->origin->longitude }};
    const destLat = {{ (float) $shipment->destination->latitude }};
    const destLng = {{ (float) $shipment->destination->longitude }};
    const currLat = {{ (float) ($shipment->current_latitude ?? $shipment->origin->latitude) }};
    const currLng = {{ (float) ($shipment->current_longitude ?? $shipment->origin->longitude) }};

    const sMap = L.map('singleShipmentMap', {
        attributionControl: true,
        minZoom: 2,
        maxBounds: [[-85, -180], [85, 180]],
        maxBoundsViscosity: 1.0,
        worldCopyJump: false
    }).setView([currLat, currLng], 4);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        noWrap: true,
        bounds: [[-85, -180], [85, 180]],
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(sMap);

    setTimeout(() => sMap.invalidateSize(), 300);

    // Origin Marker
    L.circleMarker([originLat, originLng], {
        radius: 6,
        color: '#64748b',
        fillColor: '#94a3b8',
        fillOpacity: 0.9
    }).bindTooltip(`Origin: {{ $shipment->origin->name }}`).addTo(sMap);

    // Destination Marker
    L.circleMarker([destLat, destLng], {
        radius: 7,
        color: '#00d8f6',
        fillColor: '#00d8f6',
        fillOpacity: 1
    }).bindTooltip(`Destination: {{ $shipment->destination->name }}`).addTo(sMap);

    // Route Polylines (Sea-Lanes for SEA, Great Circle for AIR, Direct for LAND)
    const routeSegments = window.CargoTraceRouting.getRouteSegments(
        '{{ $shipment->transport_mode }}',
        [originLat, originLng],
        [currLat, currLng],
        [destLat, destLng]
    );

    routeSegments.forEach(segment => {
        L.polyline(segment, {
            color: '{{ $shipment->is_simulation ? "#ef4444" : ($shipment->is_delayed ? "#f59e0b" : "#38bdf8") }}',
            weight: 3,
            dashArray: '{{ $shipment->transport_mode === "SEA" ? "" : ($shipment->transport_mode === "AIR" ? "3, 7" : "10, 5") }}' || null,
            opacity: 0.85
        }).addTo(sMap);
    });

    // Current Vehicle Marker (Professional Vector SVG Icon)
    const vehicleIcon = L.divIcon({
        html: `
            <div style="width:40px;height:40px;border-radius:9999px;background:{{ $shipment->is_simulation ? '#dc2626' : '#2563eb' }};color:#ffffff;border:2.5px solid #ffffff;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,0.35);position:relative;">
                ${window.CargoTraceRouting.getModeSvg('{{ $shipment->transport_mode }}', 19)}
                {{ $shipment->is_delayed ? '<span style="position:absolute;top:-3px;right:-3px;width:14px;height:14px;background:#f59e0b;color:#0f172a;font-size:9px;font-weight:900;border-radius:9999px;display:flex;align-items:center;justify-content:center;border:1.5px solid #ffffff;">!</span>' : '' }}
            </div>
        `,
        className: 'custom-single-marker',
        iconSize: [40, 40],
        iconAnchor: [20, 20]
    });

    L.marker([currLat, currLng], { icon: vehicleIcon })
        .bindPopup(`
            <div style="background: #07101e; color: #fff; padding: 10px; border-radius: 8px; border: 1px solid #00d8f6; font-family: sans-serif;">
                <div style="font-weight: bold; color: #00d8f6;">Current Waypoint</div>
                <div>{{ $shipment->current_location_name ?? $shipment->origin->name }}</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 4px;">Temp: {{ round($currentWeather['temperature'] ?? 26) }}°C • {{ $currentWeather['condition'] ?? 'Clear' }}</div>
            </div>
        `)
        .addTo(sMap);

    sMap.fitBounds([
        [originLat, originLng],
        [destLat, destLng]
    ], { padding: [40, 40] });
</script>
@endpush
