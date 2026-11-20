
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_list_character', function (Blueprint $table) {

            $table->unsignedBigInteger('custom_list_id'); // crea un campo compatible con el id de la lista
            $table->integer('character_id'); // crea un campo compatible con el id del personaje

            // Claves foráneas
            $table->foreign('custom_list_id')
                ->references('id')->on('custom_lists')
                ->cascadeOnDelete();

            $table->foreign('character_id')
                ->references('id')->on('characters')
                ->cascadeOnDelete();

            // Evita personajes duplicados en una misma lista
            $table->primary(['custom_list_id', 'character_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_list_character');
    }
};
