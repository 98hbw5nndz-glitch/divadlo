<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $fillable = ['name', 'description'];

    public function performances()
    {
        // role je uložená v tabulce vazeb actor_performance
        return $this->belongsToMany(Performance::class)->withPivot('role');
    }
}
