<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->string('referencia')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('pagos')->whereNull('referencia')->update(['referencia' => '']);

        Schema::table('pagos', function (Blueprint $table) {
            $table->string('referencia')->nullable(false)->change();
        });
    }
};
