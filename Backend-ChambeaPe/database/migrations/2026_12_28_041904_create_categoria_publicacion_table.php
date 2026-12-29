<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categoria_publicacion', function (Blueprint $table) {
            $table->foreignUuid('id_publicacion')->constrained('publicacion', 'id_publicacion')->onDelete('cascade');
            $table->foreignUuid('id_categoria')->constrained('categoria', 'id_categoria')->onDelete('cascade');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
            //$table->unique(['id_publicacion', 'id_categoria']);
            $table->primary(['id_publicacion', 'id_categoria']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categoria_publicacion');
    }
};
