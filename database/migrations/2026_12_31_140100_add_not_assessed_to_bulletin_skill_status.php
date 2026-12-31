<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bulletin_skill', function (Blueprint $table) {
            $table->enum('status', ['working', 'progress', 'acquired', 'not_assessed'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // L'ancienne colonne n'accepte pas « not_assessed » : ces lignes sont supprimées.
        DB::table('bulletin_skill')->where('status', 'not_assessed')->delete();

        Schema::table('bulletin_skill', function (Blueprint $table) {
            $table->enum('status', ['working', 'progress', 'acquired'])->change();
        });
    }
};
