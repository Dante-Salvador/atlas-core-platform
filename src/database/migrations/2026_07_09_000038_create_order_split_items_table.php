<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_split_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_split_id')->constrained('order_splits')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->restrictOnDelete();
            $table->decimal('quantity', 12, 3)->default(1);
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('paid_quantity', 12, 3)->default(0);
            $table->string('status', 40)->default('open')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('order_split_id');
            $table->index('order_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_split_items');
    }
};
