<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_messages', 'status')) {
                $table->enum('status', ['new', 'read', 'replied'])->default('new')->after('message');
            }

            if (!Schema::hasColumn('contact_messages', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('status');
            }

            if (!Schema::hasColumn('contact_messages', 'replied_at')) {
                $table->timestamp('replied_at')->nullable()->after('admin_reply');
            }
        });

        if (Schema::hasColumn('contact_messages', 'read_at') && Schema::hasColumn('contact_messages', 'status')) {
            DB::table('contact_messages')
                ->whereNotNull('read_at')
                ->where('status', 'new')
                ->update(['status' => 'read']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            if (Schema::hasColumn('contact_messages', 'replied_at')) {
                $table->dropColumn('replied_at');
            }

            if (Schema::hasColumn('contact_messages', 'admin_reply')) {
                $table->dropColumn('admin_reply');
            }

            if (Schema::hasColumn('contact_messages', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
