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
        Schema::create('monument_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('monument_id')->constrained('monuments')->onDelete('cascade');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->boolean('is_liked')->default(false);
            $table->string('comment');
            $table->timestamps();

            $table->unique(['user_id', 'monument_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monument_reviews');
    }
};
