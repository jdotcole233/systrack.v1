<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
             $table->increments('emp_id');
            $table->string('first_name', 50);
            $table->string('other_name', 50)->nullable();
            $table->string('last_name');
            $table->enum('gender', [ 'FEMALE', 'MALE']);
            $table->string('contact_number',15);
            $table->string('position',40);
            $table->string('address',30)->unique()->nullable();
            $table->string('company_email',30)->unique()->nullable();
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
        Schema::dropIfExists('employees');
    }
}
