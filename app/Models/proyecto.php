<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class proyecto extends Model
{
    /** @use HasFactory<\Database\Factories\ProyectoFactory> */
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'cliente_id',
        'paquete_id',
        'nombre_proyecto',
        'tipo_proyecto',
        'fecha_inicio',
        'fecha_entrega',
        'lugar_produccion',
        'descripcion',
        'presupuesto_total',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_entrega' => 'date',
    ];

    
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    
    public function paquete(): BelongsTo
    {
        return $this->belongsTo(Paquete::class);
    }

    
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'proyecto_servicios');
    }

   
    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    
    public function getTotalPagadoAttribute()
    {
        return $this->pagos()->sum('monto');
    }

    
    public function getSaldoPendienteAttribute()
    {
        return $this->presupuesto_total - $this->total_pagado;
    }
}
