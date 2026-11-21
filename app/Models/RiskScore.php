<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'weather_risk',
        'inflation_risk',
        'political_news_risk',
        'currency_risk',
        'total_risk_score',
        'risk_level',
        'calculation_breakdown',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'calculation_breakdown' => 'array',
            'calculated_at' => 'datetime',
            'weather_risk' => 'decimal:2',
            'inflation_risk' => 'decimal:2',
            'political_news_risk' => 'decimal:2',
            'currency_risk' => 'decimal:2',
            'total_risk_score' => 'decimal:2',
        ];
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
