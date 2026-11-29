<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class equipo extends Model
{
    /** @use HasFactory<\Database\Factories\EquipoFactory> */
    use HasFactory;

     protected $table = 'equipos';

    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'cantidad_total',
        'cantidad_disponible',
        'precio_alquiler',
        'estado',
    ];
}
