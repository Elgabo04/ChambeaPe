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
        Schema::create('perfil_empleado', function (Blueprint $table) {
            $table->uuid('id_perfil')->primary();
            $table->text('descripcion')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->foreign('id_perfil')->references('id_perfil')->on('perfil')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_empleado');
    }
};
