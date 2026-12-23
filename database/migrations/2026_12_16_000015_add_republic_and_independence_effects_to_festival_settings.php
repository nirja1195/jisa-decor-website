<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('festival_settings', 'republic_day_effects')) {
                    $table->json('republic_day_effects')->nullable()->after('tulsi_vivah_effects');
                }
                if (!Schema::hasColumn('festival_settings', 'independence_day_effects')) {
                    $table->json('independence_day_effects')->nullable()->after('republic_day_effects');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('festival_settings', 'republic_day_effects')) {
                    $cols[] = 'republic_day_effects';
                }
                if (Schema::hasColumn('festival_settings', 'independence_day_effects')) {
                    $cols[] = 'independence_day_effects';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
