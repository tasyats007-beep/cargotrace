<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    public function getDelayThresholdHours(): int
    {
        return (int) Setting::getValue(
            'delay_threshold_hours',
            config('cargotrace.delay_threshold_hours', env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12))
        );
    }

    /**
     * Evaluate delay status based on expected_arrival vs estimated_arrival (or delivered_at).
     */
    public function evaluate(Shipment $shipment, ?string $reason = null): Shipment
    {
        $threshold = $this->getDelayThresholdHours();
        $expected = $shipment->expected_arrival;
        $actualOrEta = $shipment->status === Shipment::STATUS_DELIVERED && $shipment->delivered_at
            ? $shipment->delivered_at
            : ($shipment->estimated_arrival ?? $shipment->eta);

        if (!$expected || !$actualOrEta) {
            $shipment->is_delayed = false;
            $shipment->delay_hours = 0;
            return $shipment;
        }

        $expectedCarbon = Carbon::parse($expected);
        $actualCarbon = Carbon::parse($actualOrEta);

        if ($actualCarbon->gt($expectedCarbon)) {
            $hours = (int) ceil($expectedCarbon->diffInMinutes($actualCarbon) / 60);
            $shipment->delay_hours = $hours;
            $shipment->is_delayed = $hours >= $threshold;
            if ($reason) {
                $shipment->delay_reason = $reason;
            } elseif ($shipment->is_delayed && !$shipment->delay_reason) {
                $shipment->delay_reason = "Estimated arrival exceeds expected schedule by {$hours} hours (threshold: {$threshold}h).";
            }
        } else {
            $shipment->delay_hours = 0;
            $shipment->is_delayed = false;
            if ($reason === '') {
                $shipment->delay_reason = null;
            }
        }

        if ($shipment->estimated_arrival) {
            $shipment->eta = $shipment->estimated_arrival;
        }

        return $shipment;
    }

    public function getDelaySeverity(int $delayHours): string
    {
        $threshold = $this->getDelayThresholdHours();
        if ($delayHours <= 0) {
            return 'on_time';
        }
        if ($delayHours < $threshold) {
            return 'low';
        }
        if ($delayHours <= 24) {
            return 'medium';
        }
        return 'high';
    }
}
