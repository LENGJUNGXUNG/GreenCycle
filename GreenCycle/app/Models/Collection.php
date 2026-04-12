<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'pickup_request_id',
        'staff_id',
        'collected_weight',
        'collected_at',
    ];

    protected $casts = [
        'collected_at' => 'datetime',
    ];

    public function pickupRequest(): BelongsTo
    {
        // Source request that produced this collected record.
        return $this->belongsTo(PickupRequest::class);
    }

    public function staff(): BelongsTo
    {
        // Collector who completed the pickup.
        return $this->belongsTo(User::class, 'staff_id');
    }
}
