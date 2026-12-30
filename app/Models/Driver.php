<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Driver extends Model
{
    protected $table = 'driver';
    public $timestamps = false;
    protected $guarded = [];

    public function paketRentals(): BelongsToMany
    {
        return $this->belongsToMany(
            PaketRental::class,
            'driver_paket_rental',
            'driver_id',
            'paket_rental_id'
        );
    }
}