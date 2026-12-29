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
            $table->foreignUuid('id_usuario')->constrained('usuario', 'id_usuario')->onDelete('cascade')->primary();
            $table->string('sub')->unique()->nullable();
            $table->string('dni')->unique()->nullable();
            $table->boolean('email_verified')->default(false);
            $table->enum('rol_usuario', ["empleado","empleador"]);
            $table->date('fecha_nacimiento')->nullable();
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
