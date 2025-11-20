<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = [
        'play_id',
        'starts_at',
        'venue',
        'available_seats',
        'ticket_price'
    ];

    // Add this casts property
    protected $casts = [
        'starts_at' => 'datetime',
        'ticket_price' => 'decimal:2',
        'available_seats' => 'integer',
    ];

    // Relationships
    public function play()
    {
        return $this->belongsTo(Play::class);
    }

    public function actors()
    {
        return $this->belongsToMany(Actor::class, 'actor_performance')
                    ->withPivot('role_name')
                    ->withTimestamps();
    }
}
