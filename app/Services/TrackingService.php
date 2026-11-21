<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function addTrackingEvent(Shipment $shipment, array $data, int $userId): TrackingEvent
    {
        $occurredAt = Carbon::parse($data['occurred_at'] ?? now());

        // Validate chronological order: cannot be earlier than the latest event
        $latestEvent = $shipment->trackingEvents()->latest('occurred_at')->first();
        if ($latestEvent && $occurredAt->lt(Carbon::parse($latestEvent->occurred_at))) {
            throw ValidationException::withMessages([
                'occurred_at' => 'New tracking event timestamp cannot be earlier than previous historical events.'
            ]);
        }

        $event = $shipment->trackingEvents()->create([
            'location_id'        => $data['location_id'] ?? null,
            'created_by_user_id' => $userId,
            'event_type'         => $data['event_type'],
            'status_transition'  => $data['status_transition'] ?? null,
            'location_name'      => $data['location_name'],
            'latitude'           => $data['latitude'] ?? null,
            'longitude'          => $data['longitude'] ?? null,
            'description'        => $data['description'],
            'is_exception'       => $data['is_exception'] ?? false,
            'occurred_at'        => $occurredAt,
        ]);

        // Update shipment current location
        $shipment->update([
            'current_latitude'      => $event->latitude ?? $shipment->current_latitude,
            'current_longitude'     => $event->longitude ?? $shipment->current_longitude,
            'current_location_name' => $event->location_name,
        ]);

        return $event;
    }
}
