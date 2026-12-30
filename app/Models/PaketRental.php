<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    protected $table = 'paket_rental';
    protected $guarded = [];

    public function drivers()
    {
        return $this->belongsToMany(
            Driver::class,
            'driver_paket_rental',
            'paket_rental_id',
            'driver_id'
        )->withTimestamps();
    }
}