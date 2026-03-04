<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('manual_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('order_id')->unique()->index();
            $table->decimal('requested_amount', 16, 2);
            $table->decimal('amount', 16, 2);
            $table->string('utr')->nullable()->unique();
            $table->date('payment_date')->nullable();
            $table->string('screenshot')->nullable(); // File path
            $table->string('screenshot_hash')->nullable()->index(); // For duplicate detection
            $table->enum('status', ['pending', 'verified', 'rejected', 'under_review', 'expired'])->default('pending');
            $table->timestamp('expires_at')->nullable();
            $table->text('admin_remark')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('device_info')->nullable();
            $table->boolean('is_high_value')->default(false);
            $table->boolean('is_dual_approved')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manual_payments');
    }
};
