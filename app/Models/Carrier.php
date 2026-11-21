<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'transport_mode',
        'contact_email',
        'phone',
        'website',
        'is_active',
    ];

    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }
}
