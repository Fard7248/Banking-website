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
        Schema::create('api_settings', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('type'); // whatsapp, sms, pg, account_opening
            $table->string('provider'); // razorpay, cashfree, msg91, etc.
            $table->text('credentials'); // Encrypted JSON
            $table->string('webhook_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('extra_config')->nullable();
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
        Schema::dropIfExists('api_settings');
    }
};
