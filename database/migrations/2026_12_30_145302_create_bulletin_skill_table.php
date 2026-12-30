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
        Schema::create('bulletin_skill', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bulletin_id')->constrained();
            $table->unsignedBigInteger('skill_id')->constrained();
            $table->enum('status', ['working', 'progress','acquired']);
            $table->foreign('bulletin_id')->references('id')->on('bulletins');
            $table->foreign('skill_id')->references('id')->on('skills');
            $table->unique(['skill_id', 'bulletin_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletin_skill');
    }
};
