<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                if (! Schema::hasColumn('expenses', 'event_id')) {
                    $table->unsignedBigInteger('event_id')->nullable()->after('id');
                }
                if (! Schema::hasColumn('expenses', 'budget_id')) {
                    $table->unsignedBigInteger('budget_id')->nullable()->after('event_id');
                }
                if (! Schema::hasColumn('expenses', 'vendor_id')) {
                    $table->unsignedBigInteger('vendor_id')->nullable()->after('budget_id');
                }
                if (! Schema::hasColumn('expenses', 'amount')) {
                    $table->decimal('amount', 10, 2)->default(0.00)->after('vendor_id');
                }
                if (! Schema::hasColumn('expenses', 'description')) {
                    $table->text('description')->nullable()->after('amount');
                }
                if (! Schema::hasColumn('expenses', 'expense_date')) {
                    $table->date('expense_date')->nullable()->after('description');
                }
                if (! Schema::hasColumn('expenses', 'receipt_path')) {
                    $table->string('receipt_path')->nullable()->after('expense_date');
                }

                // Foreign keys (if tables exist)
                if (Schema::hasTable('events')) {
                    $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
                }
                if (Schema::hasTable('budgets')) {
                    $table->foreign('budget_id')->references('id')->on('budgets')->onDelete('set null');
                }
                if (Schema::hasTable('vendors')) {
                    $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                if (Schema::hasColumn('expenses', 'event_id')) {
                    $table->dropForeign(['event_id']);
                    $table->dropColumn('event_id');
                }
                if (Schema::hasColumn('expenses', 'budget_id')) {
                    $table->dropForeign(['budget_id']);
                    $table->dropColumn('budget_id');
                }
                if (Schema::hasColumn('expenses', 'vendor_id')) {
                    $table->dropForeign(['vendor_id']);
                    $table->dropColumn('vendor_id');
                }
                foreach (['amount','description','expense_date','receipt_path'] as $col) {
                    if (Schema::hasColumn('expenses', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
