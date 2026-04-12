<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'zone_id',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function pickups(): HasMany
    {
        // Legacy pickup records used by older dashboard flow.
        return $this->hasMany(Pickup::class);
    }

    public function zone(): BelongsTo
    {
        // Resident service area.
        return $this->belongsTo(Zone::class);
    }

    public function pickupRequests(): HasMany
    {
        // Primary resident pickup workflow records.
        return $this->hasMany(PickupRequest::class);
    }

    public function assignedRequests(): HasMany
    {
        // Requests assigned when user acts as staff collector.
        return $this->hasMany(PickupRequest::class, 'staff_id');
    }

    public function points(): HasMany
    {
        // Points ledger entries (earn/redeem).
        return $this->hasMany(Point::class);
    }
}
