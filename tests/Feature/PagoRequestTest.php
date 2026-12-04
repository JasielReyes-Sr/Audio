<?php

namespace Tests\Feature;

use App\Models\cliente;
use App\Models\pago;
use App\Models\proyecto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagoRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_rejects_a_payment_that_exceeds_the_project_balance(): void
    {
        $proyecto = $this->createProject(100);

        $this->from('/pagos/create')
            ->post(route('pagos.store'), $this->paymentData($proyecto, 101))
            ->assertRedirect('/pagos/create')
            ->assertSessionHasErrors([
                'monto' => 'El monto no puede superar el saldo pendiente (100.00).',
            ]);

        $this->assertDatabaseCount('pagos', 0);
    }

    public function test_it_accepts_a_payment_equal_to_the_project_balance_without_a_reference(): void
    {
        $proyecto = $this->createProject(100);

        $this->post(route('pagos.store'), $this->paymentData($proyecto, 100))
            ->assertRedirect(route('pagos.index'));

        $this->assertDatabaseHas('pagos', [
            'proyecto_id' => $proyecto->id,
            'referencia' => null,
        ]);
    }

    public function test_updating_a_payment_does_not_count_it_against_its_own_balance(): void
    {
        $proyecto = $this->createProject(100);
        $pago = pago::create($this->paymentData($proyecto, 80));

        $this->patch(route('pagos.update', $pago), $this->paymentData($proyecto, 100))
            ->assertRedirect(route('pagos.index'));

        $this->assertSame(100.0, (float) $pago->fresh()->monto);
    }

    private function createProject(int $budget): proyecto
    {
        $cliente = cliente::factory()->create();

        return proyecto::factory()->create([
            'cliente_id' => $cliente->id,
            'presupuesto_total' => $budget,
        ]);
    }

    private function paymentData(proyecto $proyecto, int $amount): array
    {
        return [
            'proyecto_id' => $proyecto->id,
            'fecha_pago' => '2026-12-02',
            'monto' => $amount,
            'metodo_pago' => 'Transferencia',
            'referencia' => null,
            'observacion' => null,
        ];
    }
}
