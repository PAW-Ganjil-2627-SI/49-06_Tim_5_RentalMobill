<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $table = 'driver';
    public function paketRentals()
{
    return $this->hasMany(PaketRental::class, 'driver_id');
}
    public $timestamps = false;
    protected $guarded = [];
}
