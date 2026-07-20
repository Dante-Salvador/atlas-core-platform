<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('print_job_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('print_job_id')->constrained('print_jobs')->cascadeOnDelete();
            $table->foreignId('local_agent_id')->nullable()->constrained('local_agents')->nullOnDelete();
            $table->unsignedInteger('attempt_number');
            $table->string('status', 40)->default('pending')->index();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index('print_job_id');
            $table->index('local_agent_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('print_job_attempts');
    }
};
