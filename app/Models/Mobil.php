<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_plat', 'merk', 'model', 'tahun', 'warna',
        'harga_sewa_per_hari', 'status', 'gambar'
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
