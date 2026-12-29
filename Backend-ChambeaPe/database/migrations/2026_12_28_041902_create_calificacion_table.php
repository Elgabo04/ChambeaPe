<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificacion', function (Blueprint $table) {
            $table->uuid('id_calificacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('id_postulacion');
            $table->uuid('id_usuario_emisor');
            $table->uuid('id_usuario_receptor');
            $table->smallInteger('puntaje');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->unique(['id_postulacion', 'id_usuario_emisor']);

            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulacion')->onDelete('cascade');
            $table->foreign('id_usuario_emisor')->references('id_usuario')->on('usuario_beneficiario')->onDelete('cascade');
            $table->foreign('id_usuario_receptor')->references('id_usuario')->on('usuario_beneficiario')->onDelete('cascade');
        });

        DB::statement('ALTER TABLE calificacion ADD CONSTRAINT chk_puntaje_rango CHECK (puntaje BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE calificacion ADD CONSTRAINT chk_no_autocalificacion CHECK (id_usuario_emisor <> id_usuario_receptor)');
    }

    public function down(): void
    {
        Schema::dropIfExists('calificacion');
    }
};
