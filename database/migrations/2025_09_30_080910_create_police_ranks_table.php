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
        Schema::create('police_ranks', function (Blueprint $table) {
            $table->id();
            $table->string('sinhala_rank');
            $table->string('english_rank');
            $table->integer('rank_order');
            $table->timestamps();
        });

        // Insert the rank data
        DB::table('police_ranks')->insert([
            ['sinhala_rank' => 'ජ්‍යෙ.නි.පො.ප.', 'english_rank' => 'SDIG', 'rank_order' => 1],
            ['sinhala_rank' => 'කා.ජ්‍යෙ.නි.පො.ප.', 'english_rank' => 'WSDIG', 'rank_order' => 2],
            ['sinhala_rank' => 'නි.පො.ප.', 'english_rank' => 'DIG', 'rank_order' => 3],
            ['sinhala_rank' => 'කා.නි.පො.ප.', 'english_rank' => 'WDIG', 'rank_order' => 4],
            ['sinhala_rank' => 'ජ්‍යෙ.පො.අ.', 'english_rank' => 'SSP', 'rank_order' => 5],
            ['sinhala_rank' => 'කා.ජ්‍යෙ.පො.අ.', 'english_rank' => 'WSSP', 'rank_order' => 6],
            ['sinhala_rank' => 'පො.අ.', 'english_rank' => 'SP', 'rank_order' => 7],
            ['sinhala_rank' => 'කා.පො.අ.', 'english_rank' => 'WSP', 'rank_order' => 8],
            ['sinhala_rank' => 'ස.පො.අ.', 'english_rank' => 'ASP', 'rank_order' => 9],
            ['sinhala_rank' => 'කා.ස.පො.අ.', 'english_rank' => 'WASP', 'rank_order' => 10],
            ['sinhala_rank' => 'ප්‍ර.පො.ප.', 'english_rank' => 'CI', 'rank_order' => 11],
            ['sinhala_rank' => 'කා.ප්‍ර.පො.ප.', 'english_rank' => 'WCI', 'rank_order' => 12],
            ['sinhala_rank' => 'පො.ප.', 'english_rank' => 'IP', 'rank_order' => 13],
            ['sinhala_rank' => 'කා.පො.ප.', 'english_rank' => 'WIP', 'rank_order' => 14],
            ['sinhala_rank' => 'උ.පො.ප.', 'english_rank' => 'SI', 'rank_order' => 15],
            ['sinhala_rank' => 'කා.උ.පො.ප.', 'english_rank' => 'WSI', 'rank_order' => 16],
            ['sinhala_rank' => 'පො.සැ.', 'english_rank' => 'PS', 'rank_order' => 17],
            ['sinhala_rank' => 'කා.පො.සැ.', 'english_rank' => 'WPS', 'rank_order' => 18],
            ['sinhala_rank' => 'පො.කො.', 'english_rank' => 'PC', 'rank_order' => 19],
            ['sinhala_rank' => 'කා.පො.කො.', 'english_rank' => 'WPC', 'rank_order' => 20],
            ['sinhala_rank' => 'පො.සැ.රි.', 'english_rank' => 'PSD', 'rank_order' => 21],
            ['sinhala_rank' => 'පො.කො.රි.', 'english_rank' => 'PCD', 'rank_order' => 22],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('police_ranks');
    }
};
