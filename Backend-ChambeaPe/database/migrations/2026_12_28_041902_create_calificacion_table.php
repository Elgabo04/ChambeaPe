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
        Schema::create('calificacion', function (Blueprint $table) {
            $table->uuid('id_calificacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_postulacion')->constrained('postulacion', 'id_postulacion')->onDelete('cascade');
            $table->foreignUuid('id_usuario_emisor')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->foreignUuid('id_usuario_receptor')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->smallInteger('puntaje');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            $table->unique(['id_postulacion', 'id_usuario_emisor']);
        });
        DB::statement('ALTER TABLE calificacion ADD CONSTRAINT chk_puntaje_rango CHECK (puntaje BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE calificacion ADD CONSTRAINT chk_no_autocalificacion CHECK (id_usuario_emisor <> id_usuario_receptor)');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificacion');
    }
};
