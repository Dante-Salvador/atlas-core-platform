<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kitchen_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('preparation_center_id')->constrained('preparation_centers')->restrictOnDelete();
            // requested_by preserves the human origin even when the ticket is
            // generated automatically from order_items sent to the kitchen.
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ticket_number', 80);
            $table->string('status', 40)->default('queued')->index();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'ticket_number']);
            $table->index(['preparation_center_id', 'status']);
            $table->index('order_id');
            $table->index('requested_by');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kitchen_tickets');
    }
};
