<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Play extends Model
{
    use HasFactory;

    protected $fillable = ['title','author','description','duration_minutes','genre'];

    public function performances()
    {
        return $this->hasMany(Performance::class);
    }
}

//Thank you sir and God Bless!
