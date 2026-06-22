<?php

use App\Models\Propietario;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Limpiar duplicados antes de agregar la restricción única
        $duplicatePropertyIds = DB::table('propietarios')
            ->select('property_id', DB::raw('MIN(id) as keep_id'))
            ->groupBy('property_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('keep_id');

        if ($duplicatePropertyIds->isNotEmpty()) {
            DB::table('propietarios')
                ->whereNotIn('id', $duplicatePropertyIds)
                ->whereIn('property_id', function ($query) {
                    $query->select('property_id')
                        ->from('propietarios')
                        ->groupBy('property_id')
                        ->havingRaw('COUNT(*) > 1');
                })
                ->delete();
        }

        Schema::table('propietarios', function (Blueprint $table) {
            $table->unique('property_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('propietarios', function (Blueprint $table) {
            $table->dropUnique('propietarios_property_id_unique');
        });
    }
};
