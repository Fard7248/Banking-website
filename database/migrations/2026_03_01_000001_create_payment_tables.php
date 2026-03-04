<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Payment Methods Table
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., BharatPay, Razorpay, CustomUPI
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->json('credentials')->nullable();
            $table->json('supported_methods')->nullable(); // upi_intent, upi_collect, qr, etc.
            $table->timestamps();
        });

        // 2. Subscriptions Table (Recurring Billing)
        Schema::create('payment_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('plan_name');
            $table->decimal('amount', 16, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('gateway_subscription_id')->nullable();
            $table->string('status')->default('active'); // active, cancelled, expired
            $table->timestamp('next_payment_at')->nullable();
            $table->timestamps();
        });

        // 3. Refunds Table
        Schema::create('payment_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->decimal('amount', 16, 2);
            $table->string('reason')->nullable();
            $table->string('status')->default('pending'); // pending, success, failed
            $table->string('gateway_refund_id')->nullable();
            $table->timestamps();
        });

        // 4. Chargebacks Table
        Schema::create('payment_chargebacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->decimal('amount', 16, 2);
            $table->string('status')->default('open'); // open, won, lost
            $table->text('evidence_details')->nullable();
            $table->timestamps();
        });

        // 5. Webhook Logs
        Schema::create('payment_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->json('payload');
            $table->string('event_type');
            $table->string('processed_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_webhooks');
        Schema::dropIfExists('payment_chargebacks');
        Schema::dropIfExists('payment_refunds');
        Schema::dropIfExists('payment_subscriptions');
        Schema::dropIfExists('payment_gateways');
    }
};
