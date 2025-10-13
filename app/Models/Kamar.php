<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'kamar'; // nama tabel di database
    protected $primaryKey = 'id_kamar'; // primary key

    protected $fillable = [
        'Nama_kamar',
        'Status_kamar',
        'Harga',
        'kapasitas'
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_kamar', 'id_kamar');
    }
}
