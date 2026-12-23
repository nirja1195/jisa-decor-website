<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings') && !Schema::hasColumn('festival_settings', 'raksha_bandhan_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->json('raksha_bandhan_effects')->nullable()->after('rath_yatra_effects');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'raksha_bandhan_effects')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('raksha_bandhan_effects');
            });
        }
    }
};
