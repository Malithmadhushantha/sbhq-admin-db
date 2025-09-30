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
        Schema::create('branches_list', function (Blueprint $table) {
            $table->id();
            $table->string('branch_name')->unique();
            $table->string('branch_name_sinhala');
            $table->timestamps();
        });

        // Insert the branch data with Sinhala names
        DB::table('branches_list')->insert([
            ['branch_name' => 'Admin Branch', 'branch_name_sinhala' => 'පාලන අංශය'],
            ['branch_name' => 'Transport Branch', 'branch_name_sinhala' => 'ප්‍රවාහන අංශය'],
            ['branch_name' => 'Logistics Branch', 'branch_name_sinhala' => 'ප්‍රවර්ථන අංශය'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches_list');
    }
};
