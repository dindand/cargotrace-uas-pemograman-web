<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class GlobalTradeSeeder extends Seeder
{
    public function run(): void
    {
        $customer1 = User::where('email', 'customer@cargotrace.com')->first() ?? User::where('role', 'customer')->first();
        $customer2 = User::where('email', 'aerotech@client.com')->first() ?? $customer1;

        if (!$customer1) {
            return;
        }

        // Ensure extra global hubs exist for rich Sea, Air & Land coverage
        $extraLocations = [
            ['code' => 'JPYOK', 'name' => 'Port of Yokohama', 'type' => 'PORT', 'city' => 'Yokohama', 'country' => 'Japan', 'country_code' => 'JP', 'latitude' => 35.4437, 'longitude' => 139.6380],
            ['code' => 'AEJEA', 'name' => 'Jebel Ali Port', 'type' => 'PORT', 'city' => 'Dubai', 'country' => 'United Arab Emirates', 'country_code' => 'AE', 'latitude' => 25.0113, 'longitude' => 55.0612],
            ['code' => 'KRPUS', 'name' => 'Port of Busan', 'type' => 'PORT', 'city' => 'Busan', 'country' => 'South Korea', 'country_code' => 'KR', 'latitude' => 35.1028, 'longitude' => 129.0403],
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg', 'type' => 'PORT', 'city' => 'Hamburg', 'country' => 'Germany', 'country_code' => 'DE', 'latitude' => 53.5461, 'longitude' => 9.9661],
            ['code' => 'SGSIN', 'name' => 'Changi Airfreight Centre', 'type' => 'AIRPORT', 'city' => 'Singapore', 'country' => 'Singapore', 'country_code' => 'SG', 'latitude' => 1.3644, 'longitude' => 103.9915],
            ['code' => 'HKHKG', 'name' => 'Hong Kong Air Cargo Terminal', 'type' => 'AIRPORT', 'city' => 'Hong Kong', 'country' => 'Hong Kong', 'country_code' => 'HK', 'latitude' => 22.3080, 'longitude' => 113.9185],
            ['code' => 'USJFK', 'name' => 'JFK International Cargo', 'type' => 'AIRPORT', 'city' => 'New York', 'country' => 'United States', 'country_code' => 'US', 'latitude' => 40.6413, 'longitude' => -73.7781],
            ['code' => 'GBLHR', 'name' => 'London Heathrow Cargo', 'type' => 'AIRPORT', 'city' => 'London', 'country' => 'United Kingdom', 'country_code' => 'GB', 'latitude' => 51.4700, 'longitude' => -0.4543],
            ['code' => 'IDCDP', 'name' => 'Cikarang Dry Port', 'type' => 'WAREHOUSE', 'city' => 'Bekasi', 'country' => 'Indonesia', 'country_code' => 'ID', 'latitude' => -6.2983, 'longitude' => 107.1520],
            ['code' => 'IDSMG', 'name' => 'Semarang Logistics Hub', 'type' => 'WAREHOUSE', 'city' => 'Semarang', 'country' => 'Indonesia', 'country_code' => 'ID', 'latitude' => -6.9667, 'longitude' => 110.4167],
            ['code' => 'IDMES', 'name' => 'Medan Belawan Inland Hub', 'type' => 'WAREHOUSE', 'city' => 'Medan', 'country' => 'Indonesia', 'country_code' => 'ID', 'latitude' => 3.7833, 'longitude' => 98.6833],
        ];

        foreach ($extraLocations as $loc) {
            Location::firstOrCreate(['code' => $loc['code']], $loc);
        }

        $locs = Location::all()->keyBy('name');
        $seaCarrier1 = Carrier::where('transport_mode', 'SEA')->first();
        $seaCarrier2 = Carrier::where('transport_mode', 'SEA')->skip(1)->first() ?? $seaCarrier1;
        $airCarrier1 = Carrier::where('transport_mode', 'AIR')->first();
        $airCarrier2 = Carrier::where('transport_mode', 'AIR')->skip(1)->first() ?? $airCarrier1;
        $landCarrier = Carrier::where('transport_mode', 'LAND')->first();

        $shipmentsData = [
            // SEA EXPORTS & IMPORTS (Asli Sistem - Biru)
            [
                'shipment_number' => 'CT-2026-EXP101',
                'customer_id' => $customer1->id,
                'carrier_id' => $seaCarrier1->id,
                'origin' => 'Port of Tanjung Priok',
                'dest' => 'Port of Rotterdam',
                'mode' => 'SEA',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Minyak Sawit (CPO) & Karet Alam',
                'weight' => 42000,
                'volume' => 120.5,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 12.80,
                'lng' => 43.30,
                'loc_name' => 'Bab-el-Mandeb Strait (Red Sea)',
            ],
            [
                'shipment_number' => 'CT-2026-EXP102',
                'customer_id' => $customer1->id,
                'carrier_id' => $seaCarrier2->id,
                'origin' => 'Port of Tanjung Priok',
                'dest' => 'Port of Los Angeles',
                'mode' => 'SEA',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Tekstil, Garmen & Alas Kaki',
                'weight' => 28500,
                'volume' => 88.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 24.50,
                'lng' => 158.20,
                'loc_name' => 'Mid-Pacific Ocean Corridor',
            ],
            [
                'shipment_number' => 'CT-2026-EXP103',
                'customer_id' => $customer2->id,
                'carrier_id' => $seaCarrier1->id,
                'origin' => 'Port of Tanjung Priok',
                'dest' => 'Port of Yokohama',
                'mode' => 'SEA',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Olahan Nikel & Komponen Baterai EV',
                'weight' => 54000,
                'volume' => 145.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 18.40,
                'lng' => 118.60,
                'loc_name' => 'South China Sea / Luzon Strait',
            ],
            [
                'shipment_number' => 'CT-2026-IMP201',
                'customer_id' => $customer1->id,
                'carrier_id' => $seaCarrier2->id,
                'origin' => 'Port of Shanghai (Yangshan Deep-Water)',
                'dest' => 'Port of Tanjung Priok',
                'mode' => 'SEA',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Impor Mesin Industri & Panel Surya',
                'weight' => 36000,
                'volume' => 110.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => true,
                'delay_hours' => 14.5,
                'delay_severity' => 'MEDIUM',
                'delay_reason' => 'Port congestion at Singapore transshipment terminal',
                'lat' => 1.25,
                'lng' => 103.85,
                'loc_name' => 'Singapore Strait Anchorage',
            ],
            [
                'shipment_number' => 'CT-2026-IMP202',
                'customer_id' => $customer2->id,
                'carrier_id' => $seaCarrier1->id,
                'origin' => 'Port of Busan',
                'dest' => 'Port of Singapore (PSA)',
                'mode' => 'SEA',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Impor Baja Otomotif & Suku Cadang',
                'weight' => 48000,
                'volume' => 132.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 14.20,
                'lng' => 112.40,
                'loc_name' => 'Vietnam East Coast Sea Lane',
            ],
            [
                'shipment_number' => 'CT-2026-EXP104',
                'customer_id' => $customer1->id,
                'carrier_id' => $seaCarrier2->id,
                'origin' => 'Port of Singapore (PSA)',
                'dest' => 'Jebel Ali Port',
                'mode' => 'SEA',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Produk Elektronik & Peralatan Rumah Tangga',
                'weight' => 21000,
                'volume' => 64.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 9.80,
                'lng' => 72.50,
                'loc_name' => 'Arabian Sea / Lakshadweep Route',
            ],
            [
                'shipment_number' => 'CT-2026-IMP203',
                'customer_id' => $customer1->id,
                'carrier_id' => $seaCarrier1->id,
                'origin' => 'Port Botany (Sydney)',
                'dest' => 'Port of Tanjung Priok',
                'mode' => 'SEA',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Impor Gandum, Daging Beku & Produk Susu',
                'weight' => 31500,
                'volume' => 95.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => -14.20,
                'lng' => 124.50,
                'loc_name' => 'Timor Sea Maritime Corridor',
            ],

            // AIR EXPORTS & IMPORTS (Asli Sistem - Biru)
            [
                'shipment_number' => 'CT-2026-AIR301',
                'customer_id' => $customer2->id,
                'carrier_id' => $airCarrier1->id,
                'origin' => 'Soekarno-Hatta Cargo Hub',
                'dest' => 'Frankfurt CargoCity South',
                'mode' => 'AIR',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Kopi Spesialti & Rempah Premium',
                'weight' => 4200,
                'volume' => 18.5,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 29.50,
                'lng' => 52.80,
                'loc_name' => 'Middle East Air Corridor (FL360)',
            ],
            [
                'shipment_number' => 'CT-2026-AIR302',
                'customer_id' => $customer2->id,
                'carrier_id' => $airCarrier2->id,
                'origin' => 'Hong Kong Air Cargo Terminal',
                'dest' => 'Soekarno-Hatta Cargo Hub',
                'mode' => 'AIR',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Impor Semikonduktor & Chipset Server',
                'weight' => 2800,
                'volume' => 12.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 8.60,
                'lng' => 109.20,
                'loc_name' => 'South China Airway L642 (FL380)',
            ],
            [
                'shipment_number' => 'CT-2026-AIR303',
                'customer_id' => $customer1->id,
                'carrier_id' => $airCarrier1->id,
                'origin' => 'JFK International Cargo',
                'dest' => 'London Heathrow Cargo',
                'mode' => 'AIR',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Alat Kesehatan & Farmasi Dingin',
                'weight' => 3500,
                'volume' => 15.2,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => 49.80,
                'lng' => -35.40,
                'loc_name' => 'North Atlantic Track Bravo (FL390)',
            ],
            [
                'shipment_number' => 'CT-2026-AIR304',
                'customer_id' => $customer2->id,
                'carrier_id' => $airCarrier2->id,
                'origin' => 'Changi Airfreight Centre',
                'dest' => 'JFK International Cargo',
                'mode' => 'AIR',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Perangkat Optik & Instrumen Presisi',
                'weight' => 1950,
                'volume' => 9.8,
                'status' => 'IN_TRANSIT',
                'is_delayed' => true,
                'delay_hours' => 6.0,
                'delay_severity' => 'LOW',
                'delay_reason' => 'Headwind jetstream routing adjustment',
                'lat' => 58.20,
                'lng' => 12.40,
                'loc_name' => 'Polar Airway Corridor (FL370)',
            ],

            // LAND FREIGHT (Asli Sistem - Biru)
            [
                'shipment_number' => 'CT-2026-LND401',
                'customer_id' => $customer1->id,
                'carrier_id' => $landCarrier->id,
                'origin' => 'Cikarang Dry Port',
                'dest' => 'Tanjung Perak Inland Terminal',
                'mode' => 'LAND',
                'trade_type' => 'EXPORT',
                'cargo_type' => 'Ekspor Konsolidasi Furnitur & Kerajinan Kayu',
                'weight' => 14500,
                'volume' => 42.0,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => -6.97,
                'lng' => 110.42,
                'loc_name' => 'Tol Trans-Jawa KM 425 (Semarang)',
            ],
            [
                'shipment_number' => 'CT-2026-LND402',
                'customer_id' => $customer1->id,
                'carrier_id' => $landCarrier->id,
                'origin' => 'Tanjung Perak Inland Terminal',
                'dest' => 'Semarang Logistics Hub',
                'mode' => 'LAND',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Distribusi Impor Bahan Baku Kimia Industri',
                'weight' => 16200,
                'volume' => 38.5,
                'status' => 'IN_TRANSIT',
                'is_delayed' => false,
                'lat' => -7.15,
                'lng' => 111.60,
                'loc_name' => 'Koridor Pantura Bojonegoro',
            ],
            [
                'shipment_number' => 'CT-2026-LND403',
                'customer_id' => $customer2->id,
                'carrier_id' => $landCarrier->id,
                'origin' => 'Port of Tanjung Priok',
                'dest' => 'Cikarang Dry Port',
                'mode' => 'LAND',
                'trade_type' => 'IMPORT',
                'cargo_type' => 'Impor Komponen Manufaktur & Robotik',
                'weight' => 11800,
                'volume' => 34.0,
                'status' => 'PICKED_UP',
                'is_delayed' => false,
                'lat' => -6.22,
                'lng' => 107.01,
                'loc_name' => 'Tol Jakarta-Cikampek KM 19',
            ],
        ];

        foreach ($shipmentsData as $item) {
            $origin = $locs[$item['origin']] ?? $locs->first();
            $dest = $locs[$item['dest']] ?? $locs->last();

            $shipment = Shipment::firstOrCreate(
                ['shipment_number' => $item['shipment_number']],
                [
                    'customer_id' => $item['customer_id'],
                    'carrier_id' => $item['carrier_id'],
                    'origin_location_id' => $origin->id,
                    'destination_location_id' => $dest->id,
                    'transport_mode' => $item['mode'],
                    'trade_type' => $item['trade_type'],
                    'cargo_type' => $item['cargo_type'],
                    'total_weight_kg' => $item['weight'],
                    'total_volume_cbm' => $item['volume'],
                    'estimated_departure' => now()->subDays(3),
                    'actual_departure' => now()->subDays(3),
                    'expected_arrival' => now()->addDays(4),
                    'estimated_arrival' => now()->addDays($item['is_delayed'] ? 5 : 4),
                    'current_status' => $item['status'],
                    'delay_threshold_hours' => 12,
                    'is_delayed' => $item['is_delayed'],
                    'delay_duration_hours' => $item['delay_hours'] ?? 0,
                    'delay_severity' => $item['delay_severity'] ?? 'NONE',
                    'delay_reason' => $item['delay_reason'] ?? null,
                    'current_latitude' => $item['lat'],
                    'current_longitude' => $item['lng'],
                    'current_location_name' => $item['loc_name'],
                    'is_simulation' => false,
                ]
            );

            if ($shipment->trackingEvents()->count() === 0) {
                TrackingEvent::create([
                    'shipment_id' => $shipment->id,
                    'location_id' => $origin->id,
                    'event_type' => 'DEPARTED_ORIGIN',
                    'status_transition' => $item['status'],
                    'location_name' => $item['loc_name'],
                    'latitude' => $item['lat'],
                    'longitude' => $item['lng'],
                    'description' => "Active global {$item['trade_type']} monitoring via {$item['mode']}.",
                    'occurred_at' => now()->subHours(6),
                ]);
            }
        }
    }
}
