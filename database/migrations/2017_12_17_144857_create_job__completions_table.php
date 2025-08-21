<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobCompletionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job__completions', function (Blueprint $table) {
            $table->increments('job_completion_id');
            $table->integer('job_request_id')->length(10)->unsigned();
            $table->integer('job_assignment_id')->length(10)->unsigned();
            $table->text('comment')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job__completions');
    }
}
