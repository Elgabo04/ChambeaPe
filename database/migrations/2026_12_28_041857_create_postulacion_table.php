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
        Schema::create('postulacion', function (Blueprint $table) {
            $table->uuid('id_postulacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_usuario')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->foreignUuid('id_publicacion')->constrained('publicacion', 'id_publicacion')->onDelete('cascade');
            $table->timestamp('fecha_postulacion')->useCurrent();
            $table->enum('estado', ["aceptado","rechazado","cancelado","pendiente"])->default('pendiente');
            $table->timestamp('updated_at')->nullable();
            $table->unique(['id_usuario', 'id_publicacion']);
            $table->index(['id_publicacion', 'estado']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulacion');
    }
};
