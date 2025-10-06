<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bicicleta extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'marca',
        'tipo',
        'precio',
        'color',
        'velocidades',
        'descripcion',
        'imagen',
        'disponible'
    ];

    protected $casts = [
        'disponible' => 'boolean',
        'precio' => 'decimal:2'
    ];
}
