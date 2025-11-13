<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gunung extends Model
{
    use HasFactory;

    protected $fillable = [
    'nama_gunung',
    'deskripsi',
    'tips',
    'estimasi_pendakian',
    'foto',
    'latitude',
    'longitude',
    'cuaca' 
];

}
