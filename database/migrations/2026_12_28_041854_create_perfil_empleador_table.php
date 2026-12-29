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
        Schema::create('perfil_empleador', function (Blueprint $table) {
            $table->foreignUuid('id_perfil')->constrained('perfil', 'id_perfil')->onDelete('cascade')->primary();
            $table->enum('frecuencia_ofrecimiento', ["eventual","casual","frecuente"])->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_empleador');
    }
};
