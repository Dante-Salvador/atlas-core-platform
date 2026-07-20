<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('print_jobs', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('terminal_id')->nullable()->constrained('terminals')->nullOnDelete();
            $table->foreignId('printer_id')->constrained('printers')->restrictOnDelete();
            $table->foreignId('local_agent_id')->nullable()->constrained('local_agents')->nullOnDelete();
            $table->string('document_type', 80);
            $table->unsignedBigInteger('document_id');
            $table->string('payload_hash', 120)->nullable();
            $table->text('payload_snapshot')->nullable();
            $table->string('idempotency_key')->nullable();
            $table->string('status', 40)->default('pending')->index();
            $table->unsignedInteger('attempts_count')->default(0);
            $table->boolean('is_reprint')->default(false);
            $table->foreignId('original_print_job_id')->nullable()->constrained('print_jobs')->nullOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'idempotency_key']);
            $table->index(['printer_id', 'status']);
            $table->index('local_agent_id');
            $table->index(['document_type', 'document_id']);
            $table->index('payload_hash');
            $table->index('queued_at');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_jobs');
    }
};
