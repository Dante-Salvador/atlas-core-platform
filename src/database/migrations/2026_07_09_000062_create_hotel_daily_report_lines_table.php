<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotel_daily_report_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_daily_report_id')->constrained('hotel_daily_reports')->cascadeOnDelete();
            $table->string('origin_type', 40);
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('room_charge_id')->nullable()->constrained('room_charges')->nullOnDelete();
            $table->foreignId('cash_movement_id')->nullable()->constrained('cash_movements')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained('guests')->nullOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
            $table->foreignId('stay_id')->nullable()->constrained('stays')->nullOnDelete();
            $table->string('concept');
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods')->nullOnDelete();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('card_amount', 12, 2)->default(0);
            $table->decimal('cash_amount', 12, 2)->default(0);
            $table->decimal('expense_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('command_number')->nullable();
            $table->string('ticket_number')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('hotel_daily_report_id');
            $table->index('origin_type');
            $table->index('payment_method_id');
            $table->index('order_id');
            $table->index('room_charge_id');
            $table->index('cash_movement_id');
            $table->index('payment_id');
            $table->index('room_id');
            $table->index('guest_id');
            $table->index('stay_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotel_daily_report_lines');
    }
};
