<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->string('reservation_number', 80);
            $table->foreignId('guest_id')->constrained('guests')->restrictOnDelete();
            $table->foreignId('room_type_id')->constrained('room_types')->restrictOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('room_rate_id')->nullable()->constrained('room_rates')->nullOnDelete();
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->timestamp('check_in_at')->nullable();
            $table->timestamp('check_out_at')->nullable();
            $table->unsignedSmallInteger('adult_count')->default(1);
            $table->unsignedSmallInteger('child_count')->default(0);
            $table->unsignedSmallInteger('extra_person_count')->default(0);
            $table->decimal('extra_person_amount', 12, 2)->default(0);
            $table->text('rate_snapshot')->nullable();
            $table->text('tax_snapshot')->nullable();
            $table->string('status', 40)->default('draft')->index();
            $table->decimal('estimated_total', 12, 2)->default(0);
            $table->decimal('deposit_percentage', 5, 2)->default(0);
            $table->decimal('deposit_required_amount', 12, 2)->default(0);
            $table->decimal('deposit_paid_amount', 12, 2)->default(0);
            $table->timestamp('cancellation_deadline_at')->nullable();
            $table->timestamp('no_show_at')->nullable();
            $table->text('cancellation_policy_snapshot')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('authorized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('authorized_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['branch_id', 'reservation_number']);
            $table->index('guest_id');
            $table->index('room_id');
            $table->index('room_rate_id');
            $table->index('cancelled_by');
            $table->index(['arrival_date', 'departure_date']);
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
