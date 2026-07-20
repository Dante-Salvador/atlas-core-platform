<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_closures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_session_id')->constrained('cash_sessions')->restrictOnDelete();
            $table->foreignId('closed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('authorized_at')->nullable();
            $table->decimal('expected_total', 12, 2)->default(0);
            $table->decimal('counted_total', 12, 2)->default(0);
            $table->decimal('difference_total', 12, 2)->default(0);
            $table->text('difference_reason')->nullable();
            $table->string('status', 40)->default('draft')->index();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedInteger('reprint_count')->default(0);
            $table->string('closed_by_name_snapshot')->nullable();
            $table->string('authorized_by_name_snapshot')->nullable();
            $table->string('terminal_name_snapshot')->nullable();
            $table->string('branch_name_snapshot')->nullable();
            $table->timestamps();

            $table->unique('cash_session_id');
            $table->index('closed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_closures');
    }
};
