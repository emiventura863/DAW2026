<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_lists', function (Blueprint $table) {
            // Establece el tipo de lista como obligatorio
            $table->enum('type', ['characters', 'episodes'])
                ->nullable(false)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('custom_lists', function (Blueprint $table) {
            $table->enum('type', ['characters', 'episodes'])
                ->nullable()
                ->change();
        });
    }
};
