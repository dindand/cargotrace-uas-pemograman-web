<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function logException(Shipment $shipment, array $data, int $userId): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $userId) {
            $exception = $shipment->exceptions()->create([
                'exception_type' => $data['exception_type'],
                'severity'       => $data['severity'] ?? 'MEDIUM',
                'status'         => 'OPEN',
                'description'    => $data['description'],
                'detected_at'    => $data['detected_at'] ?? now(),
            ]);

            // Add corresponding tracking event
            $shipment->trackingEvents()->create([
                'location_id'        => $data['location_id'] ?? null,
                'created_by_user_id' => $userId,
                'event_type'         => 'EXCEPTION_' . $data['exception_type'],
                'location_name'      => $data['location_name'] ?? ($shipment->current_location_name ?? 'In Transit Location'),
                'latitude'           => $data['latitude'] ?? $shipment->current_latitude,
                'longitude'          => $data['longitude'] ?? $shipment->current_longitude,
                'description'        => "[EXCEPTION: {$data['exception_type']}] " . $data['description'],
                'is_exception'       => true,
                'occurred_at'        => now(),
            ]);

            // Dispatch notification to shipment customer
            Notification::create([
                'user_id'     => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title'       => "Shipment Alert: {$data['exception_type']}",
                'message'     => "Exception reported on shipment {$shipment->shipment_number}: {$data['description']}",
                'type'        => $data['severity'] === 'HIGH' ? 'DANGER' : 'WARNING',
            ]);

            return $exception;
        });
    }

    public function resolveException(ShipmentException $exception, int $userId, string $notes): ShipmentException
    {
        $exception->update([
            'status'              => 'RESOLVED',
            'resolved_at'         => now(),
            'resolved_by_user_id' => $userId,
            'resolution_notes'    => $notes,
        ]);

        Notification::create([
            'user_id'     => $exception->shipment->customer_id,
            'shipment_id' => $exception->shipment_id,
            'title'       => "Exception Resolved: {$exception->exception_type}",
            'message'     => "Incident on shipment {$exception->shipment->shipment_number} has been resolved: {$notes}",
            'type'        => 'SUCCESS',
        ]);

        return $exception;
    }
}
