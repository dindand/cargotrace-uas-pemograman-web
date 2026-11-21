@extends('layouts.app')

@section('title', 'System Audit Trails')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                <i data-lucide="activity" class="w-6 h-6 text-cyan-400"></i>
                Enterprise Audit Trail & Compliance Log
            </h1>
            <p class="text-xs text-slate-400">
                Immutable event records capturing actor, action, timestamp, and entity payload diffs.
            </p>
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="glass-panel rounded-3xl p-5 sm:p-6">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 uppercase text-[10px] tracking-wider bg-slate-900/40">
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">Aktor / User</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Entity</th>
                        <th class="py-3 px-4">IP Address</th>
                        <th class="py-3 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 text-slate-200">
                    @forelse($logs as $l)
                        <tr class="hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4 mono-font text-slate-400 text-[11px]">
                                {{ $l->created_at->format('Y-m-d H:i:s') }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-bold text-white">{{ $l->user->name ?? 'System Automated' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $l->user->email ?? 'Cron/CLI' }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 uppercase">
                                    {{ $l->action }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 mono-font text-slate-300 text-[11px]">
                                {{ class_basename($l->entity_type) }} #{{ $l->entity_id }}
                            </td>

                            <td class="py-3.5 px-4 mono-font text-slate-400 text-[11px]">
                                {{ $l->ip_address ?? '127.0.0.1' }}
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <button type="button" onclick="alert(JSON.stringify(@json($l->new_values), null, 2))"
                                    class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-[11px]">
                                    Inspect JSON
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">
                                No audit records logged.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection
