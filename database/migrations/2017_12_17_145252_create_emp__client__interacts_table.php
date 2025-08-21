<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmpClientInteractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('emp__client__interacts', function (Blueprint $table) {
            $table->increments('emp_client_int_id');
            $table->integer('emp_id')->length(10)->unsigned();
            $table->integer('client_id')->length(10)->unsigned();
            $table->text('message');
            $table->text('response');
            $table->string('message_status');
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
        Schema::dropIfExists('emp__client__interacts');
    }
}
