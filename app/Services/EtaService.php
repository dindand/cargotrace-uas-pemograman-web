<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    /**
     * Calculate and update delay parameters based on expected vs estimated arrival.
     */
    public function calculateDelay(Shipment $shipment, ?Carbon $newEstimatedArrival = null): Shipment
    {
        if ($newEstimatedArrival) {
            $shipment->estimated_arrival = $newEstimatedArrival;
        }

        $expected = Carbon::parse($shipment->expected_arrival);
        $estimated = Carbon::parse($shipment->estimated_arrival);

        // Difference in minutes (positive if estimated is later than expected)
        $diffMinutes = $expected->diffInMinutes($estimated, false);

        if ($diffMinutes > 0) {
            $delayHours = round($diffMinutes / 60, 2);
            $shipment->is_delayed = true;
            $shipment->delay_duration_hours = $delayHours;

            // Severity rules
            if ($delayHours <= 6) {
                $shipment->delay_severity = 'LOW';
            } elseif ($delayHours <= 24) {
                $shipment->delay_severity = 'MEDIUM';
            } else {
                $shipment->delay_severity = 'HIGH';
            }

            if (!$shipment->delay_reason) {
                $shipment->delay_reason = "ETA exceeds expected delivery schedule by {$delayHours} hours.";
            }
        } else {
            $shipment->is_delayed = false;
            $shipment->delay_duration_hours = 0;
            $shipment->delay_severity = 'NONE';
        }

        $shipment->save();

        return $shipment;
    }
}
