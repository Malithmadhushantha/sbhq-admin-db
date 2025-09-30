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
        Schema::create('police_quarters_list', function (Blueprint $table) {
            $table->id();
            $table->string('quarters_name_sinhala');
            $table->string('location_sinhala');
            $table->string('quarters_name_english');
            $table->string('location_english');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('police_quarters_list');
    }
};
