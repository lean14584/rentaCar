<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indices para queries que ya corren hoy sin soporte: sum/where por
     * tipo en Caja (dashboard de Caja, en cada render), CajaSesion::abierta()
     * (se llama desde casi cualquier pantalla que toca caja) y el chequeo de
     * superposición de fechas de Alquiler (en cada guardado). Con pocas filas
     * no se nota; sin esto, degradan a medida que crece el histórico.
     */
    public function up(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->index('tipo');
        });

        Schema::table('caja_sesiones', function (Blueprint $table) {
            $table->index('estado');
        });

        Schema::table('alquilers', function (Blueprint $table) {
            $table->index('estado');
            $table->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cajas', function (Blueprint $table) {
            $table->dropIndex(['tipo']);
        });

        Schema::table('caja_sesiones', function (Blueprint $table) {
            $table->dropIndex(['estado']);
        });

        Schema::table('alquilers', function (Blueprint $table) {
            $table->dropIndex(['estado']);
            $table->dropIndex(['fecha_inicio', 'fecha_fin']);
        });
    }
};
