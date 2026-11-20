<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_lists', function (Blueprint $table) {
            // Tipo de contenido permitido en la lista
            $table->enum('type', ['characters', 'episodes'])
                ->nullable()
                ->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('custom_lists', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
