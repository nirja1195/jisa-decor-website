<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'janmashtami_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('janmashtami_effects')->nullable()->after('raksha_bandhan_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'janmashtami_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('janmashtami_effects');
            });
        }
    }
};
