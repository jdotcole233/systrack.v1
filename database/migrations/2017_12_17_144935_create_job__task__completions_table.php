<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobTaskCompletionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job__task__completions', function (Blueprint $table) {
            $table->increments('job_task_completion_id');
            $table->integer('task_id')->length(10)->unsigned();
            $table->integer('job_assignment_id')->length(10)->unsigned();
            $table->string('status', 40);
            $table->text('comments');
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
        Schema::dropIfExists('job__task__completions');
    }
}
