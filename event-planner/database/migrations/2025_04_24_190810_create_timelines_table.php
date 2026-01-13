<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimelinesTable extends Migration
{
	public function up()
	{
		// This migration is a duplicate in this project. To avoid creating the
		// 'timelines' table twice, we'll skip creation if it already exists.
		if (Schema::hasTable('timelines')) {
			return;
		}

		Schema::create('timelines', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('event_id');
			$table->string('task');
			$table->dateTime('start_time');
			$table->dateTime('end_time');
			$table->text('note')->nullable();
			$table->timestamps();

			// Foreign key for events
			$table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
		});
	}

	public function down()
	{
		Schema::dropIfExists('timelines');
	}
}
