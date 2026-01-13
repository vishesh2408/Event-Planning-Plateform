<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('table_guests')) {
            Schema::create('table_guests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('table_id')->constrained('tables')->onDelete('cascade');
                $table->foreignId('guest_id')->constrained()->onDelete('cascade');
                $table->unsignedInteger('seat_number')->nullable();
                $table->timestamps();

                $table->unique(['table_id', 'seat_number']);
                $table->unique(['table_id', 'guest_id']);
            });
        } else {
            // older migration created a bare table - add missing columns safely
            if (!Schema::hasColumn('table_guests', 'table_id')) {
                Schema::table('table_guests', function (Blueprint $table) {
                    $table->foreignId('table_id')->constrained('tables')->onDelete('cascade');
                });
            }
            if (!Schema::hasColumn('table_guests', 'guest_id')) {
                Schema::table('table_guests', function (Blueprint $table) {
                    $table->foreignId('guest_id')->constrained()->onDelete('cascade');
                });
            }
            if (!Schema::hasColumn('table_guests', 'seat_number')) {
                Schema::table('table_guests', function (Blueprint $table) {
                    $table->unsignedInteger('seat_number')->nullable();
                });
            }
            if (!Schema::hasColumn('table_guests', 'created_at') || !Schema::hasColumn('table_guests', 'updated_at')) {
                Schema::table('table_guests', function (Blueprint $table) {
                    $table->timestamps();
                });
            }
            // add unique constraints if missing
            // Note: SQLite does not support adding unique indexes with the same name easily in all versions; do best-effort
            try {
                Schema::table('table_guests', function (Blueprint $table) {
                    $table->unique(['table_id', 'seat_number']);
                    $table->unique(['table_id', 'guest_id']);
                });
            } catch (\Exception $e) {
                // ignore if constraints cannot be added during tests
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('table_guests');
    }
};
