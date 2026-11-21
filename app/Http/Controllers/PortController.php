<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;

class PortController extends Controller
{
    protected ExternalApiService $apiService;

    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index(Request $request)
    {
        $query = Port::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%")
                  ->orWhere('country_name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%");
            });
        }

        if ($request->filled('congestion') && $request->congestion !== 'ALL') {
            $query->where('port_congestion_level', $request->congestion);
        }

        $ports = $query->orderBy('country_name')->get();

        // Convert for Leaflet map markers
        $portMarkers = $ports->map(function ($p) {
            return [
                'id'         => $p->id,
                'name'       => $p->name,
                'code'       => $p->code,
                'country'    => $p->country_name,
                'city'       => $p->city,
                'lat'        => (float) $p->latitude,
                'lng'        => (float) $p->longitude,
                'depth'      => $p->water_depth,
                'size'       => $p->harbor_size,
                'congestion' => $p->port_congestion_level,
                'temp'       => $p->weather_temp,
                'condition'  => $p->weather_condition,
                'wave'       => $p->wave_height,
            ];
        });

        return view('ports.index', compact('ports', 'portMarkers'));
    }
}
