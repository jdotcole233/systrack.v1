<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobAssignmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job__assignments', function (Blueprint $table) {
            $table->increments('job_assignment_id');
            $table->integer('emp_id')->length(10)->unsigned();
            $table->integer('job_request_id');
            $table->string('assignment_status', 25);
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
        Schema::dropIfExists('job__assignments');
    }
}
