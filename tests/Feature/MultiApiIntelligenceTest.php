<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Services\RiskEngineService;
use App\Services\SentimentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiApiIntelligenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_lexicon_sentiment_analysis_negative_text()
    {
        $service = app(SentimentService::class);
        $result = $service->analyze("Inflation increases while exports decrease due to war and port congestion.");

        $this->assertEquals('Negative', $result['sentiment']);
        $this->assertGreaterThan(0, $result['negative_score']);
        $this->assertContains('war', $result['matched_negative']);
    }

    public function test_lexicon_sentiment_analysis_positive_text()
    {
        $service = app(SentimentService::class);
        $result = $service->analyze("Port of Rotterdam reports stable growth, efficient turnaround, and increased profit.");

        $this->assertEquals('Positive', $result['sentiment']);
        $this->assertGreaterThan(0, $result['positive_score']);
        $this->assertContains('growth', $result['matched_positive']);
    }

    public function test_weighted_risk_model_calculation()
    {
        $riskEngine = app(RiskEngineService::class);
        $country = Country::where('code', 'ID')->first();

        // Feed test factors: Weather=40, Inflation=20, Political=50, Currency=10
        // Expected: (40*0.3) + (20*0.2) + (50*0.4) + (10*0.1) = 12 + 4 + 20 + 1 = 37.00
        $riskRecord = $riskEngine->computeRisk($country, [
            'weather_risk'   => 40.0,
            'inflation_risk' => 20.0,
            'political_risk' => 50.0,
            'currency_risk'  => 10.0,
        ]);

        $this->assertEquals(37.00, (float) $riskRecord->total_risk_score);
        $this->assertEquals('MEDIUM', $riskRecord->risk_level);
    }

    public function test_public_api_endpoints_return_valid_json()
    {
        // 1. Countries API
        $this->getJson('/api/countries')
            ->assertStatus(200)
            ->assertJsonStructure([['id', 'code', 'name', 'gdp', 'inflation_rate']]);

        // 2. Ports API
        $this->getJson('/api/ports')
            ->assertStatus(200)
            ->assertJsonStructure([['id', 'code', 'name', 'country_name', 'latitude', 'longitude']]);

        // 3. Currency API
        $this->getJson('/api/currency')
            ->assertStatus(200)
            ->assertJsonStructure(['success', 'base', 'rates']);
    }
}
