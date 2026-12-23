<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('blogs');

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'is_best_selling')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('is_best_selling');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'is_best_selling')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_best_selling')->default(false)->after('is_featured');
            });
        }
    }
};
