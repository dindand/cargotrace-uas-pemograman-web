<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    /**
     * Permitted state transitions according to lifecycle guidelines.
     */
    protected array $allowedTransitions = [
        'CREATED'    => ['BOOKED', 'CANCELLED'],
        'BOOKED'     => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP'  => ['IN_TRANSIT', 'CANCELLED'],
        'IN_TRANSIT' => ['DELIVERED', 'CANCELLED'],
        'DELIVERED'  => [], // Terminal status, strictly locked
        'CANCELLED'  => [],
    ];

    public function createShipment(array $data, int $userId): Shipment
    {
        return DB::transaction(function () use ($data, $userId) {
            $shipmentNumber = 'CT-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));

            $shipment = Shipment::create(array_merge($data, [
                'shipment_number' => $shipmentNumber,
                'current_status'  => 'CREATED',
                'is_delayed'      => false,
            ]));

            AuditLog::create([
                'user_id'     => $userId,
                'action'      => 'SHIPMENT_CREATED',
                'entity_type' => Shipment::class,
                'entity_id'   => $shipment->id,
                'new_values'  => $shipment->toArray(),
                'ip_address'  => request()->ip(),
                'user_agent'  => request()->userAgent(),
            ]);

            return $shipment;
        });
    }

    public function transitionStatus(Shipment $shipment, string $newStatus, int $userId, ?string $reason = null): Shipment
    {
        $currentStatus = $shipment->current_status;

        // Terminal status check
        if ($currentStatus === 'DELIVERED') {
            throw ValidationException::withMessages([
                'status' => 'Terminal status DELIVERED cannot transition back without administrative override.'
            ]);
        }

        if (!isset($this->allowedTransitions[$currentStatus]) || !in_array($newStatus, $this->allowedTransitions[$currentStatus])) {
            throw ValidationException::withMessages([
                'status' => "Invalid status transition from [{$currentStatus}] to [{$newStatus}]."
            ]);
        }

        $oldValues = $shipment->toArray();

        $updateData = ['current_status' => $newStatus];
        if ($newStatus === 'DELIVERED') {
            $updateData['actual_arrival'] = now();
        } elseif ($newStatus === 'IN_TRANSIT' && !$shipment->actual_departure) {
            $updateData['actual_departure'] = now();
        }

        $shipment->update($updateData);

        AuditLog::create([
            'user_id'     => $userId,
            'action'      => 'STATUS_TRANSITION',
            'entity_type' => Shipment::class,
            'entity_id'   => $shipment->id,
            'old_values'  => $oldValues,
            'new_values'  => $shipment->fresh()->toArray(),
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
        ]);

        return $shipment;
    }
}
