<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budgets') && ! Schema::hasColumn('budgets', 'event_id')) {
            Schema::table('budgets', function (Blueprint $table) {
                $table->unsignedBigInteger('event_id')->nullable()->after('id');
                // preserve user_id for backward-compat but prefer event_id
                $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('budgets') && Schema::hasColumn('budgets', 'event_id')) {
            Schema::table('budgets', function (Blueprint $table) {
                $table->dropForeign(['event_id']);
                $table->dropColumn('event_id');
            });
        }
    }
};
