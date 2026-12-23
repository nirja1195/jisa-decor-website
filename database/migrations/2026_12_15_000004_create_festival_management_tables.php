<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('festivals')) {
            Schema::create('festivals', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 100)->unique();
                $table->string('name', 120);
                $table->string('category', 40)->default('indian'); // general, national, indian, religious, special, custom
                $table->string('preset_key', 60)->default('sparkles');
                $table->text('description')->nullable();
                $table->string('icon', 255)->nullable();
                $table->string('banner_image_path', 255)->nullable();
                $table->string('decoration_image_path', 255)->nullable();
                $table->string('theme_primary_color', 20)->default('#E87512');
                $table->string('theme_secondary_color', 20)->default('#174C36');
                $table->string('theme_accent_color', 20)->default('#D6A64F');
                $table->string('animation_type', 40)->default('sparkles');
                $table->string('default_speed', 20)->default('medium');
                $table->string('default_intensity', 20)->default('medium');
                $table->string('greeting_badge', 120)->nullable();
                $table->string('greeting_message', 255)->nullable();
                $table->boolean('is_custom')->default(false);
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('festival_settings')) {
            Schema::create('festival_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('active_festival_id')->nullable()->constrained('festivals')->nullOnDelete();
                $table->boolean('manual_override')->default(true);
                $table->boolean('animations_enabled')->default(true);
                $table->string('animation_intensity', 20)->default('medium'); // low, medium, high
                $table->string('animation_speed', 20)->default('medium'); // slow, medium, fast
                $table->unsignedInteger('particle_count')->default(24);
                $table->string('particle_density', 20)->default('medium'); // low, medium, high
                $table->unsignedInteger('animation_duration')->default(12); // seconds
                $table->boolean('desktop_enabled')->default(true);
                $table->boolean('mobile_enabled')->default(true);
                $table->boolean('show_decorations')->default(true);
                $table->unsignedBigInteger('config_version')->default(1);
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('festival_schedules')) {
            Schema::create('festival_schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('festival_id')->constrained('festivals')->cascadeOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->boolean('auto_activate')->default(true);
                $table->boolean('auto_deactivate')->default(true);
                $table->boolean('is_active')->default(true);
                $table->integer('priority')->default(10);
                $table->string('notes', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('festival_schedules');
        Schema::dropIfExists('festival_settings');
        Schema::dropIfExists('festivals');
    }
};
