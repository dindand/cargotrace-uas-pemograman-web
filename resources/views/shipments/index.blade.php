@extends('layouts.app')

@section('title', 'Shipments Inventory')

@section('content')
<div class="space-y-6">

    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                <i data-lucide="package" class="w-6 h-6 text-cyan-400"></i>
                Shipments Lifecycle Management
            </h1>
            <p class="text-xs text-slate-400">
                Track status transitions, delay thresholds, and multimodal freight schedules.
            </p>
        </div>

        @if(Auth::user()->isStaff())
            <a href="{{ route('shipments.create') }}"
                class="px-4 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs tracking-wide flex items-center gap-2 shadow-lg shadow-cyan-400/20 transition-all">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Register Shipment</span>
            </a>
        @endif
    </div>

    <!-- Filters & Search -->
    <div class="glass-panel rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <!-- Mode Tabs -->
        <div class="flex flex-wrap items-center gap-2 text-xs w-full sm:w-auto">
            <a href="{{ route('shipments.index', array_merge(request()->query(), ['mode' => 'ALL'])) }}"
                class="px-3 py-1.5 rounded-xl border text-xs font-semibold {{ request('mode', 'ALL') === 'ALL' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                All Modes
            </a>
            <a href="{{ route('shipments.index', array_merge(request()->query(), ['mode' => 'SEA'])) }}"
                class="px-3 py-1.5 rounded-xl border text-xs font-semibold {{ request('mode') === 'SEA' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                🚢 Ocean
            </a>
            <a href="{{ route('shipments.index', array_merge(request()->query(), ['mode' => 'AIR'])) }}"
                class="px-3 py-1.5 rounded-xl border text-xs font-semibold {{ request('mode') === 'AIR' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                ✈️ Air
            </a>
            <a href="{{ route('shipments.index', array_merge(request()->query(), ['mode' => 'LAND'])) }}"
                class="px-3 py-1.5 rounded-xl border text-xs font-semibold {{ request('mode') === 'LAND' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                🚚 Land
            </a>
        </div>

        <!-- Search Input -->
        <form action="{{ route('shipments.index') }}" method="GET" class="w-full sm:w-72 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Number or Cargo..."
                class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-900/80 border border-slate-700 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
        </form>
    </div>

    <!-- Table Container -->
    <div class="glass-panel rounded-3xl p-5 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px] tracking-wider bg-slate-900/40">
                        <th class="py-3 px-4">Shipment #</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Route</th>
                        <th class="py-3 px-4">Mode / Carrier</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">ETA & Delay</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-200">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-cyan-400 font-bold hover:underline mono-font">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[11px] text-slate-400">{{ $s->cargo_type }}</div>
                                @if($s->is_simulation)
                                    <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/10 text-amber-300 border border-amber-500/30">
                                        SIMULATION
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-white">{{ $s->customer->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $s->customer->company_name ?? 'Individual' }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-white">{{ $s->origin->city }} &rarr; {{ $s->destination->city }}</div>
                                <div class="text-[10px] text-slate-400">{{ $s->origin->country_code }} to {{ $s->destination->country_code }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-white">
                                    {{ $s->transport_mode === 'SEA' ? '🚢 Sea' : ($s->transport_mode === 'AIR' ? '✈️ Air' : '🚚 Land') }}
                                </span>
                                <div class="text-[10px] text-slate-400">{{ $s->carrier->name }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ 
                                    $s->current_status === 'DELIVERED' ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/30' :
                                    ($s->current_status === 'IN_TRANSIT' ? 'bg-cyan-500/10 text-cyan-300 border-cyan-500/30' :
                                    ($s->current_status === 'PICKED_UP' ? 'bg-blue-500/10 text-blue-300 border-blue-500/30' : 'bg-slate-700/40 text-slate-300 border-slate-600'))
                                }}">
                                    {{ $s->current_status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="mono-font text-white">{{ $s->estimated_arrival->format('M d, H:i') }}</div>
                                @if($s->is_delayed)
                                    <div class="text-[10px] text-rose-400 font-bold">
                                        +{{ $s->delay_duration_hours }}h ({{ $s->delay_severity }})
                                    </div>
                                @else
                                    <div class="text-[10px] text-emerald-400">On Time</div>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-cyan-500/20 border border-slate-700 hover:border-cyan-400/40 text-cyan-300 transition-all font-semibold">
                                    <span>Details</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-400">
                                No shipments found in database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $shipments->links() }}
        </div>
    </div>

</div>
@endsection
