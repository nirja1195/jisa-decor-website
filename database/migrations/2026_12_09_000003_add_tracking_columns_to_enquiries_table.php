<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->boolean('is_read')->default(false)->after('status');
            $table->timestamp('read_at')->nullable()->after('is_read');
            $table->boolean('is_connected')->default(false)->after('read_at');
            $table->timestamp('connected_at')->nullable()->after('is_connected');
            $table->boolean('is_replied')->default(false)->after('connected_at');
            $table->timestamp('replied_at')->nullable()->after('is_replied');
            $table->timestamp('reminder_at')->nullable()->after('replied_at');
            $table->text('admin_notes')->nullable()->after('reminder_at');
        });

        // Backfill flags for any existing contacted/resolved enquiries
        DB::table('enquiries')->where('status', 'contacted')->update([
            'is_read' => true,
            'is_connected' => true,
        ]);

        DB::table('enquiries')->where('status', 'resolved')->update([
            'is_read' => true,
            'is_connected' => true,
            'is_replied' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn([
                'is_read',
                'read_at',
                'is_connected',
                'connected_at',
                'is_replied',
                'replied_at',
                'reminder_at',
                'admin_notes',
            ]);
        });
    }
};
