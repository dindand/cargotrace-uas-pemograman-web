<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaAndDelayRuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_on_time_shipment_is_not_delayed()
    {
        $etaService = app(EtaService::class);
        $shipment = Shipment::first();

        $baseline = Carbon::now()->addDays(5);
        $shipment->update([
            'expected_arrival'  => $baseline,
            'estimated_arrival' => $baseline->copy()->subHours(2), // 2 hours early
        ]);

        $etaService->calculateDelay($shipment);

        $this->assertFalse($shipment->fresh()->is_delayed);
        $this->assertEquals(0, $shipment->fresh()->delay_duration_hours);
        $this->assertEquals('NONE', $shipment->fresh()->delay_severity);
    }

    public function test_low_delay_severity_for_short_delay()
    {
        $etaService = app(EtaService::class);
        $shipment = Shipment::first();

        $baseline = Carbon::now()->addDays(5);
        $shipment->update([
            'expected_arrival'  => $baseline,
            'estimated_arrival' => $baseline->copy()->addHours(4), // +4 hours delay
        ]);

        $etaService->calculateDelay($shipment);

        $this->assertTrue($shipment->fresh()->is_delayed);
        $this->assertEquals(4.0, $shipment->fresh()->delay_duration_hours);
        $this->assertEquals('LOW', $shipment->fresh()->delay_severity);
    }

    public function test_medium_delay_severity_for_moderate_delay()
    {
        $etaService = app(EtaService::class);
        $shipment = Shipment::first();

        $baseline = Carbon::now()->addDays(5);
        $shipment->update([
            'expected_arrival'  => $baseline,
            'estimated_arrival' => $baseline->copy()->addHours(14), // +14 hours delay
        ]);

        $etaService->calculateDelay($shipment);

        $this->assertTrue($shipment->fresh()->is_delayed);
        $this->assertEquals(14.0, $shipment->fresh()->delay_duration_hours);
        $this->assertEquals('MEDIUM', $shipment->fresh()->delay_severity);
    }

    public function test_high_delay_severity_for_major_delay()
    {
        $etaService = app(EtaService::class);
        $shipment = Shipment::first();

        $baseline = Carbon::now()->addDays(5);
        $shipment->update([
            'expected_arrival'  => $baseline,
            'estimated_arrival' => $baseline->copy()->addHours(30), // +30 hours delay
        ]);

        $etaService->calculateDelay($shipment);

        $this->assertTrue($shipment->fresh()->is_delayed);
        $this->assertEquals(30.0, $shipment->fresh()->delay_duration_hours);
        $this->assertEquals('HIGH', $shipment->fresh()->delay_severity);
    }
}
