<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment__transactions', function (Blueprint $table) {
            $table->increments('payment_trans_id');
            $table->integer('client_id')->length(10)->unsigned();
            $table->integer('job_request_id')->length(10)->unsigned();
            $table->date('payment_date');
            $table->time('payment_time');
            $table->enum('payment_status', ['initial payment', 'part payment', 'complete payment']);
            $table->string('mode_of_payment', 40);
            $table->double('amount_paid',40,5);
            $table->double('amount_deficit',40,5);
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
        Schema::dropIfExists('payment__transactions');
    }
}
