<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained('order_items')->restrictOnDelete();
            $table->foreignId('order_split_id')->nullable()->constrained('order_splits')->restrictOnDelete();
            $table->foreignId('order_split_item_id')->nullable()->constrained('order_split_items')->restrictOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->restrictOnDelete();
            $table->foreignId('room_charge_id')->nullable()->constrained('room_charges')->restrictOnDelete();
            $table->foreignId('hospitality_folio_id')->nullable()->constrained('hospitality_folios')->restrictOnDelete();
            $table->foreignId('internal_invoice_id')->nullable()->constrained('internal_invoices')->restrictOnDelete();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('allocation_type', 40);
            $table->string('status', 40)->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('payment_id');
            $table->index('order_id');
            $table->index('order_item_id');
            $table->index('order_split_id');
            $table->index('order_split_item_id');
            $table->index('reservation_id');
            $table->index('room_charge_id');
            $table->index('hospitality_folio_id');
            $table->index('internal_invoice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_allocations');
    }
};
