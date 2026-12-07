<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory;

    public const STATUS_CREATED = 'created';
    public const STATUS_BOOKED = 'booked';
    public const STATUS_PICKED_UP = 'picked_up';
    public const STATUS_IN_TRANSIT = 'in_transit';
    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_FLOW = [
        self::STATUS_CREATED,
        self::STATUS_BOOKED,
        self::STATUS_PICKED_UP,
        self::STATUS_IN_TRANSIT,
        self::STATUS_DELIVERED,
    ];

    protected $fillable = [
        'tracking_number',
        'customer_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'weight',
        'cargo_type',
        'volume_cbm',
        'status',
        'eta',
        'expected_departure',
        'expected_arrival',
        'estimated_arrival',
        'is_delayed',
        'delay_hours',
        'delay_reason',
        'delivered_at',
    ];

    protected $casts = [
        'eta' => 'datetime',
        'expected_departure' => 'datetime',
        'expected_arrival' => 'datetime',
        'estimated_arrival' => 'datetime',
        'delivered_at' => 'datetime',
        'is_delayed' => 'boolean',
        'delay_hours' => 'integer',
        'weight' => 'decimal:2',
        'volume_cbm' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_at', 'asc')->orderBy('id', 'asc');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->latest();
    }

    public function latestTrackingEvent()
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('event_at');
    }

    public function statusLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function nextStatus(): ?string
    {
        $index = array_search($this->status, self::STATUS_FLOW, true);
        if ($index === false || $index >= count(self::STATUS_FLOW) - 1) {
            return null;
        }
        return self::STATUS_FLOW[$index + 1];
    }

    public static function canTransition(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }
        $fromIndex = array_search($from, self::STATUS_FLOW, true);
        $toIndex = array_search($to, self::STATUS_FLOW, true);
        if ($fromIndex === false || $toIndex === false) {
            return false;
        }
        return $toIndex === $fromIndex + 1;
    }
}
