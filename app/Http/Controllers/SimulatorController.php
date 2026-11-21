<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimulatorController extends Controller
{
    protected EtaService $etaService;
    protected ExceptionService $exceptionService;
    protected TrackingService $trackingService;

    public function __construct(
        EtaService $etaService,
        ExceptionService $exceptionService,
        TrackingService $trackingService
    ) {
        $this->etaService = $etaService;
        $this->exceptionService = $exceptionService;
        $this->trackingService = $trackingService;
    }

    public function index()
    {
        $shipments = Shipment::with(['origin', 'destination', 'carrier'])->get();
        $simulatedShipments = $shipments->where('is_simulation', true);
        $liveShipments = $shipments->where('is_simulation', false);

        return view('simulator.index', compact('shipments', 'simulatedShipments', 'liveShipments'));
    }

    public function triggerDelay(Request $request)
    {
        $validated = $request->validate([
            'shipment_id'    => 'required|exists:shipments,id',
            'delay_hours'    => 'required|numeric|min:1',
            'exception_type' => 'required|in:WEATHER_DELAY,CUSTOMS_HOLD,PORT_CONGESTION,MISROUTED',
            'reason'         => 'required|string',
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);

        // 1. Advance ETA
        $newEta = Carbon::parse($shipment->estimated_arrival)->addHours($validated['delay_hours']);
        $this->etaService->calculateDelay($shipment, $newEta);

        // 2. Log Exception
        $this->exceptionService->logException($shipment, [
            'exception_type' => $validated['exception_type'],
            'severity'       => $validated['delay_hours'] > 24 ? 'HIGH' : 'MEDIUM',
            'description'    => $validated['reason'],
        ], Auth::id() ?? 1);

        return back()->with('success', "Simulation triggered: Added +{$validated['delay_hours']}h delay & logged {$validated['exception_type']} exception.");
    }

    public function advanceWaypoint(Request $request)
    {
        $validated = $request->validate([
            'shipment_id'   => 'required|exists:shipments,id',
            'waypoint_name' => 'required|string',
            'latitude'      => 'required|numeric',
            'longitude'     => 'required|numeric',
            'notes'         => 'required|string',
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);

        $this->trackingService->addTrackingEvent($shipment, [
            'event_type'    => 'IN_TRANSIT_CHECKPOINT',
            'location_name' => $validated['waypoint_name'],
            'latitude'      => $validated['latitude'],
            'longitude'     => $validated['longitude'],
            'description'   => $validated['notes'],
            'occurred_at'   => now(),
        ], Auth::id() ?? 1);

        return back()->with('success', "Vessel waypoint advanced to {$validated['waypoint_name']}. Coordinates updated on map.");
    }

    public function updateThreshold(Request $request)
    {
        $validated = $request->validate([
            'shipment_id'     => 'required|exists:shipments,id',
            'threshold_hours' => 'required|integer|in:6,12,18,24,36',
        ]);

        $shipment = Shipment::findOrFail($validated['shipment_id']);
        $shipment->delay_threshold_hours = $validated['threshold_hours'];
        $shipment->save();

        // Recalculate delay parameters under the new threshold
        $this->etaService->calculateDelay($shipment);

        return back()->with('success', "Delay SLA threshold updated to {$validated['threshold_hours']} hours. Rule engine re-evaluated.");
    }
}
