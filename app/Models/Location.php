<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'city',
        'country',
        'country_code',
        'type',
        'latitude',
        'longitude',
        'timezone',
    ];

    public function outboundShipments()
    {
        return $this->hasMany(Shipment::class, 'origin_location_id');
    }

    public function inboundShipments()
    {
        return $this->hasMany(Shipment::class, 'destination_location_id');
    }

    public function trackingEvents()
    {
        return $this->hasMany(TrackingEvent::class);
    }
}
