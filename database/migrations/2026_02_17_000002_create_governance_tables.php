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
        // 1. Immutable User Audit Logs
        Schema::create('user_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('admin_id')->nullable(); // Admin who performed action
            $table->string('action'); // login, status_change, credential_reset, etc.
            $table->string('description')->nullable();
            $table->json('payload')->nullable(); // detailed context
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 2. Profile Version History (Snapshots)
        Schema::create('user_profile_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->json('snapshot'); // Entire user model state
            $table->string('version_reason')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 3. Maker-Checker (Dual Approval) System
        Schema::create('maker_checker_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('requestor_id'); // Admin who initiated
            $table->unsignedBigInteger('approver_id')->nullable(); // Admin who approved/rejected
            $table->string('entity_type'); // User, Wallet, SystemSetting
            $table->unsignedBigInteger('entity_id');
            $table->string('action_type'); // update_status, update_limit, etc.
            $table->json('payload'); // Data to apply if approved
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_comment')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            
            $table->foreign('requestor_id')->references('id')->on('users');
            $table->foreign('approver_id')->references('id')->on('users');
        });

        // 4. Manual Investigation Notes
        Schema::create('user_investigation_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('admin_id');
            $table->text('notes');
            $table->boolean('is_sensitive')->default(false);
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_investigation_notes');
        Schema::dropIfExists('maker_checker_requests');
        Schema::dropIfExists('user_profile_history');
        Schema::dropIfExists('user_audit_logs');
    }
};
