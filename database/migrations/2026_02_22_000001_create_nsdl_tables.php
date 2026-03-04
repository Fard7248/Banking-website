<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nsdl_agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('bc_agentid')->nullable()->unique();
            $table->string('request_id')->nullable();
            $table->string('status')->default('PENDING');
            $table->string('shop_name')->nullable();
            $table->string('pancard')->nullable();
            $table->json('details')->nullable();
            $table->timestamps();
        });

        Schema::create('nsdl_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The agent who opened the account
            $table->string('request_id')->unique();
            $table->string('account_type')->nullable(); // 1 = Savings, 2 = Current
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('pancard')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('status')->default('INITIATED');
            $table->text('rejection_reason')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nsdl_accounts');
        Schema::dropIfExists('nsdl_agents');
    }
};
