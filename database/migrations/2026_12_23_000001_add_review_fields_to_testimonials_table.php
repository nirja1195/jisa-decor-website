<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('testimonials')) {
            return;
        }

        Schema::table('testimonials', function (Blueprint $table) {
            if (!Schema::hasColumn('testimonials', 'photo_path')) {
                $table->string('photo_path', 500)->nullable()->after('author_role');
            }
            if (!Schema::hasColumn('testimonials', 'product_name')) {
                $table->string('product_name', 160)->nullable()->after('rating');
            }
            if (!Schema::hasColumn('testimonials', 'review_date')) {
                $table->date('review_date')->nullable()->after('product_name');
            }
            if (!Schema::hasColumn('testimonials', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('is_active');
            }
            if (!Schema::hasColumn('testimonials', 'is_visible')) {
                $table->boolean('is_visible')->default(true)->after('is_featured');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('testimonials')) {
            return;
        }

        Schema::table('testimonials', function (Blueprint $table) {
            foreach (['photo_path', 'product_name', 'review_date', 'is_featured', 'is_visible'] as $col) {
                if (Schema::hasColumn('testimonials', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
