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
        // Update officers table to use police_rank_id instead of sinhala_rank_id
        Schema::table('officers', function (Blueprint $table) {
            $table->dropForeign(['sinhala_rank_id']);
            $table->dropColumn('sinhala_rank_id');
            $table->foreignId('police_rank_id')->constrained('police_ranks')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officers', function (Blueprint $table) {
            $table->dropForeign(['police_rank_id']);
            $table->dropColumn('police_rank_id');
            $table->foreignId('sinhala_rank_id')->constrained('sinhala_ranks');
        });
    }
};
