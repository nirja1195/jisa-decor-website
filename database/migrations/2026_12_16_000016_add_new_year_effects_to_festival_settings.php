<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'new_year_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('new_year_effects')->nullable()->after('independence_day_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'new_year_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('new_year_effects');
            });
        }
    }
};
