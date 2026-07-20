<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->string('reference_type', 40);
            $table->string('reference_value');
            $table->string('authorization_code')->nullable();
            $table->string('external_terminal_name')->nullable();
            $table->string('idempotency_key')->nullable();
            $table->foreignId('captured_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->nullable();

            $table->unique(['payment_id', 'idempotency_key']);
            $table->index('payment_id');
            $table->index('authorization_code');
            $table->index('idempotency_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_references');
    }
};
