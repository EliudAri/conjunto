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
        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('genera_interes')->default(false)->after('estado');
            $table->enum('tipo_interes', ['monto', 'porcentaje'])->nullable()->after('genera_interes');
            $table->decimal('valor_interes', 10, 2)->nullable()->after('tipo_interes');
            $table->decimal('interes_acumulado', 10, 2)->default(0)->after('valor_interes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['genera_interes', 'tipo_interes', 'valor_interes', 'interes_acumulado']);
        });
    }
};
