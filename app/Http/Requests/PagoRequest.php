<?php

namespace App\Http\Requests;

use App\Rules\MontoNoSuperaSaldo;
use Illuminate\Foundation\Http\FormRequest;

class PagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pagoId = $this->route('pago')?->id;

        return [
            'proyecto_id' => ['required', 'exists:proyectos,id'],
            'fecha_pago' => ['required', 'date'],
            'monto' => ['required', 'numeric', 'gt:0', new MontoNoSuperaSaldo($this->proyecto_id, $pagoId)],
            'metodo_pago' => ['required', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:255'],
            'observacion' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'proyecto_id.required' => 'Debe seleccionar un proyecto.',
            'proyecto_id.exists' => 'El proyecto seleccionado no existe.',
            'fecha_pago.required' => 'La fecha de pago es obligatoria.',
            'fecha_pago.date' => 'La fecha de pago no es válida.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número.',
            'monto.gt' => 'El monto debe ser mayor que cero.',
            'metodo_pago.required' => 'El método de pago es obligatorio.',
            'metodo_pago.max' => 'El método de pago no puede tener más de 255 caracteres.',
            'referencia.max' => 'La referencia no puede tener más de 255 caracteres.',
        ];
    }
}
