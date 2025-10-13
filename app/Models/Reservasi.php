<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;

     public $timestamps = false; 
    protected $table = 'reservasi';
    protected $primaryKey = 'id_reservasi';

    protected $fillable = [
        'id_customer',
        'id_kamar',
        'tanggal_checkin',
        'tanggal_checkout',
        'total_harga'
    ];

    // Relasi ke tabel Customer
    public function Customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer');
    }

    // Relasi ke tabel Kamar
    public function Kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar');
    }
}
