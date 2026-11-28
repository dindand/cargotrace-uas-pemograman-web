@extends('layouts.app')

@section('title', 'Register New Shipment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-6 h-6 text-cyan-400"></i>
                Register Shipment Order
            </h1>
            <p class="text-xs text-slate-400">Initialize cargo lifecycle, SLA deadline, and delay detection parameters.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="px-3 py-1.5 rounded-xl bg-slate-800 text-slate-300 hover:text-white border border-slate-700 text-xs">
            &larr; Back to List
        </a>
    </div>

    <div class="glass-panel rounded-3xl p-6 sm:p-8">
        <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
            @csrf

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Section 1: Customer & Carrier -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Consignee / Customer *</label>
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->company_name ?? 'Individual' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Carrier Service *</label>
                    <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        @foreach($carriers as $cr)
                            <option value="{{ $cr->id }}" {{ old('carrier_id') == $cr->id ? 'selected' : '' }}>
                                [{{ $cr->transport_mode }}] {{ $cr->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Section 2: Trade Type, Source Type & Routing -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jenis Perdagangan (Ekspor / Impor) *</label>
                    <select name="trade_type" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        <option value="EXPORT" {{ old('trade_type', 'EXPORT') == 'EXPORT' ? 'selected' : '' }}>📤 EKSPOR (Kirim ke Luar Negeri)</option>
                        <option value="IMPORT" {{ old('trade_type') == 'IMPORT' ? 'selected' : '' }}>📥 IMPOR (Masuk dari Luar Negeri)</option>
                        <option value="DOMESTIC" {{ old('trade_type') == 'DOMESTIC' ? 'selected' : '' }}>🏠 DOMESTIK (Dalam Negeri)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tipe Data Peta (Asli vs Buatan) *</label>
                    <select name="is_simulation" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        <option value="1" {{ old('is_simulation', '1') == '1' ? 'selected' : '' }}>🔴 Data Buatan / Dummy (Ikon Merah di Peta)</option>
                        <option value="0" {{ old('is_simulation') == '0' ? 'selected' : '' }}>🔵 Pemantauan Asli Sistem (Ikon Biru di Peta)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Transport Mode *</label>
                    <select name="transport_mode" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        <option value="SEA" {{ old('transport_mode') == 'SEA' ? 'selected' : '' }}>🚢 Kapal Laut (Ocean)</option>
                        <option value="AIR" {{ old('transport_mode') == 'AIR' ? 'selected' : '' }}>✈️ Pesawat Udara (Air)</option>
                        <option value="LAND" {{ old('transport_mode') == 'LAND' ? 'selected' : '' }}>🚚 Truk Darat (Land)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Origin Terminal / Port *</label>
                    <select name="origin_location_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Destination Terminal / Port *</label>
                    <select name="destination_location_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country_code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Section 3: Cargo Details -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Komoditas / Barang Ekspor-Impor *</label>
                    <input type="text" name="cargo_type" required value="{{ old('cargo_type') }}" placeholder="Contoh: Kopi Arabika, Tekstil, Elektronik, dll."
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Gross Weight (KG) *</label>
                    <input type="number" step="0.01" name="total_weight_kg" required value="{{ old('total_weight_kg', '12500.00') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Volume (CBM) *</label>
                    <input type="number" step="0.01" name="total_volume_cbm" required value="{{ old('total_volume_cbm', '48.50') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                </div>
            </div>

            <!-- Section 4: Schedules & Delay Threshold -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Estimated Departure *</label>
                    <input type="datetime-local" name="estimated_departure" required value="{{ old('estimated_departure', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expected Arrival (SLA) *</label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(7)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Delay Threshold (Hours) *</label>
                    <input type="number" name="delay_threshold_hours" required value="{{ old('delay_threshold_hours', '12') }}"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">
                    <p class="text-[10px] text-slate-400 mt-1">Configurable parameter (Slide 8/23: 12h, 18h, or 24h).</p>
                </div>
            </div>

            <!-- Section 5: Notes -->
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Special Handling Notes</label>
                <textarea name="notes" rows="2" placeholder="Customs clearance remarks, temperature requirements, etc."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-sm text-white focus:outline-none focus:border-cyan-400">{{ old('notes') }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:text-white text-xs">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs shadow-lg shadow-cyan-400/20">
                    Register Shipment
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
