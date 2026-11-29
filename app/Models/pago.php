<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class pago extends Model
{
    /** @use HasFactory<\Database\Factories\PagoFactory> */
    use HasFactory;

    protected $table = 'pagos';

    protected $fillable = [
        'proyecto_id',
        'fecha_pago',
        'monto',
        'metodo_pago',
        'referencia',
        'observacion',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
    ];

    
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }
}
