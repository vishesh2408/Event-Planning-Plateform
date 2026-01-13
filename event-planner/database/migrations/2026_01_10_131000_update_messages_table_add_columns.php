<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                if (! Schema::hasColumn('messages', 'event_id')) {
                    $table->unsignedBigInteger('event_id')->nullable()->index()->after('id');
                }
                if (! Schema::hasColumn('messages', 'recipient_type')) {
                    $table->string('recipient_type')->nullable()->after('event_id');
                }
                if (! Schema::hasColumn('messages', 'recipient_id')) {
                    $table->unsignedBigInteger('recipient_id')->nullable()->after('recipient_type');
                }
                if (! Schema::hasColumn('messages', 'subject')) {
                    $table->string('subject')->nullable()->after('recipient_id');
                }
                if (! Schema::hasColumn('messages', 'message')) {
                    $table->text('message')->nullable()->after('subject');
                }
                if (! Schema::hasColumn('messages', 'sender_type')) {
                    $table->string('sender_type')->nullable()->after('message');
                }
                if (! Schema::hasColumn('messages', 'sender_id')) {
                    $table->unsignedBigInteger('sender_id')->nullable()->after('sender_type');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                if (Schema::hasColumn('messages', 'sender_id')) {
                    $table->dropColumn('sender_id');
                }
                if (Schema::hasColumn('messages', 'sender_type')) {
                    $table->dropColumn('sender_type');
                }
                if (Schema::hasColumn('messages', 'message')) {
                    $table->dropColumn('message');
                }
                if (Schema::hasColumn('messages', 'subject')) {
                    $table->dropColumn('subject');
                }
                if (Schema::hasColumn('messages', 'recipient_id')) {
                    $table->dropColumn('recipient_id');
                }
                if (Schema::hasColumn('messages', 'recipient_type')) {
                    $table->dropColumn('recipient_type');
                }
                if (Schema::hasColumn('messages', 'event_id')) {
                    $table->dropColumn('event_id');
                }
            });
        }
    }
};
