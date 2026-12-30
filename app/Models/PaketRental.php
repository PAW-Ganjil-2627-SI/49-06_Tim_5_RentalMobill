<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    protected $table = 'paket_rental';
    protected $guarded = [];
    protected $fillable = [
    'nama_paket',
    'deskripsi',
    'harga_per_hari',
    'biaya_driver',
    'ketentuan',
    'driver_id',
];

public function driver()
{
    return $this->belongsTo(Driver::class, 'driver_id');
}
}
