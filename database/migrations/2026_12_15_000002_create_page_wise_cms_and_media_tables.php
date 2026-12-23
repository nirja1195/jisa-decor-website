<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cms_pages')) {
            Schema::create('cms_pages', function (Blueprint $table) {
                $table->id();
                $table->string('slug', 80)->unique();
                $table->string('name', 120);
                $table->string('route_name', 120)->nullable();
                $table->string('public_url', 255)->nullable();
                $table->string('meta_title', 255)->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('cms_page_sections')) {
            Schema::create('cms_page_sections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cms_page_id')->constrained('cms_pages')->cascadeOnDelete();
                $table->string('section_key', 100);
                $table->string('name', 120);
                $table->string('eyebrow', 255)->nullable();
                $table->string('title', 255)->nullable();
                $table->string('subtitle', 255)->nullable();
                $table->longText('description')->nullable();
                $table->string('button_text', 120)->nullable();
                $table->string('button_url', 255)->nullable();
                $table->string('secondary_button_text', 120)->nullable();
                $table->string('secondary_button_url', 255)->nullable();
                $table->string('image_path', 255)->nullable();
                $table->string('mobile_image_path', 255)->nullable();
                $table->string('secondary_image_path', 255)->nullable();
                $table->string('video_path', 255)->nullable();
                $table->string('image_alt', 255)->nullable();
                $table->json('settings')->nullable();
                $table->json('items')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(['cms_page_id', 'section_key']);
            });
        }

        if (!Schema::hasTable('media_assets')) {
            Schema::create('media_assets', function (Blueprint $table) {
                $table->id();
                $table->string('filename', 255);
                $table->string('original_name', 255)->nullable();
                $table->string('path', 255)->unique();
                $table->string('mime_type', 100)->nullable();
                $table->string('media_type', 20)->default('image'); // image, video
                $table->unsignedBigInteger('size_bytes')->default(0);
                $table->unsignedInteger('width')->nullable();
                $table->unsignedInteger('height')->nullable();
                $table->string('alt_text', 255)->nullable();
                $table->string('title', 255)->nullable();
                $table->string('folder', 100)->default('cms');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
        Schema::dropIfExists('cms_page_sections');
        Schema::dropIfExists('cms_pages');
    }
};
