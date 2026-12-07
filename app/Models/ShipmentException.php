<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentException extends Model
{
    use HasFactory;

    public const TYPES = [
        'customs_hold' => 'Customs Hold',
        'weather_delay' => 'Weather Delay',
        'port_congestion' => 'Port Congestion',
        'damaged' => 'Damaged',
        'misrouted' => 'Misrouted',
        'documentation_issue' => 'Documentation Issue',
    ];

    public const PRIORITIES = ['low', 'medium', 'high'];
    public const STATUSES = ['open', 'in_progress', 'resolved'];

    protected $fillable = [
        'shipment_id',
        'type',
        'priority',
        'status',
        'description',
        'handled_at',
        'handled_by',
    ];

    protected $casts = [
        'handled_at' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucwords(str_replace('_', ' ', $this->type));
    }
}
