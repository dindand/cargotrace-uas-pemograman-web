@extends('layouts.app')

@section('title', 'Kelola User (Khusus Admin)')

@section('content')
<div class="space-y-6">
    <div class="glass-panel rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-rose-500/30">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 text-[10px] font-bold uppercase">Khusus Admin</span>
            <h1 class="text-xl font-bold text-white mt-1.5">Kelola Akun & Hak Akses (Role)</h1>
            <p class="text-xs text-slate-400">Hanya Administrator yang dapat menambah user baru atau mengubah role Admin, Staff, dan Customer.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah User -->
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-rose-400"></i>
                Tambah User Baru
            </h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-slate-300 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Role *</label>
                    <select name="role" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                        <option value="customer">Customer (Pelanggan)</option>
                        <option value="staff">Staff (Operator)</option>
                        <option value="admin">Admin (Pengawas)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Nama Perusahaan</label>
                    <input type="text" name="company_name" placeholder="Opsional" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
                <div>
                    <label class="block text-slate-300 mb-1">Password *</label>
                    <input type="password" name="password" required value="password" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-500 hover:bg-rose-400 text-white font-bold">
                    Simpan User
                </button>
            </form>
        </div>

        <!-- Tabel User -->
        <div class="lg:col-span-2 glass-panel rounded-2xl p-5 overflow-x-auto">
            <h2 class="text-sm font-bold text-white mb-4">Daftar Pengguna Terdaftar ({{ $users->count() }})</h2>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px]">
                        <th class="py-2.5 px-3">Nama & Email</th>
                        <th class="py-2.5 px-3">Perusahaan</th>
                        <th class="py-2.5 px-3">Role Saat Ini</th>
                        <th class="py-2.5 px-3">Ubah Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($users as $u)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-white">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                            </td>
                            <td class="py-3 px-3 text-slate-300">{{ $u->company_name ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-rose-500/20 text-rose-300' : ($u->role === 'staff' ? 'bg-cyan-500/20 text-cyan-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <form action="{{ route('admin.users.role', $u->id) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-white text-[11px]">
                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>admin</option>
                                        <option value="staff" {{ $u->role === 'staff' ? 'selected' : '' }}>staff</option>
                                        <option value="customer" {{ $u->role === 'customer' ? 'selected' : '' }}>customer</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-cyan-500/20 border border-slate-700 text-cyan-300 text-[11px]">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
