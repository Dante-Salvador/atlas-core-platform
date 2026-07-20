<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_closure_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_closure_id')->constrained('cash_closures')->cascadeOnDelete();
            $table->foreignId('payment_method_id')->constrained('payment_methods')->restrictOnDelete();
            $table->string('origin_type', 40);
            $table->decimal('expected_amount', 12, 2)->default(0);
            $table->decimal('declared_amount', 12, 2)->default(0);
            $table->decimal('difference_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index('cash_closure_id');
            $table->index('payment_method_id');
            $table->index('origin_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_closure_lines');
    }
};
