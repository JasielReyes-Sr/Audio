<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
             $table->foreignId('cliente_id')->constrained('clientes')->restrictOnDelete();
            $table->foreignId('paquete_id')->nullable()->constrained('paquetes')->nullOnDelete();
            $table->string('nombre_proyecto');
            $table->string('tipo_proyecto');
            $table->date('fecha_inicio');
            $table->date('fecha_entrega');
            $table->string('lugar_produccion');
            $table->text('descripcion');
            $table->decimal('presupuesto_total', 10, 2);
            $table->enum('estado', ['Pendiente', 'En producción', 'En revisión', 'Entregado', 'Cancelado'])->default('Pendiente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
