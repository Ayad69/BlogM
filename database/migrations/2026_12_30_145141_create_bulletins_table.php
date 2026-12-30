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
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->string('commentaire');

            $table->unsignedBigInteger('eleve_id')->constrained();
            $table->unsignedBigInteger('trimestre_id')->constrained();

            $table->foreign('eleve_id')->references('id')->on('eleves');
            $table->foreign('trimestre_id')->references('id')->on('trimestres');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
