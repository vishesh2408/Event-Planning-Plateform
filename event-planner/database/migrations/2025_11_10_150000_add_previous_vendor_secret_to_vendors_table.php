<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('previous_vendor_secret')->nullable()->after('vendor_secret');
            $table->timestamp('previous_vendor_secret_expires_at')->nullable()->after('previous_vendor_secret');
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['previous_vendor_secret', 'previous_vendor_secret_expires_at']);
        });
    }
};
