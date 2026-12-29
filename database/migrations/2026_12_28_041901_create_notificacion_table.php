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
        Schema::create('notificacion', function (Blueprint $table) {
            $table->uuid('id_notificacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_postulacion')->nullable()->constrained('postulacion', 'id_postulacion')->onDelete('cascade');
            $table->foreignUuid('id_publicacion')->nullable()->constrained('publicacion', 'id_publicacion')->onDelete('cascade');
            $table->foreignUuid('id_usuario_emisor')->nullable()->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->foreignUuid('id_usuario_receptor')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->string('titulo');
            $table->text('mensaje');
            $table->timestamp('fecha_envio')->index()->useCurrent();
            $table->enum('tipo_notificacion', ["nueva_postulacion","postulacion_aceptada","postulacion_rechazada","sistema","interseccion","trabajo_cerca","empleador_cerca","calificar_empleado","calificar_empleador"]);
            $table->boolean('leido')->default(false);
            $table->index(['id_usuario_receptor', 'leido']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacion');
    }
};
