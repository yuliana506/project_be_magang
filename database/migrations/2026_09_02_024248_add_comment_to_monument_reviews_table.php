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
            $table->string('comment')->default('')->after('is_liked');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('monument_reviews', function (Blueprint $table) {
            //
            $table->dropColumn('comment');
        });
    }
};
