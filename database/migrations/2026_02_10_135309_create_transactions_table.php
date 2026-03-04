<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('txid')->unique();
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 16, 2);
            $table->decimal('before_balance', 16, 2);
            $table->decimal('after_balance', 16, 2);
            $table->string('type'); // credit, debit
            $table->string('service_type')->nullable(); // aeps, dmt, bbps, etc.
            $table->string('status')->default('success'); // success, failed, pending
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
