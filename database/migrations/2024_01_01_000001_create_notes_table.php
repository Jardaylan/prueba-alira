<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla `notes` con UUID como clave primaria.
     */
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id')->index();
            $table->text('content');
            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla `notes`.
     */
    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
