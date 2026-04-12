<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Point extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pickup_request_id',
        'points',
        'description',
    ];

    public function user(): BelongsTo
    {
        // Account affected by this points movement.
        return $this->belongsTo(User::class);
    }

    public function pickupRequest(): BelongsTo
    {
        // Optional source request for earned points entries.
        return $this->belongsTo(PickupRequest::class);
    }
}
