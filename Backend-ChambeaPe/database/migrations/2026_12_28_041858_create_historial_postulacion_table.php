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
        Schema::create('historial_postulacion', function (Blueprint $table) {
            $table->uuid('id_historial_postulacion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->foreignUuid('id_postulacion')->constrained('postulacion', 'id_postulacion')->onDelete('cascade')->index();
            $table->foreignUuid('id_usuario_generador')->constrained('usuario_beneficiario', 'id_usuario')->onDelete('cascade');
            $table->enum('estado_anterior', ["aceptado","rechazado","cancelado","pendiente"])->nullable();
            $table->enum('estado_nuevo', ["aceptado","rechazado","cancelado","pendiente"]);
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_postulacion');
    }
};
