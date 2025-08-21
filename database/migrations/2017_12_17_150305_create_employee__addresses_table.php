<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeeAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee__addresses', function (Blueprint $table) {
            $table->increments('address_id');
            $table->integer('emp_id')->length(10)->unsigned();
            $table->string('street', 40);
            $table->string('surburb', 40);
            $table->string('region', 40);
            $table->string('country', 40);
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
        Schema::dropIfExists('employee__addresses');
    }
}
