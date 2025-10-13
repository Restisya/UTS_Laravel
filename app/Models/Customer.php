<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    
     public $timestamps = false; 
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'nama',
        'no_hp',
        'email'
    ];

    public function reservasi()
{
    return $this->hasMany(Reservasi::class, 'id_customer', 'id_customer');
}
}
