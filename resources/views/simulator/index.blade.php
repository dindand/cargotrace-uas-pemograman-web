@extends('layouts.app')

@section('title', 'Demonstration & Simulation Console')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-[10px] font-extrabold uppercase tracking-wider">
                    Interactive Exam & QA Suite
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2 mt-1">
                <i data-lucide="sparkles" class="w-6 h-6 text-amber-400"></i>
                Scenario Demonstration & Stress-Testing Console
            </h1>
            <p class="text-xs text-slate-400">
                Execute live business rule disruptions, advance GPS tracking coordinates, and demonstrate delay thresholds to professors.
            </p>
        </div>
    </div>

    <!-- 3 SIMULATION ACTION CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Action Card 1: Trigger Weather / Port Delay -->
        <div class="glass-panel rounded-3xl p-6 space-y-4 border-amber-500/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-500/10 border border-amber-400/30 flex items-center justify-center text-amber-400">
                    <i data-lucide="cloud-lightning" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Inject Delay & Exception</h3>
                    <p class="text-[11px] text-slate-400">Simulate adverse event & re-calculate ETA</p>
                </div>
            </div>

            <form action="{{ route('simulator.delay') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Target Shipment *</label>
                    <select name="shipment_id" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                        @foreach($shipments as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->shipment_number }} [{{ $s->transport_mode }}] ({{ $s->is_simulation ? 'DEMO' : 'LIVE' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-300 mb-1">Exception *</label>
                        <select name="exception_type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                            <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                            <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                            <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                            <option value="MISROUTED">MISROUTED</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Delay Impact</label>
                        <select name="delay_hours" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                            <option value="6">+6 Hours (LOW)</option>
                            <option value="18" selected>+18 Hours (MED)</option>
                            <option value="32">+32 Hours (HIGH)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-slate-300 mb-1">Scenario Reason *</label>
                    <input type="text" name="reason" value="Typhoon squall forced slow-steaming protocol at sea." required
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold text-xs shadow-md transition-all">
                    Trigger Delay Scenario &rarr;
                </button>
            </form>
        </div>

        <!-- Action Card 2: Advance Waypoint Along Route -->
        <div class="glass-panel rounded-3xl p-6 space-y-4 border-cyan-500/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-cyan-500/10 border border-cyan-400/30 flex items-center justify-center text-cyan-400">
                    <i data-lucide="navigation" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Advance Vessel Waypoint</h3>
                    <p class="text-[11px] text-slate-400">Simulate real-time GPS coordinate movement</p>
                </div>
            </div>

            <form action="{{ route('simulator.waypoint') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Target Vessel / Cargo *</label>
                    <select name="shipment_id" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                        @foreach($shipments->where('current_status', 'IN_TRANSIT') as $s)
                            <option value="{{ $s->id }}">{{ $s->shipment_number }} — {{ $s->current_location_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-slate-300 mb-1">Next Waypoint Name *</label>
                    <input type="text" name="waypoint_name" value="Suez Canal South Approach" required
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-300 mb-1">Latitude *</label>
                        <input type="number" step="0.0001" name="latitude" value="27.8500" required
                            class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                    </div>
                    <div>
                        <label class="block text-slate-300 mb-1">Longitude *</label>
                        <input type="number" step="0.0001" name="longitude" value="34.2800" required
                            class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-slate-300 mb-1">Checkpoint Log *</label>
                    <input type="text" name="notes" value="Entering Red Sea convoys. Weather clear, vessel speed 19 knots." required
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs shadow-md transition-all">
                    Update Coordinates & Radar &rarr;
                </button>
            </form>
        </div>

        <!-- Action Card 3: Modify Delay Threshold (Slide 20/23 Exam Question) -->
        <div class="glass-panel rounded-3xl p-6 space-y-4 border-indigo-500/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-indigo-500/10 border border-indigo-400/30 flex items-center justify-center text-indigo-400">
                    <i data-lucide="sliders" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">Adjust Delay Threshold</h3>
                    <p class="text-[11px] text-slate-400">Oral interview task: Change threshold rule</p>
                </div>
            </div>

            <p class="text-xs text-slate-300 leading-relaxed">
                As stated in Slide 19: <em>"Ubah delay threshold sesuai skenario kelompok (12h, 18h, atau 24h)"</em>. This updates the business rule parameter and recomputes severity:
            </p>

            <form action="{{ route('simulator.threshold') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Target Shipment *</label>
                    <select name="shipment_id" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                        @foreach($shipments as $s)
                            <option value="{{ $s->id }}">{{ $s->shipment_number }} (Current SLA: {{ $s->delay_threshold_hours }}h)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-slate-300 mb-1">New SLA Threshold *</label>
                    <select name="threshold_hours" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white font-mono">
                        <option value="6">6 Hours (Express High Sensitivity)</option>
                        <option value="12">12 Hours (Group A Scenario Standard)</option>
                        <option value="18">18 Hours (Group B Scenario Standard)</option>
                        <option value="24">24 Hours (Group C Scenario Standard)</option>
                        <option value="36">36 Hours (Bulk Heavy Cargo)</option>
                    </select>
                </div>

                <div class="p-3 rounded-xl bg-indigo-950/40 border border-indigo-500/20 text-[11px] text-indigo-300">
                    Upon updating, the backend recalculates `delay_severity` (`LOW`, `MEDIUM`, `HIGH`) and dispatches notification if threshold is breached.
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-400 hover:bg-indigo-300 text-slate-950 font-bold text-xs shadow-md transition-all">
                    Re-evaluate Delay Engine &rarr;
                </button>
            </form>
        </div>

    </div>

    <!-- COMPARISON TABLE: DUMMY/SIMULATED DATA VS OFFICIAL DISPATCH -->
    <div class="glass-panel rounded-3xl p-6 space-y-4">
        <div>
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="split" class="w-5 h-5 text-cyan-400"></i>
                Data Separation: Verified Fleet vs Simulated Demo Cases
            </h3>
            <p class="text-xs text-slate-400">
                Meets Slide 4 criteria: <em>"Data demonstrasi boleh sintetis, tetapi harus konsisten, terdokumentasi, dan realistis."</em>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- Simulated Section -->
            <div class="p-4 rounded-2xl bg-amber-500/5 border border-amber-500/30 space-y-2">
                <div class="flex items-center justify-between pb-2 border-b border-amber-500/20">
                    <span class="font-bold text-amber-300 flex items-center gap-1.5">
                        <i data-lucide="flask-conical" class="w-4 h-4"></i>
                        Simulated Test Cases ({{ $simulatedShipments->count() }})
                    </span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/20 text-amber-300">SANDBOX</span>
                </div>
                <div class="space-y-2">
                    @foreach($simulatedShipments as $sim)
                        <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between items-center">
                            <div>
                                <span class="mono-font font-bold text-white">{{ $sim->shipment_number }}</span>
                                <div class="text-[11px] text-slate-400">{{ $sim->origin->city }} &rarr; {{ $sim->destination->city }} ({{ $sim->transport_mode }})</div>
                            </div>
                            <a href="{{ route('shipments.show', $sim->id) }}" class="text-amber-400 hover:underline font-semibold">Test &rarr;</a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Live Operational Section -->
            <div class="p-4 rounded-2xl bg-cyan-500/5 border border-cyan-500/30 space-y-2">
                <div class="flex items-center justify-between pb-2 border-b border-cyan-500/20">
                    <span class="font-bold text-cyan-300 flex items-center gap-1.5">
                        <i data-lucide="check-check" class="w-4 h-4"></i>
                        Active Commercial Fleet ({{ $liveShipments->count() }})
                    </span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/20 text-cyan-300">PRODUCTION</span>
                </div>
                <div class="space-y-2">
                    @foreach($liveShipments as $liv)
                        <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between items-center">
                            <div>
                                <span class="mono-font font-bold text-white">{{ $liv->shipment_number }}</span>
                                <div class="text-[11px] text-slate-400">{{ $liv->origin->city }} &rarr; {{ $liv->destination->city }} ({{ $liv->transport_mode }})</div>
                            </div>
                            <a href="{{ route('shipments.show', $liv->id) }}" class="text-cyan-400 hover:underline font-semibold">Inspect &rarr;</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
