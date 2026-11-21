<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Country;
use App\Models\Location;
use App\Models\NewsArticle;
use App\Models\Port;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\ExternalApiService;
use App\Services\RiskEngineService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiController extends Controller
{
    protected ShipmentService $shipmentService;
    protected TrackingService $trackingService;
    protected EtaService $etaService;
    protected ExceptionService $exceptionService;
    protected RiskEngineService $riskEngine;
    protected ExternalApiService $apiService;

    public function __construct(
        ShipmentService $shipmentService,
        TrackingService $trackingService,
        EtaService $etaService,
        ExceptionService $exceptionService,
        RiskEngineService $riskEngine,
        ExternalApiService $apiService
    ) {
        $this->shipmentService = $shipmentService;
        $this->trackingService = $trackingService;
        $this->etaService = $etaService;
        $this->exceptionService = $exceptionService;
        $this->riskEngine = $riskEngine;
        $this->apiService = $apiService;
    }

    // 1. AUTHENTICATION (SLIDE 12)
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:8',
            'company_name' => 'nullable|string',
            'role'         => 'nullable|in:customer,staff',
        ]);

        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'company_name' => $validated['company_name'] ?? null,
            'role'         => $validated['role'] ?? 'customer',
        ]);

        $token = $user->createToken('cargotrace_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authentication credentials.',
            ], 401);
        }

        $token = $user->createToken('cargotrace_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Authenticated successfully.',
            'user'    => $user,
            'token'   => $token,
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Token revoked successfully.',
        ], 200);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user'    => $request->user(),
        ], 200);
    }

    // 2. SHIPMENTS ENDPOINTS (SLIDE 12)
    public function getShipments(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::with(['origin', 'destination', 'carrier']);

        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->status);
        }

        if ($request->filled('mode')) {
            $query->where('transport_mode', $request->mode);
        }

        $shipments = $query->paginate($request->integer('per_page', 10));

        return response()->json($shipments, 200);
    }

    public function createShipment(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isStaff()) {
            return response()->json(['message' => 'Unauthorized: Operator or Admin privileges required.'], 403);
        }

        $validated = $request->validate([
            'customer_id'             => 'required|exists:users,id',
            'carrier_id'              => 'required|exists:carriers,id',
            'origin_location_id'      => 'required|exists:locations,id',
            'destination_location_id' => 'required|exists:locations,id',
            'transport_mode'          => 'required|in:SEA,AIR,LAND',
            'cargo_type'              => 'required|string',
            'total_weight_kg'         => 'required|numeric|min:0.1',
            'total_volume_cbm'        => 'required|numeric|min:0.1',
            'estimated_departure'     => 'required|date',
            'expected_arrival'        => 'required|date',
            'delay_threshold_hours'   => 'nullable|integer',
        ]);

        $validated['estimated_arrival'] = $validated['expected_arrival'];

        $shipment = $this->shipmentService->createShipment($validated, $user ? $user->id : 1);

        return response()->json([
            'success'  => true,
            'message'  => 'Shipment created successfully.',
            'shipment' => $shipment,
        ], 201);
    }

    public function getShipment(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::with(['origin', 'destination', 'carrier', 'items', 'trackingEvents', 'exceptions'])->find($id);

        if (!$shipment) {
            return response()->json(['message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if ($user && $user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden: You cannot access this shipment.'], 403);
        }

        return response()->json([
            'success'  => true,
            'shipment' => $shipment,
        ], 200);
    }

    public function updateShipment(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isStaff()) {
            return response()->json(['message' => 'Unauthorized: Staff or Admin role required.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'cargo_type'            => 'sometimes|string',
            'notes'                 => 'nullable|string',
            'delay_threshold_hours' => 'sometimes|integer',
        ]);

        $shipment->update($validated);

        return response()->json([
            'success'  => true,
            'message'  => 'Shipment updated successfully.',
            'shipment' => $shipment,
        ], 200);
    }

    public function deleteShipment(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isAdmin()) {
            return response()->json(['message' => 'Forbidden: Only Admins can delete shipment records.'], 403);
        }

        $shipment = Shipment::findOrFail($id);
        $shipment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ], 200);
    }

    // 3. TRACKING EVENTS
    public function getTracking(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::findOrFail($id);
        $events = $shipment->trackingEvents()->orderBy('occurred_at', 'asc')->get();

        return response()->json([
            'success'         => true,
            'shipment_number' => $shipment->shipment_number,
            'events'          => $events,
        ], 200);
    }

    public function addTracking(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'event_type'    => 'required|string',
            'location_name' => 'required|string',
            'latitude'      => 'nullable|numeric',
            'longitude'     => 'nullable|numeric',
            'description'   => 'required|string',
            'occurred_at'   => 'nullable|date',
        ]);

        $event = $this->trackingService->addTrackingEvent($shipment, $validated, $user ? $user->id : 1);

        return response()->json([
            'success' => true,
            'message' => 'Tracking event registered.',
            'event'   => $event,
        ], 201);
    }

    // 4. EXCEPTIONS
    public function getExceptions(Request $request, int $id): JsonResponse
    {
        $shipment = Shipment::findOrFail($id);
        return response()->json([
            'success'    => true,
            'exceptions' => $shipment->exceptions,
        ], 200);
    }

    public function addException(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'exception_type' => 'required|in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE',
            'severity'       => 'required|in:LOW,MEDIUM,HIGH',
            'description'    => 'required|string',
        ]);

        $exception = $this->exceptionService->logException($shipment, $validated, $user ? $user->id : 1);

        return response()->json([
            'success'   => true,
            'message'   => 'Exception logged.',
            'exception' => $exception,
        ], 201);
    }

    public function resolveException(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        if ($user && !$user->isStaff()) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $exception = ShipmentException::findOrFail($id);

        $validated = $request->validate([
            'resolution_notes' => 'required|string',
        ]);

        $this->exceptionService->resolveException($exception, $user ? $user->id : 1, $validated['resolution_notes']);

        return response()->json([
            'success'   => true,
            'message'   => 'Exception resolved.',
            'exception' => $exception,
        ], 200);
    }

    // 5. RELATED RESOURCES (CARRIERS & LOCATIONS)
    public function getCarriers(): JsonResponse
    {
        return response()->json(Carrier::where('is_active', true)->get(), 200);
    }

    public function createCarrier(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code'           => 'required|unique:carriers,code',
            'name'           => 'required|string',
            'transport_mode' => 'required|in:SEA,AIR,LAND',
        ]);

        $carrier = Carrier::create($validated);
        return response()->json($carrier, 201);
    }

    public function getLocations(): JsonResponse
    {
        return response()->json(Location::all(), 200);
    }

    public function createLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code'         => 'required|unique:locations,code',
            'name'         => 'required|string',
            'city'         => 'required|string',
            'country'      => 'required|string',
            'country_code' => 'required|string|size:2',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
        ]);

        $loc = Location::create($validated);
        return response()->json($loc, 201);
    }

    // 6. MULTI-API INTELLIGENCE (DOCUMENT 2 PAGE 9)
    public function getCountries(): JsonResponse
    {
        return response()->json(Country::all(), 200);
    }

    public function getRisk(Request $request): JsonResponse
    {
        $code = $request->query('country', 'ID');
        $country = Country::where('code', $code)->firstOrFail();
        $risk = $this->riskEngine->computeRisk($country);

        return response()->json([
            'country'    => $country->name,
            'code'       => $country->code,
            'risk_score' => $risk->total_risk_score,
            'risk_level' => $risk->risk_level,
            'breakdown'  => $risk->calculation_breakdown,
        ], 200);
    }

    public function getPorts(): JsonResponse
    {
        return response()->json(Port::all(), 200);
    }

    public function getNews(): JsonResponse
    {
        return response()->json(NewsArticle::orderBy('published_at', 'desc')->take(10)->get(), 200);
    }

    public function getCurrency(): JsonResponse
    {
        return response()->json($this->apiService->getExchangeRates('USD'), 200);
    }
}
