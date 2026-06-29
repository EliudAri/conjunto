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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('concepto');
            $table->decimal('valor', 10, 2);
            $table->decimal('valor_pagado', 10, 2)->default(0);
            $table->date('fecha_vencimiento');
            $table->date('fecha_pago')->nullable();
            $table->enum('estado', ['pendiente', 'parcial', 'pagado', 'vencido', 'anulado'])->default('pendiente');
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('propietario_id')->nullable()->constrained('propietarios')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
