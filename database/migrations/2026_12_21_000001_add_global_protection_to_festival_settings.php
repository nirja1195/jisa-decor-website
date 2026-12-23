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
                if (!Schema::hasColumn('festival_settings', 'content_protection')) {
                    $table->boolean('content_protection')->default(true)->after('show_decorations');
                }
                if (!Schema::hasColumn('festival_settings', 'allow_over_content')) {
                    $table->boolean('allow_over_content')->default(false)->after('content_protection');
                }
                if (!Schema::hasColumn('festival_settings', 'mobile_animation_mode')) {
                    $table->string('mobile_animation_mode', 20)->default('minimal')->after('mobile_enabled');
                }
                if (!Schema::hasColumn('festival_settings', 'reduce_motion_support')) {
                    $table->boolean('reduce_motion_support')->default(true)->after('allow_over_content');
                }
            });

            DB::table('festival_settings')->update([
                'particle_density' => 'very_low',
                'animation_intensity' => 'subtle',
                'content_protection' => true,
                'allow_over_content' => false,
                'mobile_animation_mode' => 'minimal',
                'reduce_motion_support' => true,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('festival_settings')) {
            Schema::table('festival_settings', function (Blueprint $table) {
                foreach (['content_protection', 'allow_over_content', 'mobile_animation_mode', 'reduce_motion_support'] as $col) {
                    if (Schema::hasColumn('festival_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
