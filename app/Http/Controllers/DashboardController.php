<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Port;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected ExternalApiService $apiService;

    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Base Query scoped by Role
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions']);

        // Customer sees only their own shipments (Slide 5 authorization rule)
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Filters
        if ($request->filled('transport_mode') && $request->transport_mode !== 'ALL') {
            $query->where('transport_mode', $request->transport_mode);
        }

        if ($request->filled('status') && $request->status !== 'ALL') {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('delayed')) {
            $query->where('is_delayed', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%")
                  ->orWhereHas('origin', fn($l) => $l->where('name', 'like', "%{$search}%")->orWhere('city', 'like', "%{$search}%"))
                  ->orWhereHas('destination', fn($l) => $l->where('name', 'like', "%{$search}%")->orWhere('city', 'like', "%{$search}%"));
            });
        }

        $shipments = $query->orderBy('created_at', 'desc')->get();

        // Operational Metrics (Calculated dynamically from DB, Slide 10)
        $totalShipments = $user->isCustomer() ? Shipment::where('customer_id', $user->id)->count() : Shipment::count();
        $inTransitCount = $user->isCustomer() ? Shipment::where('customer_id', $user->id)->where('current_status', 'IN_TRANSIT')->count() : Shipment::where('current_status', 'IN_TRANSIT')->count();
        $deliveredCount = $user->isCustomer() ? Shipment::where('customer_id', $user->id)->where('current_status', 'DELIVERED')->count() : Shipment::where('current_status', 'DELIVERED')->count();
        $delayedCount = $user->isCustomer() ? Shipment::where('customer_id', $user->id)->where('is_delayed', true)->count() : Shipment::where('is_delayed', true)->count();
        
        $openExceptionsCount = $user->isCustomer() 
            ? ShipmentException::whereHas('shipment', fn($s) => $s->where('customer_id', $user->id))->where('status', 'OPEN')->count()
            : ShipmentException::where('status', 'OPEN')->count();

        $onTimeRate = $totalShipments > 0 ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1) : 100;

        // Map GeoJSON / Plot Points
        $mapPoints = $shipments->map(function ($s) {
            return [
                'id'              => $s->id,
                'number'          => $s->shipment_number,
                'mode'            => $s->transport_mode,
                'trade_type'      => $s->trade_type ?? 'EXPORT',
                'status'          => $s->current_status,
                'cargo'           => $s->cargo_type,
                'is_delayed'      => $s->is_delayed,
                'delay_hours'     => $s->delay_duration_hours,
                'delay_severity'  => $s->delay_severity,
                'carrier'         => $s->carrier->name ?? 'Standard Dispatch',
                'current_lat'     => (float) ($s->current_latitude ?? $s->origin->latitude),
                'current_lng'     => (float) ($s->current_longitude ?? $s->origin->longitude),
                'current_loc'     => $s->current_location_name ?? ($s->origin->name ?? 'Origin Hub'),
                'origin_name'     => $s->origin->name,
                'origin_lat'      => (float) $s->origin->latitude,
                'origin_lng'      => (float) $s->origin->longitude,
                'dest_name'       => $s->destination->name,
                'dest_lat'        => (float) $s->destination->latitude,
                'dest_lng'        => (float) $s->destination->longitude,
                'is_simulation'   => $s->is_simulation,
                'departure_iso'   => ($s->actual_departure ?? $s->estimated_departure)?->toIso8601String(),
                'eta'             => $s->estimated_arrival->format('M d, H:i'),
                'eta_iso'         => $s->estimated_arrival->toIso8601String(),
                'url'             => route('shipments.show', $s->id),
            ];
        });

        $ports = Port::all();

        return view('dashboard', compact(
            'shipments',
            'mapPoints',
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'onTimeRate',
            'ports'
        ));
    }
}
