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
        Schema::create('monuments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('origin_region');
            $table->text('history_description');
            $table->string('image_url');
            $table->decimal('latitude',10, 8);
            $table->decimal('longitude',11, 8);
            $table->decimal('average_rating',3, 2)->default(0.00);
            $table->unsignedInteger('total_likes')->default(0);
            $table->string('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monuments');
    }
};
