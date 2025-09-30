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
        Schema::table('officers', function (Blueprint $table) {
            $table->unsignedBigInteger('quarters_id')->nullable()->after('barracks_id');
            $table->foreign('quarters_id')->references('id')->on('police_quarters_list')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officers', function (Blueprint $table) {
            $table->dropForeign(['quarters_id']);
            $table->dropColumn('quarters_id');
        });
    }
};
