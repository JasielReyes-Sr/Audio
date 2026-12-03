<?php

namespace App\Rules;

use App\Models\proyecto;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MontoNoSuperaSaldo implements ValidationRule
{
    public function __construct(private $proyectoId, private $pagoId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $proyecto = proyecto::find($this->proyectoId);

        if (!$proyecto) {
            return;
        }

        $pagado = $proyecto->pagos()
            ->when($this->pagoId, fn ($q) => $q->where('id', '!=', $this->pagoId))
            ->sum('monto');

        $saldo = $proyecto->presupuesto_total - $pagado;

        if ($value > $saldo) {
            $fail('El monto no puede superar el saldo pendiente (' . number_format($saldo, 2) . ').');
        }
    }
}
