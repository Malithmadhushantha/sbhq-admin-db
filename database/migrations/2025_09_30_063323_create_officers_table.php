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
        Schema::create('officers', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->foreignId('sinhala_rank_id')->constrained('sinhala_ranks');
            $table->string('office_number')->unique();
            $table->string('full_name_sinhala');
            $table->string('name_with_initials_sinhala');
            $table->string('attached_location');
            $table->foreignId('branch_id')->constrained('branches_list');
            $table->string('attached_duty');
            $table->text('other_notes')->nullable();

            // Contact Information
            $table->string('whatsapp_number');
            $table->string('mobile_number');
            $table->string('email_address');

            // Address Information
            $table->text('permanent_address');
            $table->string('permanent_address_police_division');
            $table->text('temporary_address');
            $table->string('temporary_address_police_division');

            // Duty Reporting
            $table->string('duty_reporting_from');
            $table->foreignId('barracks_id')->nullable()->constrained('barracks');

            // Status Information
            $table->string('duty_status');
            $table->string('availability_for_other_duty');

            // Personal Information
            $table->date('date_of_birth');
            $table->string('national_id');
            $table->date('service_joining_date');
            $table->string('police_id_number');
            $table->string('widow_orphan_number')->nullable();
            $table->string('academic_status');
            $table->string('marital_status');
            $table->string('ethnicity');
            $table->string('religion');
            $table->string('blood_type');

            // Officer Status
            $table->string('officer_status');
            $table->string('officer_availability_status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers');
    }
};
