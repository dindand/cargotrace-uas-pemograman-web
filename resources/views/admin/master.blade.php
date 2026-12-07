@extends('layouts.app')

@section('title', 'Carrier & Lokasi (Khusus Admin)')

@section('content')
<div class="space-y-6">
    <div class="glass-panel rounded-2xl p-5 border border-rose-500/30">
        <span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 text-[10px] font-bold uppercase">Khusus Admin</span>
        <h1 class="text-xl font-bold text-white mt-1.5">Kelola Master Carrier & Lokasi Pelabuhan/Bandara</h1>
        <p class="text-xs text-slate-400">Hanya Administrator yang dapat menambah armada pengangkut (Carrier) dan titik pelabuhan/bandara/gudang.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Carriers -->
        <div class="glass-panel rounded-2xl p-5 space-y-4">
            <h2 class="text-sm font-bold text-white">Daftar Carrier ({{ $carriers->count() }})</h2>
            <form action="{{ route('admin.carriers.store') }}" method="POST" class="grid grid-cols-2 gap-2.5 text-xs bg-slate-900/50 p-3.5 rounded-xl border border-slate-800">
                @csrf
                <input type="text" name="name" placeholder="Nama Carrier (mis: Garuda Cargo)" required class="col-span-2 px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <input type="text" name="code" placeholder="Kode (mis: GAC)" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <select name="transport_mode" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                    <option value="SEA">🚢 SEA (Kapal)</option>
                    <option value="AIR">✈️ AIR (Pesawat)</option>
                    <option value="LAND">🚚 LAND (Darat)</option>
                </select>
                <button type="submit" class="col-span-2 py-2 rounded-lg bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold">+ Tambah Carrier</button>
            </form>

            <div class="space-y-2 max-h-72 overflow-y-auto custom-scrollbar text-xs">
                @foreach($carriers as $c)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-900/60 border border-slate-800">
                        <div>
                            <div class="font-semibold text-white">{{ $c->name }}</div>
                            <div class="text-[10px] text-slate-400">Kode: {{ $c->code }} • {{ $c->shipments_count }} pengiriman</div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/15 text-cyan-300">{{ $c->transport_mode }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Locations -->
        <div class="glass-panel rounded-2xl p-5 space-y-4">
            <h2 class="text-sm font-bold text-white">Daftar Lokasi Hub ({{ $locations->count() }})</h2>
            <form action="{{ route('admin.locations.store') }}" method="POST" class="grid grid-cols-2 gap-2 text-xs bg-slate-900/50 p-3.5 rounded-xl border border-slate-800">
                @csrf
                <input type="text" name="name" placeholder="Nama Hub / Pelabuhan" required class="col-span-2 px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <input type="text" name="code" placeholder="Kode (mis: IDSUB)" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <select name="type" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                    <option value="PORT">PORT (Pelabuhan)</option>
                    <option value="AIRPORT">AIRPORT (Bandara)</option>
                    <option value="WAREHOUSE">WAREHOUSE (Gudang)</option>
                </select>
                <input type="text" name="city" placeholder="Kota" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <input type="text" name="country" placeholder="Negara" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <input type="text" name="country_code" placeholder="Kode Negara (2 huruf, mis: ID)" maxlength="2" required class="px-3 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                <div class="grid grid-cols-2 gap-1">
                    <input type="number" step="0.0001" name="latitude" placeholder="Lat" required class="px-2 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                    <input type="number" step="0.0001" name="longitude" placeholder="Lng" required class="px-2 py-2 rounded-lg bg-slate-900 border border-slate-700 text-white">
                </div>
                <button type="submit" class="col-span-2 py-2 rounded-lg bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold">+ Tambah Lokasi</button>
            </form>

            <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar text-xs">
                @foreach($locations as $loc)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-900/60 border border-slate-800">
                        <div>
                            <div class="font-semibold text-white">{{ $loc->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $loc->city }}, {{ $loc->country }} ({{ $loc->code }})</div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300">{{ $loc->type }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
