<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_list_episode', function (Blueprint $table) {

            $table->unsignedBigInteger('custom_list_id');
            $table->integer('episode_id');

            // Claves foráneas
            $table->foreign('custom_list_id')
                ->references('id')->on('custom_lists')
                ->cascadeOnDelete();

            $table->foreign('episode_id')
                ->references('id')->on('episodes')
                ->cascadeOnDelete();

            // Evita episodios duplicados en una misma lista
            $table->primary(['custom_list_id', 'episode_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_list_episode');
    }
};
