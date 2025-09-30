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
        Schema::create('sb_units', function (Blueprint $table) {
            $table->id();
            $table->string('province'); // යුනිට් එක අයත් පළාත
            $table->string('unit_code')->unique(); // යුනිට් කෝඩ් එක
            $table->string('unit_name_sinhala'); // යුනිට් එකේ නම සිංහලෙන්
            $table->string('unit_name_english'); // යුනිට් එකේ නම ඉංග්‍රීසියෙන්
            $table->string('unit_telephone'); // යුනිට් එකේ දුරකථන අංකය
            $table->string('unit_email')->unique(); // යුනිට් එකේ ඊමේල් ලිපිනය
            $table->string('officer_in_charge_rank_name'); // ස්ථානාධිපතිගේ නිලය හා නම
            $table->string('officer_in_charge_telephone'); // ස්ථානාධිපතිගේ දුරකථන අංකය
            $table->enum('under_provincial_oic', ['ඔව්', 'නැත']); // පළාත් ඕ අයිසි යටතේ ද
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sb_units');
    }
};
