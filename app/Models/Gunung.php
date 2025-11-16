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
    'cuaca',
    'foto_view1',
    'foto_view2',
    'foto_view3',
    'foto_view4',
    'foto_view5',
];

}
