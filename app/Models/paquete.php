<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class paquete extends Model
{
    /** @use HasFactory<\Database\Factories\PaqueteFactory> */
    use HasFactory;

    protected $table = 'paquetes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'duracion',
        'estado',
    ];

    
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'paquete_servicios');
    }

    
    public function proyectos(): HasMany
    {
        return $this->hasMany(Proyecto::class);
    }
}
