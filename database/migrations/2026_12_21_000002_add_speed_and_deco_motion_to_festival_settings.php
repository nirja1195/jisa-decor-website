<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('festival_settings')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('festival_settings', 'decorative_motion')) {
                    $table->string('decorative_motion', 20)->default('static')->after('show_decorations');
                }
            });

            DB::table('festival_settings')->update([
                'particle_density' => 'very_low',
                'animation_intensity' => 'very_low',
                'animation_speed' => 'slow',
                'show_decorations' => true,
                'decorative_motion' => 'static',
                'content_protection' => true,
                'allow_over_content' => false,
                'mobile_animation_mode' => 'minimal',
                'mobile_enabled' => true,
                'reduce_motion_support' => true,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings') && Schema::hasColumn('festival_settings', 'decorative_motion')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                $table->dropColumn('decorative_motion');
            });
        }
    }
};
