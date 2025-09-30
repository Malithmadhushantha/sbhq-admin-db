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
            $table->date('special_bureau_attachment_date')->nullable()->after('service_joining_date');
            $table->date('special_bureau_hq_attachment_date')->nullable()->after('special_bureau_attachment_date');
            $table->date('branch_attachment_date')->nullable()->after('special_bureau_hq_attachment_date');
            $table->date('current_rank_date')->nullable()->after('branch_attachment_date');
            $table->date('service_confirmation_date')->nullable()->after('current_rank_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('officers', function (Blueprint $table) {
            $table->dropColumn([
                'special_bureau_attachment_date',
                'special_bureau_hq_attachment_date',
                'branch_attachment_date',
                'current_rank_date',
                'service_confirmation_date'
            ]);
        });
    }
};
