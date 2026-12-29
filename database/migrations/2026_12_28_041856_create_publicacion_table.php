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
        Schema::create('publicacion', function (Blueprint $table) {
            $table->uuid('id_publicacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_usuario')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->string('titulo');
            $table->text('descripcion');
            $table->date('fecha_finalizacion')->nullable();
            $table->enum('estado', ["activo","tomado","cerrado","pendiente","vencido"])->default('pendiente');
            $table->text('url_foto')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            $table->index(['estado', 'fecha_finalizacion']);
        });
        DB::statement('ALTER TABLE publicacion ADD CONSTRAINT chk_publicacion_fechas CHECK (fecha_finalizacion IS NULL OR fecha_finalizacion >= DATE(created_at))');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicacion');
    }
};
