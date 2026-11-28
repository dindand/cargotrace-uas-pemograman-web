@extends('layouts.app')

@section('title', 'Panduan 3 Role & Alur Sistem')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header -->
    <div class="glass-panel rounded-3xl p-6 sm:p-8 border-cyan-500/30">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-cyan-500/15 text-cyan-300 border border-cyan-400/30 text-[10px] font-bold uppercase tracking-widest">
                    Platform Architecture & Role Guide
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">
                    Memahami 3 Role & Alur Kerja <span class="text-cyan-400">CargoTrace</span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl">
                    Sistem ini memisahkan hak akses menjadi 3 peran utama agar operasional logistik, keamanan data klien, dan pengawasan sistem berjalan terstruktur.
                </p>
            </div>
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs flex items-center gap-2 self-start">
                <i data-lucide="map" class="w-4 h-4"></i>
                <span>Kembali ke Radar</span>
            </a>
        </div>
    </div>

    <!-- 3 ROLE CARDS WITH CLEAR EXPLANATION & 1-CLICK SWITCH -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <!-- ROLE 1: ADMIN -->
        <div class="glass-panel rounded-3xl p-6 flex flex-col justify-between border {{ Auth::user()->role === 'admin' ? 'border-rose-400/60 ring-1 ring-rose-400/40' : 'border-slate-800' }}">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/15 border border-rose-400/30 flex items-center justify-center text-rose-400">
                        <i data-lucide="shield-alert" class="w-6 h-6"></i>
                    </div>
                    @if(Auth::user()->role === 'admin')
                        <span class="px-2.5 py-1 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 text-[10px] font-bold">SEDANG AKTIF</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 text-[10px] font-bold">ROLE 1</span>
                    @endif
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">1. Administrator (Admin)</h2>
                    <p class="text-xs text-rose-300 font-medium">Pengawas & Pengatur Konfigurasi Sistem</p>
                </div>

                <p class="text-xs text-slate-300 leading-relaxed">
                    Memiliki kontrol penuh atas seluruh platform, konfigurasi master data, dan keamanan sistem.
                </p>

                <ul class="space-y-2 text-xs text-slate-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Melihat semua shipment dari seluruh customer.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Mengakses <strong>Audit Logs & Trails</strong> (rekam jejak aktivitas user & perubahan data).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Mengelola carrier, lokasi pelabuhan, dan menguji skenario di <strong>Demo Simulator</strong>.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-800">
                <a href="{{ route('quick-login', 'admin') }}" class="w-full py-2.5 px-4 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-400/40 text-rose-200 font-bold text-xs flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Coba Masuk sebagai Admin</span>
                </a>
            </div>
        </div>

        <!-- ROLE 2: STAFF -->
        <div class="glass-panel rounded-3xl p-6 flex flex-col justify-between border {{ Auth::user()->role === 'staff' ? 'border-cyan-400/60 ring-1 ring-cyan-400/40' : 'border-slate-800' }}">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-500/15 border border-cyan-400/30 flex items-center justify-center text-cyan-400">
                        <i data-lucide="ship" class="w-6 h-6"></i>
                    </div>
                    @if(Auth::user()->role === 'staff')
                        <span class="px-2.5 py-1 rounded-full bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 text-[10px] font-bold">SEDANG AKTIF</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 text-[10px] font-bold">ROLE 2</span>
                    @endif
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">2. Logistics Staff (Operator)</h2>
                    <p class="text-xs text-cyan-300 font-medium">Pengelola Operasional Pengiriman Harian</p>
                </div>

                <p class="text-xs text-slate-300 leading-relaxed">
                    Bertanggung jawab menjalankan proses pengiriman barang dari awal hingga sampai ke tujuan.
                </p>

                <ul class="space-y-2 text-xs text-slate-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span><strong>Register Shipment</strong> baru & menentukan batas SLA keterlambatan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Melakukan transisi status: <code class="text-cyan-300">CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED</code>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Menambah <strong>Tracking Waypoint</strong> & melaporkan/menyelesaikan <strong>Exceptions</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2 text-slate-500">
                        <i data-lucide="x-circle" class="w-4 h-4 text-slate-500 flex-shrink-0 mt-0.5"></i>
                        <span>Tidak dapat membuka menu Audit Logs Admin.</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-800">
                <a href="{{ route('quick-login', 'staff') }}" class="w-full py-2.5 px-4 rounded-xl bg-cyan-500/20 hover:bg-cyan-500/30 border border-cyan-400/40 text-cyan-200 font-bold text-xs flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Coba Masuk sebagai Staff</span>
                </a>
            </div>
        </div>

        <!-- ROLE 3: CUSTOMER -->
        <div class="glass-panel rounded-3xl p-6 flex flex-col justify-between border {{ Auth::user()->role === 'customer' ? 'border-emerald-400/60 ring-1 ring-emerald-400/40' : 'border-slate-800' }}">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 border border-emerald-400/30 flex items-center justify-center text-emerald-400">
                        <i data-lucide="user-check" class="w-6 h-6"></i>
                    </div>
                    @if(Auth::user()->role === 'customer')
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold">SEDANG AKTIF</span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-400 text-[10px] font-bold">ROLE 3</span>
                    @endif
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">3. Customer (Klien Importir)</h2>
                    <p class="text-xs text-emerald-300 font-medium">Pemilik Barang yang Memantau Kargo</p>
                </div>

                <p class="text-xs text-slate-300 leading-relaxed">
                    Hanya dapat melihat pengiriman milik perusahaannya sendiri (isolasi data ketat di backend).
                </p>

                <ul class="space-y-2 text-xs text-slate-300">
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Memantau posisi live kapal/pesawat/truk miliknya di <strong>Fleet Radar</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Melihat <strong>Timeline Perjalanan</strong>, estimasi tiba (ETA), dan konversi nilai kargo USD → IDR.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"></i>
                        <span>Memantau risiko negara tujuan & berita logistik global.</span>
                    </li>
                    <li class="flex items-start gap-2 text-slate-500">
                        <i data-lucide="x-circle" class="w-4 h-4 text-slate-500 flex-shrink-0 mt-0.5"></i>
                        <span>Tidak bisa mengubah status, membuat shipment, atau melihat kargo milik klien lain (403 Forbidden).</span>
                    </li>
                </ul>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-800">
                <a href="{{ route('quick-login', 'customer') }}" class="w-full py-2.5 px-4 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-400/40 text-emerald-200 font-bold text-xs flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Coba Masuk sebagai Customer</span>
                </a>
            </div>
        </div>

    </div>

    <!-- WORKFLOW VISUALIZATION -->
    <div class="glass-panel rounded-3xl p-6 space-y-4">
        <h3 class="text-base font-bold text-white flex items-center gap-2">
            <i data-lucide="git-branch" class="w-5 h-5 text-cyan-400"></i>
            Alur Interaksi Antar Role (End-to-End Flow)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <div class="text-cyan-400 font-bold mb-1">Langkah 1 • Staff / Admin</div>
                <p class="text-slate-300">Mendaftarkan shipment baru (misal: Jakarta → Rotterdam via Laut) dan menentukan batas delay SLA.</p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <div class="text-cyan-400 font-bold mb-1">Langkah 2 • Staff</div>
                <p class="text-slate-300">Memperbarui status ke <code class="text-white">IN_TRANSIT</code> dan menginput titik koordinat perjalanan kapal.</p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <div class="text-amber-400 font-bold mb-1">Langkah 3 • Sistem Otomatis</div>
                <p class="text-slate-300">Jika ada badai/kendala, EtaService menghitung keterlambatan & RiskEngine memantau risiko negara tujuan.</p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800">
                <div class="text-emerald-400 font-bold mb-1">Langkah 4 • Customer</div>
                <p class="text-slate-300">Melihat peta rute, timeline perjalanan, status keterlambatan, dan notifikasi kendala secara real-time.</p>
            </div>
        </div>
    </div>

</div>
@endsection
