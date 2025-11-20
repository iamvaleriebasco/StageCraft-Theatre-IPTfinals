<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Actor extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'birth_date',
        'phone',
        'email',
        'bio'
    ];

    // Add this casts property
    protected $casts = [
        'birth_date' => 'date',
    ];

    // Your relationships
    public function performances()
    {
        return $this->belongsToMany(Performance::class, 'actor_performance')
                    ->withPivot('role_name')
                    ->withTimestamps();
    }
}
