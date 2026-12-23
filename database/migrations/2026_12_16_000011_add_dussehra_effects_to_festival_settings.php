<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'dussehra_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('dussehra_effects')->nullable()->after('navratri_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'dussehra_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('dussehra_effects');
            });
        }
    }
};
