<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Country;
use App\Models\Location;
use App\Models\NegativeWord;
use App\Models\NewsArticle;
use App\Models\Notification;
use App\Models\Port;
use App\Models\PositiveWord;
use App\Models\RiskScore;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Models\Watchlist;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. USERS & ROLES
        $admin = User::create([
            'name'         => 'Chief Operations Officer',
            'email'        => 'admin@cargotrace.com',
            'password'     => Hash::make('password'),
            'role'         => 'admin',
            'company_name' => 'CargoTrace Global HQ',
            'phone'        => '+62 21 555-0199',
        ]);

        $staff = User::create([
            'name'         => 'Logistics Dispatcher',
            'email'        => 'staff@cargotrace.com',
            'password'     => Hash::make('password'),
            'role'         => 'staff',
            'company_name' => 'CargoTrace Maritime Command',
            'phone'        => '+62 21 555-0188',
        ]);

        $customer = User::create([
            'name'         => 'Global Importir Nusantara',
            'email'        => 'customer@cargotrace.com',
            'password'     => Hash::make('password'),
            'role'         => 'customer',
            'company_name' => 'PT Nusantara Trading Corp',
            'phone'        => '+62 811 8899 001',
        ]);

        $customer2 = User::create([
            'name'         => 'AeroTech Electronics Europe',
            'email'        => 'aerotech@client.com',
            'password'     => Hash::make('password'),
            'role'         => 'customer',
            'company_name' => 'AeroTech AG (Germany)',
            'phone'        => '+49 30 901820',
        ]);

        // 2. CARRIERS
        $maersk = Carrier::create([
            'code'           => 'MAERSK',
            'name'           => 'Maersk Sealand Global',
            'transport_mode' => 'SEA',
            'contact_email'  => 'dispatch@maersk.com',
            'website'        => 'https://www.maersk.com',
            'is_active'      => true,
        ]);

        $evergreen = Carrier::create([
            'code'           => 'EVERGREEN',
            'name'           => 'Evergreen Marine Line',
            'transport_mode' => 'SEA',
            'contact_email'  => 'cargo@evergreen-marine.com',
            'website'        => 'https://www.evergreen-marine.com',
            'is_active'      => true,
        ]);

        $cathay = Carrier::create([
            'code'           => 'CATHAY_CARGO',
            'name'           => 'Cathay Pacific Cargo Airways',
            'transport_mode' => 'AIR',
            'contact_email'  => 'freight@cathaycargo.com',
            'website'        => 'https://www.cathaycargo.com',
            'is_active'      => true,
        ]);

        $dhl = Carrier::create([
            'code'           => 'DHL_AIR',
            'name'           => 'DHL Aviation Worldwide',
            'transport_mode' => 'AIR',
            'contact_email'  => 'aviation@dhl.com',
            'website'        => 'https://www.dhl.com',
            'is_active'      => true,
        ]);

        $scaniaTruck = Carrier::create([
            'code'           => 'TRANS_JAVA_EXPRESS',
            'name'           => 'Nusantara Land Freight Logistics',
            'transport_mode' => 'LAND',
            'contact_email'  => 'fleet@nusantaraland.id',
            'website'        => 'https://nusantaraland.id',
            'is_active'      => true,
        ]);

        // 3. LOCATIONS (PORTS, AIRPORTS, HUBS)
        $locPriok = Location::create([
            'code'         => 'IDJKT',
            'name'         => 'Port of Tanjung Priok',
            'city'         => 'Jakarta',
            'country'      => 'Indonesia',
            'country_code' => 'ID',
            'type'         => 'PORT',
            'latitude'     => -6.1017000,
            'longitude'    => 106.8833000,
            'timezone'     => 'Asia/Jakarta',
        ]);

        $locSingapore = Location::create([
            'code'         => 'SGSIN',
            'name'         => 'Port of Singapore (PSA)',
            'city'         => 'Singapore',
            'country'      => 'Singapore',
            'country_code' => 'SG',
            'type'         => 'PORT',
            'latitude'     => 1.2644000,
            'longitude'    => 103.8400000,
            'timezone'     => 'Asia/Singapore',
        ]);

        $locRotterdam = Location::create([
            'code'         => 'NLRTM',
            'name'         => 'Port of Rotterdam',
            'city'         => 'Rotterdam',
            'country'      => 'Netherlands',
            'country_code' => 'NL',
            'type'         => 'PORT',
            'latitude'     => 51.9244000,
            'longitude'    => 4.4777000,
            'timezone'     => 'Europe/Amsterdam',
        ]);

        $locShanghai = Location::create([
            'code'         => 'CNSHA',
            'name'         => 'Port of Shanghai (Yangshan Deep-Water)',
            'city'         => 'Shanghai',
            'country'      => 'China',
            'country_code' => 'CN',
            'type'         => 'PORT',
            'latitude'     => 30.6280000,
            'longitude'    => 122.0640000,
            'timezone'     => 'Asia/Shanghai',
        ]);

        $locLA = Location::create([
            'code'         => 'USLAX',
            'name'         => 'Port of Los Angeles',
            'city'         => 'Los Angeles',
            'country'      => 'United States',
            'country_code' => 'US',
            'type'         => 'PORT',
            'latitude'     => 33.7432000,
            'longitude'    => -118.2673000,
            'timezone'     => 'America/Los_Angeles',
        ]);

        $locSydney = Location::create([
            'code'         => 'AUSYD',
            'name'         => 'Port Botany (Sydney)',
            'city'         => 'Sydney',
            'country'      => 'Australia',
            'country_code' => 'AU',
            'type'         => 'PORT',
            'latitude'     => -33.9712000,
            'longitude'    => 151.2183000,
            'timezone'     => 'Australia/Sydney',
        ]);

        $locCengkareng = Location::create([
            'code'         => 'IDCGK',
            'name'         => 'Soekarno-Hatta Cargo Hub',
            'city'         => 'Tangerang',
            'country'      => 'Indonesia',
            'country_code' => 'ID',
            'type'         => 'AIRPORT',
            'latitude'     => -6.1256000,
            'longitude'    => 106.6559000,
            'timezone'     => 'Asia/Jakarta',
        ]);

        $locFrankfurt = Location::create([
            'code'         => 'DEFRA',
            'name'         => 'Frankfurt CargoCity South',
            'city'         => 'Frankfurt',
            'country'      => 'Germany',
            'country_code' => 'DE',
            'type'         => 'AIRPORT',
            'latitude'     => 50.0379000,
            'longitude'    => 8.5622000,
            'timezone'     => 'Europe/Berlin',
        ]);

        $locSurabaya = Location::create([
            'code'         => 'IDSUB',
            'name'         => 'Tanjung Perak Inland Terminal',
            'city'         => 'Surabaya',
            'country'      => 'Indonesia',
            'country_code' => 'ID',
            'type'         => 'WAREHOUSE',
            'latitude'     => -7.1993000,
            'longitude'    => 112.7335000,
            'timezone'     => 'Asia/Jakarta',
        ]);

        // 4. COUNTRIES DATA (WORLD BANK + REST COUNTRIES METRICS)
        $countriesData = [
            [
                'code' => 'ID', 'code_alpha3' => 'IDN', 'name' => 'Indonesia', 'region' => 'Southeast Asia',
                'capital' => 'Jakarta', 'currency_code' => 'IDR', 'currency_name' => 'Indonesian Rupiah',
                'population' => 275500000, 'gdp' => 1371000000000.0, 'inflation_rate' => 2.61,
                'export_value' => 258820000000.0, 'import_value' => 221890000000.0,
                'risk_score' => 24.50, 'risk_level' => 'LOW', 'weather_temp' => 28.5,
                'weather_condition' => 'Tropical Rain Shower', 'weather_wind' => 12.4, 'weather_rain' => 4.2, 'weather_storm_risk' => 'LOW',
            ],
            [
                'code' => 'SG', 'code_alpha3' => 'SGP', 'name' => 'Singapore', 'region' => 'Southeast Asia',
                'capital' => 'Singapore', 'currency_code' => 'SGD', 'currency_name' => 'Singapore Dollar',
                'population' => 5920000, 'gdp' => 501430000000.0, 'inflation_rate' => 2.40,
                'export_value' => 476000000000.0, 'import_value' => 422000000000.0,
                'risk_score' => 14.20, 'risk_level' => 'LOW', 'weather_temp' => 29.0,
                'weather_condition' => 'Partly Cloudy', 'weather_wind' => 9.2, 'weather_rain' => 0.5, 'weather_storm_risk' => 'LOW',
            ],
            [
                'code' => 'NL', 'code_alpha3' => 'NLD', 'name' => 'Netherlands', 'region' => 'Europe',
                'capital' => 'Amsterdam', 'currency_code' => 'EUR', 'currency_name' => 'Euro',
                'population' => 17800000, 'gdp' => 1118000000000.0, 'inflation_rate' => 2.70,
                'export_value' => 865000000000.0, 'import_value' => 780000000000.0,
                'risk_score' => 18.00, 'risk_level' => 'LOW', 'weather_temp' => 12.0,
                'weather_condition' => 'Overcast & North Sea Winds', 'weather_wind' => 28.6, 'weather_rain' => 2.0, 'weather_storm_risk' => 'MODERATE',
            ],
            [
                'code' => 'CN', 'code_alpha3' => 'CHN', 'name' => 'China', 'region' => 'East Asia',
                'capital' => 'Beijing', 'currency_code' => 'CNY', 'currency_name' => 'Chinese Yuan',
                'population' => 1410000000, 'gdp' => 17790000000000.0, 'inflation_rate' => 0.40,
                'export_value' => 3380000000000.0, 'import_value' => 2560000000000.0,
                'risk_score' => 38.80, 'risk_level' => 'MEDIUM', 'weather_temp' => 19.5,
                'weather_condition' => 'Clear Coastal Breeze', 'weather_wind' => 14.0, 'weather_rain' => 0.0, 'weather_storm_risk' => 'LOW',
            ],
            [
                'code' => 'DE', 'code_alpha3' => 'DEU', 'name' => 'Germany', 'region' => 'Europe',
                'capital' => 'Berlin', 'currency_code' => 'EUR', 'currency_name' => 'Euro',
                'population' => 84400000, 'gdp' => 4456000000000.0, 'inflation_rate' => 2.20,
                'export_value' => 1650000000000.0, 'import_value' => 1460000000000.0,
                'risk_score' => 21.40, 'risk_level' => 'LOW', 'weather_temp' => 11.2,
                'weather_condition' => 'Light Drizzle', 'weather_wind' => 16.5, 'weather_rain' => 1.2, 'weather_storm_risk' => 'LOW',
            ],
            [
                'code' => 'US', 'code_alpha3' => 'USA', 'name' => 'United States', 'region' => 'North America',
                'capital' => 'Washington, D.C.', 'currency_code' => 'USD', 'currency_name' => 'US Dollar',
                'population' => 333300000, 'gdp' => 27360000000000.0, 'inflation_rate' => 2.90,
                'export_value' => 2019000000000.0, 'import_value' => 3080000000000.0,
                'risk_score' => 28.60, 'risk_level' => 'LOW', 'weather_temp' => 22.0,
                'weather_condition' => 'Sunny Coastal', 'weather_wind' => 11.0, 'weather_rain' => 0.0, 'weather_storm_risk' => 'LOW',
            ],
            [
                'code' => 'AU', 'code_alpha3' => 'AUS', 'name' => 'Australia', 'region' => 'Oceania',
                'capital' => 'Canberra', 'currency_code' => 'AUD', 'currency_name' => 'Australian Dollar',
                'population' => 26600000, 'gdp' => 1723000000000.0, 'inflation_rate' => 3.80,
                'export_value' => 370000000000.0, 'import_value' => 300000000000.0,
                'risk_score' => 22.10, 'risk_level' => 'LOW', 'weather_temp' => 23.4,
                'weather_condition' => 'Clear Sky', 'weather_wind' => 18.2, 'weather_rain' => 0.0, 'weather_storm_risk' => 'LOW',
            ],
        ];

        foreach ($countriesData as $c) {
            $country = Country::create(array_merge($c, ['last_synced_at' => now()]));

            // Add initial risk score record
            RiskScore::create([
                'country_id'            => $country->id,
                'weather_risk'          => 20.0,
                'inflation_risk'        => $country->inflation_rate * 8.0,
                'political_news_risk'   => $country->risk_score * 0.9,
                'currency_risk'         => 15.0,
                'total_risk_score'      => $country->risk_score,
                'risk_level'            => $country->risk_level,
                'calculation_breakdown' => [
                    'weather'        => ['score' => 20.0, 'weight' => '30%'],
                    'inflation'      => ['score' => $country->inflation_rate * 8.0, 'weight' => '20%'],
                    'political_news' => ['score' => $country->risk_score * 0.9, 'weight' => '40%'],
                    'currency'       => ['score' => 15.0, 'weight' => '10%'],
                ],
                'calculated_at'         => now(),
            ]);
        }

        // 5. PORTS DATA (WORLD PORT INDEX METADATA)
        $portsData = [
            ['code' => 'IDJKT', 'name' => 'Tanjung Priok Container Terminal', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'city' => 'Jakarta', 'latitude' => -6.1017, 'longitude' => 106.8833, 'water_depth' => 14.5, 'harbor_size' => 'Very Large', 'port_congestion_level' => 'MODERATE', 'weather_temp' => 28.0, 'weather_condition' => 'Tropical Rain', 'wave_height' => 0.8],
            ['code' => 'SGSIN', 'name' => 'PSA Singapore Jurong Island Hub', 'country_code' => 'SG', 'country_name' => 'Singapore', 'city' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8400, 'water_depth' => 18.0, 'harbor_size' => 'Very Large', 'port_congestion_level' => 'LOW', 'weather_temp' => 29.2, 'weather_condition' => 'Clear', 'wave_height' => 0.4],
            ['code' => 'NLRTM', 'name' => 'Port of Rotterdam Maasvlakte 2', 'country_code' => 'NL', 'country_name' => 'Netherlands', 'city' => 'Rotterdam', 'latitude' => 51.9244, 'longitude' => 4.4777, 'water_depth' => 20.0, 'harbor_size' => 'Very Large', 'port_congestion_level' => 'LOW', 'weather_temp' => 11.8, 'weather_condition' => 'Breezy', 'wave_height' => 1.6],
            ['code' => 'CNSHA', 'name' => 'Shanghai Port Yangshan Phase IV', 'country_code' => 'CN', 'country_name' => 'China', 'city' => 'Shanghai', 'latitude' => 30.6280, 'longitude' => 122.0640, 'water_depth' => 16.5, 'harbor_size' => 'Very Large', 'port_congestion_level' => 'HIGH', 'weather_temp' => 20.0, 'weather_condition' => 'Fair', 'wave_height' => 1.1],
            ['code' => 'USLAX', 'name' => 'Los Angeles APM Pier 400', 'country_code' => 'US', 'country_name' => 'United States', 'city' => 'Los Angeles', 'latitude' => 33.7432, 'longitude' => -118.2673, 'water_depth' => 16.0, 'harbor_size' => 'Large', 'port_congestion_level' => 'MODERATE', 'weather_temp' => 21.5, 'weather_condition' => 'Sunny', 'wave_height' => 0.9],
            ['code' => 'AUSYD', 'name' => 'Port Botany Sydney Terminal', 'country_code' => 'AU', 'country_name' => 'Australia', 'city' => 'Sydney', 'latitude' => -33.9712, 'longitude' => 151.2183, 'water_depth' => 15.0, 'harbor_size' => 'Large', 'port_congestion_level' => 'LOW', 'weather_temp' => 22.8, 'weather_condition' => 'Partly Cloudy', 'wave_height' => 1.4],
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg Waltershof', 'country_code' => 'DE', 'country_name' => 'Germany', 'city' => 'Hamburg', 'latitude' => 53.5320, 'longitude' => 9.9410, 'water_depth' => 15.1, 'harbor_size' => 'Very Large', 'port_congestion_level' => 'LOW', 'weather_temp' => 10.5, 'weather_condition' => 'Overcast', 'wave_height' => 0.7],
        ];

        foreach ($portsData as $p) {
            Port::create($p);
        }

        // 6. LEXICON DICTIONARY WORDS (DOCUMENT 2 PAGE 7)
        $posWords = ['growth', 'increase', 'profit', 'stable', 'improve', 'boom', 'recovery', 'efficient', 'surplus', 'peace', 'expanded', 'boosted', 'secured'];
        foreach ($posWords as $w) {
            PositiveWord::create(['word' => $w, 'weight' => 1]);
        }

        $negWords = ['war', 'crisis', 'inflation', 'delay', 'disaster', 'strike', 'conflict', 'congestion', 'damaged', 'piracy', 'sanction', 'blockade', 'storm', 'tariff'];
        foreach ($negWords as $w) {
            NegativeWord::create(['word' => $w, 'weight' => 1]);
        }

        // 7. NEWS ARTICLES WITH SENTIMENT
        NewsArticle::create([
            'title'           => 'Red Sea shipping routes face renewed delays amid regional geopolitical tensions',
            'source'          => 'Maritime Executive Global',
            'url'             => 'https://maritime-executive.com',
            'published_at'    => Carbon::now()->subHours(4),
            'category'        => 'shipping',
            'country_code'    => 'YE',
            'content_preview' => 'Commercial vessels divert around Cape of Good Hope, adding 10-14 days transit time and raising container freight rates.',
            'positive_score'  => 0,
            'negative_score'  => 3,
            'sentiment'       => 'Negative',
            'matched_positive_words' => [],
            'matched_negative_words' => ['delay', 'war', 'crisis'],
        ]);

        NewsArticle::create([
            'title'           => 'Port of Rotterdam reports stable growth in automated container turnaround efficiency',
            'source'          => 'Port Technology International',
            'url'             => 'https://porttechnology.org',
            'published_at'    => Carbon::now()->subHours(12),
            'category'        => 'logistics',
            'country_code'    => 'NL',
            'content_preview' => 'Autonomous electric straddle carriers deliver improved yard throughput, ensuring zero berthing queue times.',
            'positive_score'  => 3,
            'negative_score'  => 0,
            'sentiment'       => 'Positive',
            'matched_positive_words' => ['stable', 'growth', 'efficient'],
            'matched_negative_words' => [],
        ]);

        NewsArticle::create([
            'title'           => 'Severe monsoon weather triggers temporary berthing holds across Malacca Strait',
            'source'          => 'Singapore Shipping Gazette',
            'url'             => 'https://shippinggazette.com',
            'published_at'    => Carbon::now()->subHours(18),
            'category'        => 'logistics',
            'country_code'    => 'SG',
            'content_preview' => 'Tropical storm squall creates high wave surges, requiring vessel slow-steaming protocol between Singapore and Sunda Strait.',
            'positive_score'  => 0,
            'negative_score'  => 2,
            'sentiment'       => 'Negative',
            'matched_positive_words' => [],
            'matched_negative_words' => ['storm', 'delay'],
        ]);

        // 8. REALISTIC SHIPMENTS (MULTIMODAL: SEA, AIR, LAND)
        // Shipment 1: Ocean Freight - Southeast Asia to Europe (Rotterdam) [IN_TRANSIT & DELAYED by Weather]
        $shipment1 = Shipment::create([
            'shipment_number'         => 'CT-2026-881921',
            'customer_id'             => $customer->id,
            'carrier_id'              => $maersk->id,
            'origin_location_id'      => $locPriok->id,
            'destination_location_id' => $locRotterdam->id,
            'transport_mode'          => 'SEA',
            'cargo_type'              => 'Consumer Electronics & Solar Panels',
            'total_weight_kg'         => 18500.00,
            'total_volume_cbm'        => 68.40,
            'estimated_departure'     => Carbon::now()->subDays(6),
            'actual_departure'        => Carbon::now()->subDays(6),
            'expected_arrival'        => Carbon::now()->addDays(8), // Baseline deadline
            'estimated_arrival'       => Carbon::now()->addDays(9)->addHours(8), // +32 hours delayed!
            'current_status'          => 'IN_TRANSIT',
            'delay_threshold_hours'   => 12,
            'is_delayed'              => true,
            'delay_duration_hours'    => 32.00,
            'delay_severity'          => 'HIGH',
            'delay_reason'            => 'Rough seas in Indian Ocean and monsoon weather slow steaming.',
            'current_latitude'        => 5.9520,
            'current_longitude'       => 80.5400, // Approaching Sri Lanka waypoint
            'current_location_name'   => 'Indian Ocean - South of Sri Lanka Corridor',
            'is_simulation'           => false,
            'notes'                   => 'Critical high-priority container shipment. Client subscribed to VIP alerts.',
        ]);

        ShipmentItem::create([
            'shipment_id'        => $shipment1->id,
            'item_name'          => 'High-Efficiency Monocrystalline Solar Cells',
            'sku'                => 'SOL-450W-N3',
            'quantity'           => 1200,
            'weight_kg'          => 12400.00,
            'declared_value_usd' => 145000.00,
            'hs_code'            => '8541.43.00',
        ]);

        ShipmentItem::create([
            'shipment_id'        => $shipment1->id,
            'item_name'          => 'Lithium Iron Battery Storage Modules',
            'sku'                => 'BATT-LFP-10KWH',
            'quantity'           => 150,
            'weight_kg'          => 6100.00,
            'declared_value_usd' => 88000.00,
            'hs_code'            => '8507.60.00',
        ]);

        // Tracking timeline for Shipment 1
        TrackingEvent::create([
            'shipment_id'        => $shipment1->id,
            'location_id'        => $locPriok->id,
            'created_by_user_id' => $staff->id,
            'event_type'         => 'DEPARTURE',
            'status_transition'  => 'PICKED_UP -> IN_TRANSIT',
            'location_name'      => 'Tanjung Priok Berth 104',
            'latitude'           => -6.1017,
            'longitude'          => 106.8833,
            'description'        => 'Vessel Maersk Mc-Kinney departed berth on schedule. Cleared customs.',
            'is_exception'       => false,
            'occurred_at'        => Carbon::now()->subDays(6),
        ]);

        TrackingEvent::create([
            'shipment_id'        => $shipment1->id,
            'location_id'        => $locSingapore->id,
            'created_by_user_id' => $staff->id,
            'event_type'         => 'IN_TRANSIT_CHECKPOINT',
            'location_name'      => 'Singapore Outer Port Limits',
            'latitude'           => 1.2644,
            'longitude'          => 103.8400,
            'description'        => 'Transit clearance complete. Bunkering and crew change executed.',
            'is_exception'       => false,
            'occurred_at'        => Carbon::now()->subDays(4),
        ]);

        TrackingEvent::create([
            'shipment_id'        => $shipment1->id,
            'created_by_user_id' => $staff->id,
            'event_type'         => 'EXCEPTION_WEATHER_DELAY',
            'location_name'      => 'Indian Ocean Waypoint 2B',
            'latitude'           => 5.9520,
            'longitude'          => 80.5400,
            'description'        => 'Tropical squall caused 4.2m sea swell. Master reduced speed from 21 to 14 knots.',
            'is_exception'       => true,
            'occurred_at'        => Carbon::now()->subHours(14),
        ]);

        ShipmentException::create([
            'shipment_id'    => $shipment1->id,
            'exception_type' => 'WEATHER_DELAY',
            'severity'       => 'HIGH',
            'status'         => 'OPEN',
            'description'    => 'Adverse sea conditions south of Sri Lanka resulting in +32h ETA delay.',
            'detected_at'    => Carbon::now()->subHours(14),
        ]);

        // Shipment 2: Air Cargo - Frankfurt to Jakarta (Electronics) [IN_TRANSIT on Schedule]
        $shipment2 = Shipment::create([
            'shipment_number'         => 'CT-2026-440182',
            'customer_id'             => $customer->id,
            'carrier_id'              => $dhl->id,
            'origin_location_id'      => $locFrankfurt->id,
            'destination_location_id' => $locCengkareng->id,
            'transport_mode'          => 'AIR',
            'cargo_type'              => 'Medical Diagnostic Equipment',
            'total_weight_kg'         => 3420.00,
            'total_volume_cbm'        => 14.20,
            'estimated_departure'     => Carbon::now()->subHours(18),
            'actual_departure'        => Carbon::now()->subHours(18),
            'expected_arrival'        => Carbon::now()->addHours(14),
            'estimated_arrival'       => Carbon::now()->addHours(14),
            'current_status'          => 'IN_TRANSIT',
            'delay_threshold_hours'   => 6,
            'is_delayed'              => false,
            'delay_duration_hours'    => 0,
            'delay_severity'          => 'NONE',
            'current_latitude'        => 25.276987,
            'current_longitude'       => 55.296249, // Flying over Dubai air corridor
            'current_location_name'   => 'Middle East Airspace Transit Corridor',
            'is_simulation'           => false,
        ]);

        ShipmentItem::create([
            'shipment_id'        => $shipment2->id,
            'item_name'          => 'Automated Hematology Analyzer Units',
            'sku'                => 'MED-HEMA-X9',
            'quantity'           => 18,
            'weight_kg'          => 3420.00,
            'declared_value_usd' => 310000.00,
            'hs_code'            => '9027.80.00',
        ]);

        TrackingEvent::create([
            'shipment_id'        => $shipment2->id,
            'location_id'        => $locFrankfurt->id,
            'created_by_user_id' => $staff->id,
            'event_type'         => 'DEPARTURE',
            'location_name'      => 'Frankfurt CargoCity South Gate B',
            'latitude'           => 50.0379,
            'longitude'          => 8.5622,
            'description'        => 'Cargo loaded onto Boeing 777-200F. Wheels up Frankfurt.',
            'is_exception'       => false,
            'occurred_at'        => Carbon::now()->subHours(18),
        ]);

        // Shipment 3: Land Cargo (Trucking) - Tanjung Priok to Tanjung Perak Surabaya [PICKED_UP]
        $shipment3 = Shipment::create([
            'shipment_number'         => 'CT-2026-119302',
            'customer_id'             => $customer->id,
            'carrier_id'              => $scaniaTruck->id,
            'origin_location_id'      => $locPriok->id,
            'destination_location_id' => $locSurabaya->id,
            'transport_mode'          => 'LAND',
            'cargo_type'              => 'Textiles & Garment Raw Materials',
            'total_weight_kg'         => 8200.00,
            'total_volume_cbm'        => 32.00,
            'estimated_departure'     => Carbon::now()->subHours(5),
            'actual_departure'        => Carbon::now()->subHours(5),
            'expected_arrival'        => Carbon::now()->addHours(15),
            'estimated_arrival'       => Carbon::now()->addHours(15),
            'current_status'          => 'PICKED_UP',
            'delay_threshold_hours'   => 6,
            'is_delayed'              => false,
            'current_latitude'        => -6.9175,
            'current_longitude'       => 107.6191, // Trans-Java near Bandung
            'current_location_name'   => 'Trans-Java Tollway KM 142 Rest Area',
            'is_simulation'           => false,
        ]);

        // Shipment 4: SIMULATION DEMO SHIPMENT (Shanghai to Port of Los Angeles) [Ocean Freight]
        $shipmentSim = Shipment::create([
            'shipment_number'         => 'CT-SIM-990011',
            'customer_id'             => $customer2->id,
            'carrier_id'              => $evergreen->id,
            'origin_location_id'      => $locShanghai->id,
            'destination_location_id' => $locLA->id,
            'transport_mode'          => 'SEA',
            'cargo_type'              => 'Automotive Lithium Battery Packs (Demo Case)',
            'total_weight_kg'         => 24000.00,
            'total_volume_cbm'        => 74.00,
            'estimated_departure'     => Carbon::now()->subDays(4),
            'actual_departure'        => Carbon::now()->subDays(4),
            'expected_arrival'        => Carbon::now()->addDays(6),
            'estimated_arrival'       => Carbon::now()->addDays(6)->addHours(18), // +18h delay
            'current_status'          => 'IN_TRANSIT',
            'delay_threshold_hours'   => 18,
            'is_delayed'              => true,
            'delay_duration_hours'    => 18.00,
            'delay_severity'          => 'MEDIUM',
            'delay_reason'            => 'Port congestion alert at destination berths.',
            'current_latitude'        => 32.8420,
            'current_longitude'       => 165.2300, // Mid Pacific
            'current_location_name'   => 'North Pacific Circle Maritime Route',
            'is_simulation'           => true, // Explicit simulation flag for testing!
            'notes'                   => 'DEMO SIMULATION CASE for lecturer interview and automated stress testing.',
        ]);

        TrackingEvent::create([
            'shipment_id'        => $shipmentSim->id,
            'location_id'        => $locShanghai->id,
            'created_by_user_id' => $admin->id,
            'event_type'         => 'DEPARTURE',
            'location_name'      => 'Yangshan Deep-Water Terminal Berth 3',
            'latitude'           => 30.6280,
            'longitude'          => 122.0640,
            'description'        => 'Container loaded onto vessel Evergreen Ever Ace. Dispatched on Pacific route.',
            'is_exception'       => false,
            'occurred_at'        => Carbon::now()->subDays(4),
        ]);

        TrackingEvent::create([
            'shipment_id'        => $shipmentSim->id,
            'created_by_user_id' => $admin->id,
            'event_type'         => 'EXCEPTION_PORT_CONGESTION',
            'location_name'      => 'Pacific Circle Point Alpha',
            'latitude'           => 32.8420,
            'longitude'          => 165.2300,
            'description'        => 'Port congestion advisory issued for Los Angeles Harbor. Berthing queue expected +18h.',
            'is_exception'       => true,
            'occurred_at'        => Carbon::now()->subHours(8),
        ]);

        ShipmentException::create([
            'shipment_id'    => $shipmentSim->id,
            'exception_type' => 'PORT_CONGESTION',
            'severity'       => 'MEDIUM',
            'status'         => 'OPEN',
            'description'    => 'Destination terminal experiencing vessel backlog. ETA adjusted +18h.',
            'detected_at'    => Carbon::now()->subHours(8),
        ]);

        // Notifications
        Notification::create([
            'user_id'     => $customer->id,
            'shipment_id' => $shipment1->id,
            'title'       => 'Weather Exception: High Swell in Indian Ocean',
            'message'     => 'Shipment CT-2026-881921 ETA delayed by 32 hours due to monsoon weather.',
            'type'        => 'DANGER',
            'is_read'     => false,
        ]);

        Notification::create([
            'user_id'     => $customer->id,
            'shipment_id' => $shipment2->id,
            'title'       => 'Air Cargo In-Flight: Middle East Transit',
            'message'     => 'Shipment CT-2026-440182 is on schedule, cruising at 36,000 ft.',
            'type'        => 'INFO',
            'is_read'     => true,
            'read_at'     => Carbon::now()->subHours(2),
        ]);

        // Watchlist for customer
        $idCountry = Country::where('code', 'ID')->first();
        $nlCountry = Country::where('code', 'NL')->first();
        if ($idCountry) {
            Watchlist::create(['user_id' => $customer->id, 'country_id' => $idCountry->id, 'alert_priority' => 'HIGH', 'notes' => 'Primary export hub']);
        }
        if ($nlCountry) {
            Watchlist::create(['user_id' => $customer->id, 'country_id' => $nlCountry->id, 'alert_priority' => 'HIGH', 'notes' => 'European distribution gateway']);
        }

        $this->call(GlobalPortsSeeder::class);
    }
}
