<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMgrEmpInteractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mgr__emp__interacts', function (Blueprint $table) {
            $table->increments('mgr_emp_id');
            $table->integer('manager_id')->length(10)->unsigned();
            $table->text('message');
            $table->text('response');
            $table->integer('emp_id')->length(10)->unsigned();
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
        Schema::dropIfExists('mgr__emp__interacts');
    }
}
