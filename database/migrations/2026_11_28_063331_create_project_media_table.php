<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_media', function (Blueprint $table) {
            $table->id();

            // Proyecto al que pertenece el archivo multimedia.
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            // ID del documento de MongoDB (no es una FK SQL).
            $table->string('media_id', 64);

            // Orden de aparición en la galería.
            $table->unsignedInteger('position')->default(0);

            $table->timestamps();

            // Evitar asociar el mismo archivo dos veces al proyecto.
            $table->unique(['project_id', 'media_id']);

            // Optimizar la consulta de galería ordenada.
            $table->index(['project_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_media');
    }
};
