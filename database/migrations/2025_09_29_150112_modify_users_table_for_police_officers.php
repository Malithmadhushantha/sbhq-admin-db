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
        Schema::table('users', function (Blueprint $table) {
            // Add new columns for police officers
            $table->string('rank')->after('id');
            $table->string('regiment_number')->unique()->after('rank');
            $table->string('name_with_initials')->after('regiment_number');
            $table->foreignId('branch_id')->constrained('branches_list')->after('name_with_initials');
            $table->string('phone_number')->nullable()->after('email');
            $table->string('profile_picture')->nullable()->after('phone_number');

            // Modify existing name column
            $table->string('name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn([
                'rank',
                'regiment_number',
                'name_with_initials',
                'branch_id',
                'phone_number',
                'profile_picture'
            ]);
        });
    }
};
