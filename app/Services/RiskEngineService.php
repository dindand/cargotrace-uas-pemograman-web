<?php

namespace App\Services;

use App\Models\Country;
use App\Models\RiskScore;

class RiskEngineService
{
    /**
     * Compute country risk score using the weighted multi-factor model.
     * Weights: Weather 30%, Inflation 20%, Political/News 40%, Currency 10%.
     */
    public function computeRisk(Country $country, array $factors = []): RiskScore
    {
        // 1. Weather factor (0-100) based on storm risk, wind, or provided value
        $weatherRisk = $factors['weather_risk'] ?? $this->evaluateWeatherRisk($country);

        // 2. Inflation factor (0-100) scaled from annual inflation rate
        $inflationRisk = $factors['inflation_risk'] ?? $this->evaluateInflationRisk($country->inflation_rate);

        // 3. Political/News Sentiment factor (0-100)
        $politicalRisk = $factors['political_risk'] ?? $this->evaluateNewsRisk($country->code);

        // 4. Currency Volatility factor (0-100)
        $currencyRisk = $factors['currency_risk'] ?? $this->evaluateCurrencyRisk($country->currency_code);

        // Formula: Weather (30%) + Inflation (20%) + Political News (40%) + Currency (10%)
        $totalScore = ($weatherRisk * 0.30) + ($inflationRisk * 0.20) + ($politicalRisk * 0.40) + ($currencyRisk * 0.10);
        $totalScore = round(min(100, max(0, $totalScore)), 2);

        $riskLevel = match (true) {
            $totalScore < 30.0 => 'LOW',
            $totalScore <= 60.0 => 'MEDIUM',
            default => 'HIGH',
        };

        $breakdown = [
            'weather' => [
                'score'  => $weatherRisk,
                'weight' => '30%',
                'contrib' => round($weatherRisk * 0.30, 2),
            ],
            'inflation' => [
                'score'  => $inflationRisk,
                'weight' => '20%',
                'contrib' => round($inflationRisk * 0.20, 2),
            ],
            'political_news' => [
                'score'  => $politicalRisk,
                'weight' => '40%',
                'contrib' => round($politicalRisk * 0.40, 2),
            ],
            'currency' => [
                'score'  => $currencyRisk,
                'weight' => '10%',
                'contrib' => round($currencyRisk * 0.10, 2),
            ],
        ];

        // Update country record
        $country->update([
            'risk_score' => $totalScore,
            'risk_level' => $riskLevel,
        ]);

        return RiskScore::create([
            'country_id'            => $country->id,
            'weather_risk'          => $weatherRisk,
            'inflation_risk'        => $inflationRisk,
            'political_news_risk'   => $politicalRisk,
            'currency_risk'         => $currencyRisk,
            'total_risk_score'      => $totalScore,
            'risk_level'            => $riskLevel,
            'calculation_breakdown' => $breakdown,
            'calculated_at'         => now(),
        ]);
    }

    private function evaluateWeatherRisk(Country $country): float
    {
        if ($country->weather_storm_risk === 'HIGH') return 80.0;
        if ($country->weather_storm_risk === 'MODERATE') return 45.0;
        if ($country->weather_wind && $country->weather_wind > 50) return 60.0;
        return 18.0;
    }

    private function evaluateInflationRisk(?float $rate): float
    {
        if ($rate === null) return 25.0;
        if ($rate < 2.0) return 15.0;
        if ($rate <= 5.0) return 30.0;
        if ($rate <= 10.0) return 60.0;
        return 90.0; // High inflation
    }

    private function evaluateNewsRisk(string $countryCode): float
    {
        // Default base score for country stability
        return match ($countryCode) {
            'DE', 'SG', 'AU', 'NL' => 20.0,
            'US', 'ID', 'CN'       => 35.0,
            'RU', 'UA', 'IR', 'YE' => 85.0,
            default                => 40.0,
        };
    }

    private function evaluateCurrencyRisk(?string $currencyCode): float
    {
        return match ($currencyCode) {
            'USD', 'EUR', 'SGD' => 12.0,
            'IDR', 'CNY', 'AUD' => 28.0,
            default             => 40.0,
        };
    }
}
