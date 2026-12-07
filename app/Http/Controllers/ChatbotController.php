<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        $rawMessage = trim($request->input('message'));
        $msg = mb_strtolower($rawMessage);

        $baseQuery = Shipment::with(['origin', 'destination', 'carrier']);
        if ($user->isCustomer()) {
            $baseQuery->where('customer_id', $user->id);
        }

        // 1. Cek Nomor Shipment spesifik (misal: CT-2026-EXP101)
        if (preg_match('/CT-\d{4}-[A-Z0-9]+/i', $rawMessage, $matches)) {
            $code = strtoupper($matches[0]);
            $shipment = (clone $baseQuery)->where('shipment_number', $code)->first();

            if (!$shipment) {
                return response()->json([
                    'reply' => "Maaf, nomor pengiriman **{$code}** tidak ditemukan" . ($user->isCustomer() ? ' pada daftar pengiriman perusahaan Anda.' : ' di sistem.'),
                ]);
            }

            $modeLabel = match ($shipment->transport_mode) {
                'SEA' => '🚢 Kapal Laut',
                'AIR' => '✈️ Pesawat',
                default => '🚚 Truk Darat',
            };
            $tradeLabel = ($shipment->trade_type ?? 'EXPORT') === 'IMPORT' ? '📥 Impor' : '📤 Ekspor';
            $delayText = $shipment->is_delayed
                ? "⚠️ **Terlambat +{$shipment->delay_duration_hours} jam** ({$shipment->delay_severity})"
                : "✅ **Tepat Waktu**";

            return response()->json([
                'reply' => "📦 **{$shipment->shipment_number}** ({$tradeLabel} • {$modeLabel})\n"
                    . "• Barang: {$shipment->cargo_type}\n"
                    . "• Rute: {$shipment->origin->city} → {$shipment->destination->city}\n"
                    . "• Posisi saat ini: {$shipment->current_location_name}\n"
                    . "• Status: **{$shipment->current_status}**\n"
                    . "• Estimasi Tiba: {$shipment->estimated_arrival->format('d M Y, H:i')}\n"
                    . "• Kondisi: {$delayText}",
                'link' => [
                    'label' => "Buka Detail {$shipment->shipment_number} →",
                    'url' => route('shipments.show', $shipment->id),
                ],
            ]);
        }

        // 2. Cek Pengiriman yang Terlambat
        if (str_contains($msg, 'telat') || str_contains($msg, 'delay') || str_contains($msg, 'terlambat')) {
            $delayed = (clone $baseQuery)->where('is_delayed', true)->get();

            if ($delayed->isEmpty()) {
                return response()->json([
                    'reply' => '✅ Kabar baik! Saat ini **tidak ada pengiriman yang terlambat**. Semua berjalan sesuai jadwal.',
                ]);
            }

            $lines = $delayed->take(5)->map(function ($s) {
                return "• **{$s->shipment_number}** ({$s->origin->city} → {$s->destination->city}) — telat **+{$s->delay_duration_hours} jam** [{$s->delay_severity}]";
            })->implode("\n");

            return response()->json([
                'reply' => "⚠️ Ada **{$delayed->count()} pengiriman yang terlambat**:\n{$lines}",
            ]);
        }

        // 3. Cek Kendala / Exception
        if (str_contains($msg, 'kendala') || str_contains($msg, 'masalah') || str_contains($msg, 'exception')) {
            $excQuery = ShipmentException::with('shipment')->where('status', 'OPEN');
            if ($user->isCustomer()) {
                $excQuery->whereHas('shipment', fn($q) => $q->where('customer_id', $user->id));
            }
            $exceptions = $excQuery->get();

            if ($exceptions->isEmpty()) {
                return response()->json([
                    'reply' => '✅ Tidak ada kendala terbuka (*open exception*) saat ini.',
                ]);
            }

            $lines = $exceptions->take(5)->map(function ($e) {
                return "• **{$e->shipment->shipment_number}**: {$e->exception_type} ({$e->severity}) — {$e->description}";
            })->implode("\n");

            return response()->json([
                'reply' => "🚨 Terdapat **{$exceptions->count()} kendala aktif**:\n{$lines}",
            ]);
        }

        // 4. Cek berdasarkan moda (Kapal / Pesawat / Darat)
        if (str_contains($msg, 'kapal') || str_contains($msg, 'laut') || str_contains($msg, 'sea')) {
            return $this->summarizeByFilter($baseQuery, 'transport_mode', 'SEA', '🚢 Kapal Laut');
        }
        if (str_contains($msg, 'pesawat') || str_contains($msg, 'udara') || str_contains($msg, 'air')) {
            return $this->summarizeByFilter($baseQuery, 'transport_mode', 'AIR', '✈️ Pesawat Udara');
        }
        if (str_contains($msg, 'darat') || str_contains($msg, 'truk') || str_contains($msg, 'land')) {
            return $this->summarizeByFilter($baseQuery, 'transport_mode', 'LAND', '🚚 Truk Darat');
        }

        // 5. Cek Ekspor / Impor
        if (str_contains($msg, 'ekspor') || str_contains($msg, 'export')) {
            return $this->summarizeByFilter($baseQuery, 'trade_type', 'EXPORT', '📤 Ekspor');
        }
        if (str_contains($msg, 'impor') || str_contains($msg, 'import')) {
            return $this->summarizeByFilter($baseQuery, 'trade_type', 'IMPORT', '📥 Impor');
        }

        // 6. Cek Pelabuhan
        if (str_contains($msg, 'pelabuhan') || str_contains($msg, 'port') || str_contains($msg, 'padat')) {
            $ports = Port::all();
            $busy = $ports->whereIn('congestion_level', ['HIGH', 'MODERATE']);
            $lines = $busy->take(5)->map(fn($p) => "• **{$p->name}** ({$p->country}) — Kepadatan: **{$p->congestion_level}**")->implode("\n");

            return response()->json([
                'reply' => "⚓ Total ada **{$ports->count()} pelabuhan** dipantau. Yang sedang padat/ramai:\n" . ($lines ?: 'Semua pelabuhan terpantau lancar.'),
                'link' => [
                    'label' => 'Lihat Semua Pelabuhan →',
                    'url' => route('ports.index'),
                ],
            ]);
        }

        // 7. Ringkasan Armada / Total
        if (str_contains($msg, 'ringkasan') || str_contains($msg, 'total') || str_contains($msg, 'status') || str_contains($msg, 'rekap') || str_contains($msg, 'berapa')) {
            $all = (clone $baseQuery)->get();
            $inTransit = $all->where('current_status', 'IN_TRANSIT')->count();
            $delivered = $all->where('current_status', 'DELIVERED')->count();
            $delayed = $all->where('is_delayed', true)->count();
            $systemCount = $all->where('is_simulation', false)->count();
            $customCount = $all->where('is_simulation', true)->count();

            $sample = $all->take(3)->pluck('shipment_number')->implode(', ');

            return response()->json([
                'reply' => "📊 **Ringkasan Pemantauan Saat Ini**:\n"
                    . "• Total Pengiriman: **{$all->count()}** (🔵 {$systemCount} Asli Sistem, 🔴 {$customCount} Buatan/Dummy)\n"
                    . "• Sedang Jalan (`IN_TRANSIT`): **{$inTransit}**\n"
                    . "• Sudah Sampai (`DELIVERED`): **{$delivered}**\n"
                    . "• Terlambat (`DELAYED`): **{$delayed}**\n"
                    . ($sample ? "\nContoh nomor resi yang bisa dicek: `{$sample}`" : ''),
            ]);
        }

        // 8. Default / Bantuan / Sapaan
        $roleDesc = match ($user->role) {
            'admin' => 'Anda masuk sebagai **Admin** (akses penuh semua pengiriman & Audit Log).',
            'staff' => 'Anda masuk sebagai **Staff** (bisa buat pengiriman Ekspor/Impor & update lokasi).',
            default => 'Anda masuk sebagai **Customer** (memantau pengiriman milik perusahaan Anda).',
        };

        return response()->json([
            'reply' => "Halo **{$user->name}**! 👋 Saya asisten **CargoTrace**.\n{$roleDesc}\n\n"
                . "Anda bisa tanya saya hal seperti:\n"
                . "• `Ringkasan armada`\n"
                . "• `Cek yang telat`\n"
                . "• `Cek kapal` / `Cek pesawat` / `Cek darat`\n"
                . "• `Cek ekspor` / `Cek impor`\n"
                . "• `Cek CT-2026-EXP101` (ketik nomor resi)\n"
                . "• `Info pelabuhan` atau `Ada kendala?`",
        ]);
    }

    private function summarizeByFilter($baseQuery, string $column, string $value, string $label)
    {
        $items = (clone $baseQuery)->where($column, $value)->get();
        if ($items->isEmpty()) {
            return response()->json([
                'reply' => "Belum ada data pengiriman untuk kategori **{$label}**.",
            ]);
        }

        $lines = $items->take(5)->map(function ($s) {
            $dot = $s->is_simulation ? '🔴' : '🔵';
            return "• {$dot} **{$s->shipment_number}** — {$s->cargo_type} ({$s->origin->city} → {$s->destination->city})";
        })->implode("\n");

        return response()->json([
            'reply' => "{$label}: ditemukan **{$items->count()} pengiriman**:\n{$lines}",
        ]);
    }
}
