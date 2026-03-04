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
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('category')->default('info')->after('type'); // info, alert, offer, transaction
            $table->string('image')->nullable()->after('message');
            $table->json('delivery_channels')->nullable()->after('category'); // push, email, sms
            $table->string('source')->default('system')->after('delivery_channels'); // admin, system
        });
    }

    public function down()
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['category', 'image', 'delivery_channels', 'source']);
        });
    }
};
