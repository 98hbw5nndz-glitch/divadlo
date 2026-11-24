<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showing extends Model
{
    protected $fillable = ['starts_at', 'stage'];

    // převede starts_at z textu v db na datum
    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function performance()
    {
        return $this->belongsTo(Performance::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
