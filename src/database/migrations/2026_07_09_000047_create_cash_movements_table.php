<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('terminal_id')->nullable()->constrained('terminals')->nullOnDelete();
            $table->foreignId('cash_session_id')->constrained('cash_sessions')->restrictOnDelete();
            $table->string('movement_type', 40);
            $table->string('origin_type', 40);
            $table->string('category', 80);
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 3)->default('MXN');
            $table->text('reason')->nullable();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('authorized_at')->nullable();
            $table->foreignId('reversal_of_id')->nullable()->constrained('cash_movements')->restrictOnDelete();
            $table->foreignId('reversed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reversed_at')->nullable();
            $table->text('reversal_reason')->nullable();
            $table->string('created_by_name_snapshot')->nullable();
            $table->string('authorized_by_name_snapshot')->nullable();
            $table->string('terminal_name_snapshot')->nullable();
            $table->string('branch_name_snapshot')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->timestamps();

            $table->index('cash_session_id');
            $table->index('movement_type');
            $table->index('origin_type');
            $table->index('category');
            $table->index('occurred_at');
            $table->index('payment_id');
            $table->index('order_id');
            $table->index('reversal_of_id');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};
