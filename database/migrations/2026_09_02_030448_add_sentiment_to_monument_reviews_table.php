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
        Schema::table('monument_reviews', function (Blueprint $table) {
            //
            $table->enum('sentiment', ['baik', 'biasa', 'buruk'])->default('biasa')->after('comment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('monument_reviews', function (Blueprint $table) {
            //
            $table->dropColumn('sentiment');
        });
    }
};
