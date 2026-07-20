<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internal_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->restrictOnDelete();
            $table->foreignId('fiscal_customer_id')->constrained('fiscal_customers')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('hospitality_folio_id')->nullable()->constrained('hospitality_folios')->nullOnDelete();
            $table->string('internal_series', 40);
            $table->unsignedBigInteger('internal_number');
            $table->string('status', 40)->default('draft')->index();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamp('issued_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('created_by_name_snapshot')->nullable();
            $table->string('branch_name_snapshot')->nullable();
            $table->timestamps();

            $table->unique(['branch_id', 'internal_series', 'internal_number'], 'inv_branch_series_num_uk');
            $table->index('fiscal_customer_id');
            $table->index('order_id');
            $table->index('hospitality_folio_id');
            $table->index('issued_at');
            $table->index(['company_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internal_invoices');
    }
};
