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
        Schema::create('commission_slabs', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->decimal('min_range', 15, 2)->default(0.00);
            $table->decimal('max_range', 15, 2)->default(0.00);
            $table->decimal('retailer_comm', 10, 2)->default(0.00);
            $table->decimal('distributor_comm', 10, 2)->default(0.00);
            $table->enum('comm_type', ['flat', 'percentage'])->default('flat');
            $table->boolean('status')->default(true);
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
        Schema::dropIfExists('commission_slabs');
    }
};
