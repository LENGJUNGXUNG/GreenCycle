<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PickupRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'waste_type',
        'estimated_weight',
        'pickup_date',
        'status',
        'staff_id',
    ];

    protected $casts = [
        'pickup_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function collection(): HasOne
    {
        return $this->hasOne(Collection::class);
    }

    public function point(): HasOne
    {
        return $this->hasOne(Point::class);
    }
}
