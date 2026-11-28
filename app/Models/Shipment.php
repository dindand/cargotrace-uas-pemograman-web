<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_number',
        'customer_id',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'transport_mode',
        'trade_type',
        'cargo_type',
        'total_weight_kg',
        'total_volume_cbm',
        'estimated_departure',
        'actual_departure',
        'expected_arrival',
        'estimated_arrival',
        'actual_arrival',
        'current_status',
        'delay_threshold_hours',
        'is_delayed',
        'delay_duration_hours',
        'delay_severity',
        'delay_reason',
        'current_latitude',
        'current_longitude',
        'current_location_name',
        'is_simulation',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'estimated_departure' => 'datetime',
            'actual_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'actual_arrival' => 'datetime',
            'is_delayed' => 'boolean',
            'is_simulation' => 'boolean',
            'total_weight_kg' => 'decimal:2',
            'total_volume_cbm' => 'decimal:2',
            'delay_duration_hours' => 'decimal:2',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin()
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destination()
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents()
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('occurred_at', 'asc');
    }

    public function exceptions()
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
