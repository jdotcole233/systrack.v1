<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJobRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job__requests', function (Blueprint $table) {
            $table->increments('job_request_id');
            $table->integer('job_id')->length(10)->unsigned();
            $table->integer('client_id')->length(10)->unsigned();
            $table->enum('job_request_priority',['VERY HIGH','HIGH','MEDIUM','LOW']);
            $table->string('reference_number', 8);
            $table->string('status', 25);
            $table->text('details');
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
        Schema::dropIfExists('job__requests');
    }
}
