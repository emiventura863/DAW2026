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
        Schema::create('custom_lists', function (Blueprint $table) {
            $table->id();

            // Usuario propietario de la lista
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Nombre de la lista personalizada
            $table->string('name');

            // Fechas de creación y modificación
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_lists');
    }
};
