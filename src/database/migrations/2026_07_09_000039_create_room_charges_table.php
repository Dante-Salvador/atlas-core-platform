<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_charges', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->foreignId('stay_id')->constrained('stays')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->foreignId('guest_id')->constrained('guests')->restrictOnDelete();
            $table->foreignId('hospitality_folio_id')->constrained('hospitality_folios')->restrictOnDelete();
            $table->string('charge_type', 40);
            $table->string('description');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status', 40)->default('pending')->index();
            $table->string('idempotency_key')->nullable();
            $table->timestamp('charged_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('voided_at')->nullable();
            $table->text('void_reason')->nullable();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('authorized_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name_snapshot')->nullable();
            $table->string('authorized_by_name_snapshot')->nullable();
            $table->string('branch_name_snapshot')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'idempotency_key']);
            $table->unique(['stay_id', 'order_id']);
            $table->index('hospitality_folio_id');
            $table->index('stay_id');
            $table->index('room_id');
            $table->index('guest_id');
            $table->index('order_id');
            $table->index('idempotency_key');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_charges');
    }
};
