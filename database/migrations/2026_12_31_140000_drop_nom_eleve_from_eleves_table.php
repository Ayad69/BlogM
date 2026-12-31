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
        Schema::table('eleves', function (Blueprint $table) {
            $table->dropColumn('nomEleve');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // La colonne revient, mais vide : les noms supprimés ne sont pas récupérables.
        Schema::table('eleves', function (Blueprint $table) {
            $table->string('nomEleve')->default('');
        });
    }
};
