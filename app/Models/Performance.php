<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = ['name', 'description', 'genre', 'duration', 'director'];

    public function actors()
    {
        // role je uložená v tabulce vazeb actor_performance
        return $this->belongsToMany(Actor::class)->withPivot('role');
    }

    public function showings()
    {
        return $this->hasMany(Showing::class)->orderBy('starts_at');
    }
}
