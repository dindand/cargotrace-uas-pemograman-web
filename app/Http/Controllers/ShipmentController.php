<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\User;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\ExternalApiService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    protected ShipmentService $shipmentService;
    protected TrackingService $trackingService;
    protected EtaService $etaService;
    protected ExceptionService $exceptionService;
    protected ExternalApiService $apiService;

    public function __construct(
        ShipmentService $shipmentService,
        TrackingService $trackingService,
        EtaService $etaService,
        ExceptionService $exceptionService,
        ExternalApiService $apiService
    ) {
        $this->shipmentService = $shipmentService;
        $this->trackingService = $trackingService;
        $this->etaService = $etaService;
        $this->exceptionService = $exceptionService;
        $this->apiService = $apiService;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Shipment::with(['customer', 'carrier', 'origin', 'destination', 'exceptions']);

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('mode') && $request->mode !== 'ALL') {
            $query->where('transport_mode', $request->mode);
        }

        if ($request->filled('status') && $request->status !== 'ALL') {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('shipment_number', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $this->authorizeStaff();

        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();
        $customers = User::where('role', 'customer')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(Request $request)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'customer_id'             => 'required|exists:users,id',
            'carrier_id'              => 'required|exists:carriers,id',
            'origin_location_id'      => 'required|exists:locations,id|different:destination_location_id',
            'destination_location_id' => 'required|exists:locations,id',
            'transport_mode'          => 'required|in:SEA,AIR,LAND',
            'trade_type'              => 'required|in:IMPORT,EXPORT,DOMESTIC',
            'is_simulation'           => 'required|boolean',
            'cargo_type'              => 'required|string|max:255',
            'total_weight_kg'         => 'required|numeric|min:0.1',
            'total_volume_cbm'        => 'required|numeric|min:0.1',
            'estimated_departure'     => 'required|date',
            'expected_arrival'        => 'required|date|after:estimated_departure',
            'delay_threshold_hours'   => 'required|integer|min:1',
            'notes'                   => 'nullable|string',
        ]);

        $validated['estimated_arrival'] = $validated['expected_arrival'];

        $shipment = $this->shipmentService->createShipment($validated, Auth::id());

        // Add initial tracking event
        $origin = Location::find($validated['origin_location_id']);
        $this->trackingService->addTrackingEvent($shipment, [
            'location_id'       => $origin->id,
            'event_type'        => 'ORDER_REGISTERED',
            'status_transition' => 'CREATED',
            'location_name'     => $origin->name,
            'latitude'          => $origin->latitude,
            'longitude'         => $origin->longitude,
            'description'       => "Shipment manifest generated. Awaiting terminal dispatch.",
        ], Auth::id());

        return redirect()->route('shipments.show', $shipment->id)->with('success', 'Shipment order successfully registered.');
    }

    public function show(Shipment $shipment)
    {
        $user = Auth::user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'Unauthorized access to this shipment manifest.');
        }

        $shipment->load(['customer', 'carrier', 'origin', 'destination', 'items', 'trackingEvents', 'exceptions.resolvedBy']);

        // Live Exchange rate for declared value conversion (USD -> IDR)
        $exchange = $this->apiService->getExchangeRates('USD');
        $usdToIdrRate = $exchange['rates']['IDR'] ?? 16602.00;

        // Current Location Weather
        $lat = $shipment->current_latitude ?? $shipment->origin->latitude;
        $lng = $shipment->current_longitude ?? $shipment->origin->longitude;
        $currentWeather = $this->apiService->getWeather((float) $lat, (float) $lng);

        return view('shipments.show', compact('shipment', 'usdToIdrRate', 'currentWeather'));
    }

    public function transition(Request $request, Shipment $shipment)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'new_status' => 'required|in:BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED',
        ]);

        $this->shipmentService->transitionStatus($shipment, $validated['new_status'], Auth::id());

        return back()->with('success', "Status transitioned to {$validated['new_status']}.");
    }

    public function addEvent(Request $request, Shipment $shipment)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'event_type'    => 'required|string|max:100',
            'location_name' => 'required|string|max:255',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'description'   => 'required|string',
            'occurred_at'   => 'nullable|date',
            'is_exception'  => 'boolean',
        ]);

        $this->trackingService->addTrackingEvent($shipment, $validated, Auth::id());

        return back()->with('success', 'Tracking waypoint logged.');
    }

    public function addException(Request $request, Shipment $shipment)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'exception_type' => 'required|in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE',
            'severity'       => 'required|in:LOW,MEDIUM,HIGH',
            'description'    => 'required|string',
            'additional_delay_hours' => 'nullable|numeric|min:0',
        ]);

        $this->exceptionService->logException($shipment, $validated, Auth::id());

        if (!empty($validated['additional_delay_hours'])) {
            $newEta = Carbon::parse($shipment->estimated_arrival)->addHours($validated['additional_delay_hours']);
            $this->etaService->calculateDelay($shipment, $newEta);
        }

        return back()->with('success', 'Exception logged and client alert dispatched.');
    }

    public function resolveException(Request $request, ShipmentException $exception)
    {
        $this->authorizeStaff();

        $validated = $request->validate([
            'resolution_notes' => 'required|string',
        ]);

        $this->exceptionService->resolveException($exception, Auth::id(), $validated['resolution_notes']);

        return back()->with('success', 'Exception marked as RESOLVED.');
    }

    private function authorizeStaff(): void
    {
        if (!Auth::user()->isStaff()) {
            abort(403, 'Action limited to Logistics Staff and Administrators.');
        }
    }
}
