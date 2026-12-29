<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfil_categoria', function (Blueprint $table) {
            $table->uuid('id_perfil');
            $table->uuid('id_categoria');
            $table->timestamps();

            $table->primary(['id_perfil', 'id_categoria']);

            $table->foreign('id_perfil')
                ->references('id_perfil')
                ->on('perfil_empleado')
                ->onDelete('cascade');

            $table->foreign('id_categoria')
                ->references('id_categoria')
                ->on('categoria')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfil_categoria');
    }
};
