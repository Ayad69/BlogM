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
        // La limite de 2 000 caractères est vérifiée dans BulletinRequest.
        Schema::table('bulletins', function (Blueprint $table) {
            $table->text('commentaire')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bulletins', function (Blueprint $table) {
            $table->string('commentaire')->change();
        });
    }
};
