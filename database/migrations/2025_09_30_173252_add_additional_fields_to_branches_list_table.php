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
        Schema::table('branches_list', function (Blueprint $table) {
            $table->string('branch_location_sinhala')->nullable()->after('branch_name_sinhala');
            $table->string('branch_location_english')->nullable()->after('branch_location_sinhala');
            $table->string('branch_code')->unique()->nullable()->after('branch_location_english');
            $table->string('branch_email')->unique()->nullable()->after('branch_code');
            $table->string('branch_telephone')->nullable()->after('branch_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches_list', function (Blueprint $table) {
            $table->dropColumn([
                'branch_location_sinhala',
                'branch_location_english',
                'branch_code',
                'branch_email',
                'branch_telephone'
            ]);
        });
    }
};
