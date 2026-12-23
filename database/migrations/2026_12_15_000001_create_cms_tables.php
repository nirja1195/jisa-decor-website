<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 120)->unique();
                $table->string('group', 50)->default('general');
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('home_sections')) {
            Schema::create('home_sections', function (Blueprint $table) {
                $table->id();
                $table->string('section_key', 80)->unique();
                $table->string('name', 120);
                $table->string('eyebrow', 255)->nullable();
                $table->string('title', 255)->nullable();
                $table->string('subtitle', 255)->nullable();
                $table->text('description')->nullable();
                $table->string('button_text', 120)->nullable();
                $table->string('button_url', 255)->nullable();
                $table->string('image_path', 255)->nullable();
                $table->string('secondary_image_path', 255)->nullable();
                $table->json('items')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->id();
                $table->text('quote');
                $table->string('author_name', 120)->nullable();
                $table->string('author_role', 120)->nullable();
                $table->unsignedTinyInteger('rating')->default(5);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('banners') && !Schema::hasColumn('banners', 'video_path')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->string('video_path')->nullable()->after('thumb_path');
            });
        }

        if (Schema::hasTable('categories') && !Schema::hasColumn('categories', 'hero_image_path')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('hero_image_path')->nullable()->after('hover_image_path');
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'meta_title')) {
                    $table->string('meta_title')->nullable()->after('is_active');
                }
                if (!Schema::hasColumn('products', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'video_path')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('video_path');
            });
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'hero_image_path')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('hero_image_path');
            });
        }

        Schema::dropIfExists('testimonials');
    }
};
