<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absen extends Model
{
    use HasFactory;

    protected $table = 'absens';
    
    protected $fillable = [
        'nip',
        'nama_lokasi',
        'mode',
        'jenis_geotagging',
        'latitude',
        'longitude',
        'alamat',
        'id_uk',
    ];
}