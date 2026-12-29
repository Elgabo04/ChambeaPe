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
        Schema::create('historial_publicacion', function (Blueprint $table) {
            $table->uuid('id_historial_publicacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_publicacion')->constrained('publicacion', 'id_publicacion')->onDelete('cascade')->index();
            $table->foreignUuid('id_usuario_generador')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->string('titulo_anterior')->nullable();
            $table->string('titulo_nuevo')->nullable();
            $table->text('descripcion_anterior')->nullable();
            $table->text('descripcion_nueva')->nullable();
            $table->enum('estado_anterior', ["activo","tomado","cerrado","pendiente","vencido"])->nullable();
            $table->enum('estado_nuevo', ["activo","tomado","cerrado","pendiente","vencido"])->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_publicacion');
    }
};
