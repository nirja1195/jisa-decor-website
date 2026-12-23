<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'vasant_panchami_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('vasant_panchami_effects')->nullable()->after('sankranti_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'vasant_panchami_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('vasant_panchami_effects');
            });
        }
    }
};
