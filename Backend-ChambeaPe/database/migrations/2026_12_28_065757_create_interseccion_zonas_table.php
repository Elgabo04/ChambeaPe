<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interseccion_zonas', function (Blueprint $table) {
            $table->uuid('id_interseccion')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('id_rango_zona_1');
            $table->uuid('id_rango_zona_2');
            $table->enum('tipo_interseccion', ['perfil_perfil', 'perfil_publicacion']);
            $table->boolean('notificacion_enviada')->default(false)->index();
            $table->timestamp('fecha_notificacion')->nullable();
            $table->timestamps();

            $table->unique(['id_rango_zona_1', 'id_rango_zona_2']);

            $table->foreign('id_rango_zona_1')
                ->references('id_rango_zona')
                ->on('rango_zona')
                ->onDelete('cascade');

            $table->foreign('id_rango_zona_2')
                ->references('id_rango_zona')
                ->on('rango_zona')
                ->onDelete('cascade');
        });

        DB::statement('ALTER TABLE interseccion_zonas ADD CONSTRAINT chk_orden_zonas_distintas CHECK (id_rango_zona_1 < id_rango_zona_2)');
    }

    public function down(): void
    {
        Schema::dropIfExists('interseccion_zonas');
    }
};
