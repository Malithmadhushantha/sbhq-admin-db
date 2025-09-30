<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ranks_english', function (Blueprint $table) {
            $table->id();
            $table->string('rank_name')->unique();
            $table->timestamps();
        });

        // Insert the rank data
        DB::table('ranks_english')->insert([
            ['rank_name' => 'IG'],
            ['rank_name' => 'WIG'],
            ['rank_name' => 'SDIG'],
            ['rank_name' => 'WSDIG'],
            ['rank_name' => 'DIG'],
            ['rank_name' => 'WDIG'],
            ['rank_name' => 'SSP'],
            ['rank_name' => 'WSSP'],
            ['rank_name' => 'SP'],
            ['rank_name' => 'WSP'],
            ['rank_name' => 'ASP'],
            ['rank_name' => 'WASP'],
            ['rank_name' => 'CI'],
            ['rank_name' => 'WCI'],
            ['rank_name' => 'IP'],
            ['rank_name' => 'WIP'],
            ['rank_name' => 'SI'],
            ['rank_name' => 'WSI'],
            ['rank_name' => 'PS'],
            ['rank_name' => 'WPS'],
            ['rank_name' => 'PC'],
            ['rank_name' => 'WPC'],
            ['rank_name' => 'PSD'],
            ['rank_name' => 'PCD'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ranks_english');
    }
};
