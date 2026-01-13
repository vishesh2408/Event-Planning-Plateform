<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rsvps')) {
            Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->string('token')->nullable();
            $table->string('email')->nullable();
            $table->string('name')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, declined
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('guest_id')->references('id')->on('guests')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
