<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id', 'tanggal_kembali_aktual', 'kondisi_mobil',
        'denda', 'total_pembayaran', 'catatan'
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
