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
        Schema::create('sinhala_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('rank_sinhala');
            $table->string('rank_english')->nullable();
            $table->integer('rank_order'); // For sorting from senior to junior
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sinhala_ranks');
    }
};
