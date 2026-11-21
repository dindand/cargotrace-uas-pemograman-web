<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'code_alpha3',
        'name',
        'region',
        'capital',
        'currency_code',
        'currency_name',
        'population',
        'gdp',
        'inflation_rate',
        'export_value',
        'import_value',
        'risk_score',
        'risk_level',
        'weather_temp',
        'weather_condition',
        'weather_wind',
        'weather_rain',
        'weather_storm_risk',
        'last_synced_at',
    ];

    public function riskScores()
    {
        return $this->hasMany(RiskScore::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function latestRiskScore()
    {
        return $this->hasOne(RiskScore::class)->latestOfMany();
    }
}
