<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacion', function (Blueprint $table) {
            $table->uuid('id_notificacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('id_postulacion')->nullable();
            $table->uuid('id_publicacion')->nullable();
            $table->uuid('id_usuario_emisor')->nullable();
            $table->uuid('id_usuario_receptor');
            $table->string('titulo');
            $table->text('mensaje');
            $table->timestamp('fecha_envio')->index()->useCurrent();
            $table->enum('tipo_notificacion', ['nueva_postulacion', 'postulacion_aceptada', 'postulacion_rechazada', 'sistema', 'interseccion', 'trabajo_cerca', 'empleador_cerca', 'calificar_empleado', 'calificar_empleador']);
            $table->boolean('leido')->default(false);

            $table->index(['id_usuario_receptor', 'leido']);

            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulacion')->onDelete('cascade');
            $table->foreign('id_publicacion')->references('id_publicacion')->on('publicacion')->onDelete('cascade');
            $table->foreign('id_usuario_emisor')->references('id_usuario')->on('usuario_beneficiario')->onDelete('cascade');
            $table->foreign('id_usuario_receptor')->references('id_usuario')->on('usuario_beneficiario')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacion');
    }
};
