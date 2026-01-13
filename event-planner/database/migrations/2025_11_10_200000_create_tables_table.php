<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('tables')) {
            Schema::create('tables', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->constrained()->onDelete('cascade');
                $table->string('name')->nullable();
                $table->unsignedInteger('seats_count')->default(8);
                $table->json('meta')->nullable();
                $table->timestamps();
            });
        } else {
            // If a lightweight/older migration created a bare table, add missing columns
            if (!Schema::hasColumn('tables', 'event_id')) {
                Schema::table('tables', function (Blueprint $table) {
                    $table->foreignId('event_id')->constrained()->onDelete('cascade');
                });
            }
            if (!Schema::hasColumn('tables', 'name')) {
                Schema::table('tables', function (Blueprint $table) {
                    $table->string('name')->nullable();
                });
            }
            if (!Schema::hasColumn('tables', 'seats_count')) {
                Schema::table('tables', function (Blueprint $table) {
                    $table->unsignedInteger('seats_count')->default(8);
                });
            }
            if (!Schema::hasColumn('tables', 'meta')) {
                Schema::table('tables', function (Blueprint $table) {
                    $table->json('meta')->nullable();
                });
            }
            if (!Schema::hasColumn('tables', 'created_at') || !Schema::hasColumn('tables', 'updated_at')) {
                Schema::table('tables', function (Blueprint $table) {
                    $table->timestamps();
                });
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('tables');
    }
};
