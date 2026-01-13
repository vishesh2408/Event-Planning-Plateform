<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Only add the column if it doesn't already exist (safe for duplicate migrations)
        if (!Schema::hasColumn('events', 'title')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('title')->after('id'); // Add 'after' if you want it in a specific position
            });
        }
    }
    
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
    
};
