<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!in_array(config('database.default'), ['mysql', 'mariadb', 'pgsql'])) {
            return;
        }

        Schema::table('links', function (Blueprint $table) {
            $table->fullText(['url']);
            $table->fullText(['title']);
            $table->fullText(['description']);
        });
        Schema::table('lists', function (Blueprint $table) {
            $table->fullText(['name']);
        });
        Schema::table('tags', function (Blueprint $table) {
            $table->fullText(['name']);
        });
    }

    public function down(): void
    {
        if (!in_array(config('database.default'), ['mysql', 'mariadb', 'pgsql'])) {
            return;
        }

        Schema::table('links', function (Blueprint $table) {
            $table->dropFullText(['url']);
            $table->dropFullText(['title']);
            $table->dropFullText(['description']);
        });
        Schema::table('lists', function (Blueprint $table) {
            $table->dropFullText(['name']);
        });
        Schema::table('tags', function (Blueprint $table) {
            $table->dropFullText(['name']);
        });
    }
};
