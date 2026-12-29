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
        Schema::create('usuario_beneficiario', function (Blueprint $table) {
            $table->uuid('id_usuario')->primary();
            $table->string('sub')->unique()->nullable();
            $table->string('dni')->unique()->nullable();
            $table->boolean('email_verified')->default(false);
            $table->enum('rol_usuario', ['empleado', 'empleador']);
            $table->date('fecha_nacimiento')->nullable();

            $table->foreign('id_usuario')->references('id_usuario')->on('usuario')->onDelete('cascade');
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_beneficiario');
    }
};
