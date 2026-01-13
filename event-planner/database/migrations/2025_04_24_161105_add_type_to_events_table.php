<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    

    public function up(): void
{
    Schema::table('events', function (Blueprint $table) {
        $table->string('type')->nullable(); // or not nullable if you want to enforce it
    });
}

public function down(): void
{
    Schema::table('events', function (Blueprint $table) {
        $table->dropColumn('type');
    });
}

};
