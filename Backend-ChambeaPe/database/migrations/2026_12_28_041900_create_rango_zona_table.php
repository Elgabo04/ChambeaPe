<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rango_zona', function (Blueprint $table) {
            $table->uuid('id_rango_zona')->primary()->default(DB::raw('gen_random_uuid()'));
            $table->uuid('id_perfil')->nullable()->index();
            $table->uuid('id_publicacion')->nullable()->index();
            $table->string('nombre_zona');
            $table->geography('ubicacion', subtype: 'point', srid: 4326);
            $table->decimal('radio_km', 6, 2);
            $table->string('color');
            $table->enum('estado', ['activo', 'inactivo'])->index()->default('activo');
            $table->enum('tipo_perfil', ['empleado', 'empleador', 'ambos'])->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->spatialIndex('ubicacion');

            $table->foreign('id_perfil')->references('id_perfil')->on('perfil')->onDelete('cascade');
            $table->foreign('id_publicacion')->references('id_publicacion')->on('publicacion')->onDelete('cascade');
        });

        DB::statement('ALTER TABLE rango_zona ADD CONSTRAINT chk_dueno_zona_exclusivo CHECK (num_nonnulls(id_perfil, id_publicacion) = 1)');
        DB::statement('ALTER TABLE rango_zona ADD CONSTRAINT chk_tipo_perfil_zona CHECK ((id_perfil IS NOT NULL AND tipo_perfil IS NOT NULL) OR (id_publicacion IS NOT NULL AND tipo_perfil IS NULL))');
        DB::statement('ALTER TABLE rango_zona ADD CONSTRAINT chk_radio_positivo CHECK (radio_km > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('rango_zona');
    }
};
