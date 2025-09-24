<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJudulTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('ta_judul', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('nim', 15);
			$table->string('angkatan', 4);
			$table->string('name');
			$table->string('title');
			$table->tinyInteger('change_status')->default(1);
			$table->text('abstract');
			$table->text('abstract_en');
			$table->timestamps();
			$table->softDeletes();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('ta_judul');
	}

}
