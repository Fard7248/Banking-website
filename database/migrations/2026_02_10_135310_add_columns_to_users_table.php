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
        Schema::table('users', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('role')->default('retailer')->after('phone'); // admin, distributor, retailer
            $table->string('status')->default('active')->after('role'); // active, blocked, inactive
            $table->unsignedBigInteger('parent_id')->nullable()->after('status');
            $table->string('profile_pic')->nullable();
            $table->boolean('two_factor_enabled')->default(false);
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();

            $table->foreign('parent_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
