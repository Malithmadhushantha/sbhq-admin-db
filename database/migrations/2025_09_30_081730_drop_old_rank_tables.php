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
        // Drop the old rank tables since we've consolidated them into police_ranks
        Schema::dropIfExists('sinhala_ranks');
        Schema::dropIfExists('ranks_english');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate the tables if rollback is needed (basic structure)
        Schema::create('ranks_english', function (Blueprint $table) {
            $table->id();
            $table->string('rank_name')->unique();
            $table->timestamps();
        });

        Schema::create('sinhala_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('rank_sinhala');
            $table->string('rank_english');
            $table->integer('rank_order');
            $table->timestamps();
        });
    }
};
