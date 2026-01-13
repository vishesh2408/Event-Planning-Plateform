<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('tables') && !Schema::hasColumn('tables', 'deleted_at')) {
            Schema::table('tables', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('tables') && Schema::hasColumn('tables', 'deleted_at')) {
            Schema::table('tables', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
