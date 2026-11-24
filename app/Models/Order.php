<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // sloupce které jde vyplnit přes create()
    protected $fillable = ['name', 'email', 'tickets'];

    public function showing()
    {
        return $this->belongsTo(Showing::class);
    }
}
