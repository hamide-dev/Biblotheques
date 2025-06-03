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
        Schema::table('books', function (Blueprint $table) {
            $table->integer('total_copies')->default(0); 
            $table->integer('available_copies')->default(0); 
            $table->year('publication_year')->nullable(); 
            $table->string('language')->nullable(); 
            $table->string('cover_image')->nullable(); 
            $table->boolean('status')->default(true); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('total_copies');
            $table->dropColumn('available_copies');
            $table->dropColumn('publication_year');
            $table->dropColumn('language');
            $table->dropColumn('cover_image');
            $table->dropColumn('status');
        });
    }
};
