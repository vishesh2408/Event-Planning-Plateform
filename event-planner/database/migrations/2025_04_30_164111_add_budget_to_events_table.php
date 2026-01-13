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
    if (!Schema::hasColumn('events', 'budget')) {
        Schema::table('events', function (Blueprint $table) {
            $table->decimal('budget', 12, 2)->nullable()->after('user_id'); // Or after any relevant column
        });
    }
}

public function down()
{
    Schema::table('events', function (Blueprint $table) {
        $table->dropColumn('budget');
    });
}

   
};
