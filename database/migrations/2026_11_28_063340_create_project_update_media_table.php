<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_update_media', function (Blueprint $table) {
            $table->id();

            // Actualización a la que pertenece el archivo.
            $table->foreignId('project_update_id')
                ->constrained('project_updates')
                ->cascadeOnDelete();

            // ID del documento multimedia en MongoDB.
            $table->string('media_id', 64);

            // Orden de aparición.
            $table->unsignedInteger('position')->default(0);

            $table->timestamps();

            // Evitar archivos duplicados en una actualización.
            $table->unique(['project_update_id', 'media_id']);

            // Índice para recuperar archivos ordenados.
            $table->index(['project_update_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_update_media');
    }
};
