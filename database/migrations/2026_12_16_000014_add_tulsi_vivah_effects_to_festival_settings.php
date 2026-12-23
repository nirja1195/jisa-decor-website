<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'tulsi_vivah_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('tulsi_vivah_effects')->nullable()->after('bhai_dooj_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'tulsi_vivah_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('tulsi_vivah_effects');
            });
        }
    }
};
