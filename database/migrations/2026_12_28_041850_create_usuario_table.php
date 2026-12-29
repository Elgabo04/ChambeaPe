<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->uuid('id_usuario')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->string('nombres');
            $table->string('apellidos')->nullable();
            $table->string('password')->nullable();
            $table->enum('estado', ["activo","suspendido","inactivo"])->default('activo');
            $table->string('email')->unique();
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('ultimo_login')->nullable();
            $table->rememberToken();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
